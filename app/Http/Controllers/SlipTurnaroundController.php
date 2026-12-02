<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\RoutingSlip;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

/**
 * SLIP TURNAROUND (records officers only)
 *
 * Stage 1 - "president":
 *   Records Office routed the slip to the President's Office (sent_to_pres_at)
 *   -> President's Office routed it back to Records (pres_returned_at).
 *   Grouped by the requesting office (the part of "Source" before the "/").
 *
 * Stage 2 - "personnel":
 *   Records received the slip back from the President's Office (pres_returned_at)
 *   -> each routed personnel acknowledged it (logs.acknowledged_at).
 *   Grouped by the office/department of the personnel.
 */
class SlipTurnaroundController extends Controller
{
    /** A step is "On Time" when it is done within 24 hours. */
    private const ON_TIME_MINUTES = 24 * 60;

    public function president(Request $request)
    {
        $this->authorizeRecordsOfficer();
        [$startDate, $endDate] = $this->dateRange($request);

        // Every slip Records created toward the President's Office in the date range
        // (including older ones whose return time was not captured yet).
        $createdDates = RoutingSlip::query()
            ->whereNotNull('sent_to_pres_at')
            ->whereBetween('sent_to_pres_at', [$startDate, $endDate])
            ->pluck('sent_to_pres_at')
            ->map(fn ($d) => Carbon::parse($d));

        $slips = RoutingSlip::query()
            ->whereNotNull('sent_to_pres_at')
            ->whereBetween('sent_to_pres_at', [$startDate, $endDate])
            // Completed trips (return time captured) + slips still with the President.
            // Older slips routed back before this report existed have no return time
            // and are left out instead of being shown as pending.
            ->where(function ($q) {
                $q->whereNotNull('pres_returned_at')->orWhere('route_status', 1);
            })
            ->orderByDesc('sent_to_pres_at')
            ->get(['id', 'rslip_id', 'source', 'subject', 'pres_dept', 'route_status', 'sent_to_pres_at', 'pres_returned_at']);

        $now = now();

        $rows = $slips->map(function ($slip) use ($now) {
            $sent = $slip->sent_to_pres_at;
            $returned = $slip->pres_returned_at;

            return $this->makeRow([
                'ctrl_no'  => $slip->rslip_id,
                'source'   => $slip->source ?: 'N/A',
                'subject'  => $slip->subject ?: 'N/A',
                'acted_by' => $slip->pres_dept ?: "President's Office",
                'start'    => $sent,
                'end'      => $returned,
            ], $now, "With President's Office");
        });

        return $this->render($request, $rows, [
            'stage'        => 'president',
            'title'        => "Records Office → President's Office → Records Office",
            'subtitle'     => "How many slips Records created toward the President's Office, and how long the President's Office takes to route them back.",
            'startLabel'   => 'Routed to President',
            'endLabel'     => 'Routed back to Records',
            'pendingLabel' => "Still with the President's Office",
            'createdCount' => $createdDates->count(),
            'createdDates' => $createdDates,
        ], $startDate, $endDate);
    }

    public function personnel(Request $request)
    {
        $this->authorizeRecordsOfficer();
        [$startDate, $endDate] = $this->dateRange($request);

        // Slips that already came back from the President's Office
        $slips = RoutingSlip::query()
            ->whereNotNull('pres_returned_at')
            ->whereBetween('pres_returned_at', [$startDate, $endDate])
            ->get(['id', 'rslip_id', 'source', 'subject', 'route_status', 'pres_returned_at']);

        // Received back from the President but not yet routed to the personnel by Records
        $awaitingRouting = $slips->where('route_status', 2)->count();

        $routedSlips = $slips->where('route_status', 3);

        $logsByRoute = Log::query()
            ->whereIn('route_id', $routedSlips->pluck('rslip_id')->unique()->values())
            ->whereNotNull('new_destination')
            ->where('action', '!=', 'file updated')
            ->get(['id', 'route_id', 'new_destination', 'action', 'status_update', 'acknowledged_at', 'created_at', 'updated_at'])
            ->groupBy(fn ($log) => (string) $log->route_id);

        $offices = $this->officesByName();
        $now = now();
        $rows = collect();

        foreach ($routedSlips as $slip) {
            $received = $slip->pres_returned_at;

            // CTRL #s are reused, so only the logs created after this slip came
            // back from the President's Office belong to it.
            $slipLogs = $logsByRoute->get((string) $slip->rslip_id, collect())
                ->filter(fn ($log) => $log->created_at && $log->created_at->gte($received->copy()->subMinute()));

            foreach ($slipLogs->groupBy(fn ($log) => mb_strtolower(trim($log->new_destination))) as $destinationLogs) {
                $ackLog = $destinationLogs->where('status_update', 3)->sortByDesc('id')->first();
                $firstLog = $destinationLogs->sortBy('created_at')->first();

                $acknowledgedAt = $ackLog ? ($ackLog->acknowledged_at ?? $ackLog->updated_at) : null;
                $name = trim($firstLog->new_destination);

                $rows->push($this->makeRow([
                    'ctrl_no'   => $slip->rslip_id,
                    'source'    => $slip->source ?: 'N/A',
                    'subject'   => $slip->subject ?: 'N/A',
                    'personnel' => $name,
                    'office'    => $offices->get(mb_strtolower($name), 'N/A'),
                    'start'     => $received,
                    'routed_at' => $firstLog->created_at,
                    'end'       => $acknowledgedAt ? Carbon::parse($acknowledgedAt) : null,
                ], $now, 'Not yet acknowledged'));
            }
        }

        $rows = $rows->sortByDesc(fn ($row) => $row['start'])->values();

        return $this->render($request, $rows, [
            'stage'           => 'personnel',
            'title'           => "President's Office → Records → Routed Personnel",
            'subtitle'        => "How long the routed personnel take to acknowledge a slip, counted from when Records received it back from the President's Office.",
            'startLabel'      => 'Received from President',
            'endLabel'        => 'Acknowledged',
            'pendingLabel'    => 'Not yet acknowledged',
            'awaitingRouting' => $awaitingRouting,
        ], $startDate, $endDate);
    }

    // ------------------------------------------------------------------

    private function render(Request $request, Collection $rows, array $meta, Carbon $startDate, Carbon $endDate)
    {
        $completed = $rows->where('completed', true)->values();
        $createdDates = $meta['createdDates'] ?? null;
        unset($meta['createdDates']);

        // By office only for the President -> Personnel stage
        $officeReport = $meta['stage'] === 'personnel'
            ? $this->groupReport($completed, fn ($row) => mb_strtoupper(trim($row['office'] ?: 'N/A')))
                ->map(fn ($g, $key) => $g + ['label' => $key])
                ->sortByDesc('avg_minutes')
                ->values()
            : collect();

        $periods = [
            'daily'   => ['Y-m-d', fn (Carbon $d) => $d->format('M j, Y (D)')],
            'weekly'  => ['o-\WW', fn (Carbon $d) => $d->copy()->startOfWeek()->format('M j') . ' – ' . $d->copy()->endOfWeek()->format('M j, Y')],
            'monthly' => ['Y-m', fn (Carbon $d) => $d->format('F Y')],
        ];

        $periodReports = [];
        foreach ($periods as $name => [$format, $label]) {
            $periodReports[$name] = $this->periodReport($completed, $format, $label, $createdDates);
        }

        return view('home.slipTurnaround', $meta + [
            'rows'          => $rows,
            'stats'         => $this->stats($rows),
            'officeReport'  => $officeReport,
            'dailyReport'   => $periodReports['daily'],
            'weeklyReport'  => $periodReports['weekly'],
            'monthlyReport' => $periodReports['monthly'],
            'onTimeHours'   => self::ON_TIME_MINUTES / 60,
            'startDate'     => $startDate->toDateString(),
            'endDate'       => $endDate->toDateString(),
            // The open tab is remembered by the browser (sessionStorage), not the URL
            'activeTab'     => 'details',
        ]);
    }

    private function makeRow(array $row, Carbon $now, string $pendingRemark): array
    {
        $completed = $row['end'] !== null;
        $minutes = $this->minutesBetween($row['start'], $completed ? $row['end'] : $now);

        return $row + [
            'completed' => $completed,
            'minutes'   => $minutes,
            'duration'  => $this->formatDuration($minutes),
            'remarks'   => $completed
                ? ($minutes > self::ON_TIME_MINUTES ? 'Not on-time' : 'On Time')
                : $pendingRemark,
        ];
    }

    /**
     * Totals / average / compliance of each group of completed rows.
     */
    private function groupReport(Collection $completed, callable $groupBy): Collection
    {
        return $completed->groupBy($groupBy)->map(function ($group) {
            $count = $group->count();
            $onTime = $group->where('remarks', 'On Time')->count();
            $avg = $group->sum('minutes') / max(1, $count);

            return [
                'count'        => $count,
                'on_time'      => $onTime,
                'not_on_time'  => $count - $onTime,
                'avg_minutes'  => $avg,
                'avg'          => $this->formatDuration($avg),
                // Remark of the group: is its AVERAGE within the on-time target?
                'avg_on_time'  => $avg <= self::ON_TIME_MINUTES,
                'fastest'      => $this->formatDuration($group->min('minutes')),
                'slowest'      => $this->formatDuration($group->max('minutes')),
                'compliance'   => round($onTime / max(1, $count) * 100, 1),
            ];
        });
    }

    /**
     * Per day / week / month. When $createdDates is given (Records -> President),
     * the number of slips created in each period is included as well, and
     * periods with created slips but nothing completed yet are still listed.
     */
    private function periodReport(Collection $completed, string $keyFormat, callable $labelFormat, ?Collection $createdDates = null): Collection
    {
        $labels = [];

        $report = $this->groupReport($completed, function ($row) use ($keyFormat, $labelFormat, &$labels) {
            $key = $row['start']->format($keyFormat);
            $labels[$key] ??= $labelFormat($row['start']);

            return $key;
        });

        if ($createdDates !== null) {
            $createdPerPeriod = $createdDates->countBy(function (Carbon $d) use ($keyFormat, $labelFormat, &$labels) {
                $key = $d->format($keyFormat);
                $labels[$key] ??= $labelFormat($d);

                return $key;
            });

            foreach ($createdPerPeriod->keys() as $key) {
                if (!$report->has($key)) {
                    $report->put($key, [
                        'count' => 0, 'on_time' => 0, 'not_on_time' => 0, 'avg_minutes' => null,
                        'avg' => '—', 'avg_on_time' => null, 'fastest' => '—', 'slowest' => '—', 'compliance' => 0,
                    ]);
                }
            }

            $report = $report->map(fn ($g, $key) => $g + ['created' => $createdPerPeriod->get($key, 0)]);
        }

        return $report
            ->map(fn ($g, $key) => $g + ['sort' => $key, 'label' => $labels[$key] ?? $key])
            ->sortByDesc('sort')
            ->values();
    }

    private function authorizeRecordsOfficer(): void
    {
        abort_unless(auth()->user()?->role === 'records_officer', 403, 'Only records officers can view this report.');
    }

    /**
     * Default range: from January 1 of this year up to today.
     */
    private function dateRange(Request $request): array
    {
        $start = $request->filled('start_date')
            ? Carbon::parse($request->input('start_date'))->startOfDay()
            : now()->startOfYear();

        $end = $request->filled('end_date')
            ? Carbon::parse($request->input('end_date'))->endOfDay()
            : now()->endOfDay();

        if ($end->lt($start)) {
            [$start, $end] = [$end->copy()->startOfDay(), $start->copy()->endOfDay()];
        }

        return [$start, $end];
    }

    private function stats(Collection $rows): array
    {
        $completed = $rows->where('completed', true);
        $count = $completed->count();
        $total = $completed->sum('minutes');
        $onTime = $completed->where('remarks', 'On Time')->count();
        $avg = $count ? $total / $count : 0;

        return [
            'completed'   => $count,
            'pending'     => $rows->where('completed', false)->count(),
            'avg'         => $this->formatDuration($avg),
            'avg_short'   => $count ? $this->shortDuration($avg) : '—',
            'fastest'     => $count ? $this->formatDuration($completed->min('minutes')) : 'N/A',
            'fastest_short' => $count ? $this->shortDuration($completed->min('minutes')) : '—',
            'slowest'     => $count ? $this->formatDuration($completed->max('minutes')) : 'N/A',
            'slowest_short' => $count ? $this->shortDuration($completed->max('minutes')) : '—',
            'on_time'     => $onTime,
            'not_on_time' => $count - $onTime,
            'compliance'  => $count ? round($onTime / $count * 100, 1) : 0,
        ];
    }

    /** "firstname lastname" (lowercase) => department */
    private function officesByName(): Collection
    {
        return User::query()
            ->get(['fname', 'lname', 'department'])
            ->mapWithKeys(fn ($user) => [
                mb_strtolower(trim($user->fname . ' ' . $user->lname)) => $user->department ?: 'N/A',
            ]);
    }

    private function minutesBetween($start, $end): int
    {
        if (!$start || !$end) {
            return 0;
        }

        return max(0, (int) round(Carbon::parse($start)->diffInMinutes(Carbon::parse($end), false)));
    }

    private function formatDuration($totalMinutes): string
    {
        $totalMinutes = max(0, (int) round($totalMinutes));

        $days = intdiv($totalMinutes, 1440);
        $hours = intdiv($totalMinutes % 1440, 60);
        $minutes = $totalMinutes % 60;

        $parts = [];
        if ($days > 0) {
            $parts[] = $days . ' ' . Str::plural('day', $days);
        }
        if ($hours > 0) {
            $parts[] = $hours . ' ' . Str::plural('hr', $hours);
        }
        $parts[] = $minutes . ' ' . Str::plural('min', $minutes);

        return implode(', ', $parts);
    }

    /** Compact form for the KPI cards: "34d 10h 38m" */
    private function shortDuration($totalMinutes): string
    {
        $totalMinutes = max(0, (int) round($totalMinutes));

        $days = intdiv($totalMinutes, 1440);
        $hours = intdiv($totalMinutes % 1440, 60);
        $minutes = $totalMinutes % 60;

        if ($days > 0) {
            return "{$days}d {$hours}h";
        }

        return $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
    }
}

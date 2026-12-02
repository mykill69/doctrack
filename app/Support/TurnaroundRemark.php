<?php

namespace App\Support;

/**
 * Remark badge used in table rows of the turnaround reports.
 * Plain PHP (not an @include) so rendering thousands of rows stays fast.
 */
class TurnaroundRemark
{
    /**
     * @param bool|null $onTime true = On Time, false = Not on-time, null = nothing completed
     */
    /**
     * Compact JSON rows for DataTables (rendered client-side with deferRender).
     * Dates become [timestamp, "M j, Y", "h:i A"] so they sort correctly and
     * the page HTML stays small even with thousands of rows.
     */
    public static function compactRows(iterable $rows): array
    {
        $out = [];

        foreach ($rows as $row) {
            $out[] = array_map(function ($cell) {
                if ($cell instanceof \DateTimeInterface) {
                    $c = \Carbon\Carbon::instance($cell);

                    return [$c->timestamp, $c->format('M j, Y'), $c->format('h:i A')];
                }

                return $cell;
            }, array_values((array) $row));
        }

        return $out;
    }

    public static function badge(?bool $onTime): string
    {
        if ($onTime === null) {
            return '<span class="sta-status st-pending"><i class="fas fa-minus" aria-hidden="true"></i> No completed slips</span>';
        }

        return $onTime
            ? '<span class="sta-status st-ontime"><i class="fas fa-check" aria-hidden="true"></i> On Time</span>'
            : '<span class="sta-status st-late"><i class="fas fa-exclamation" aria-hidden="true"></i> Not on-time</span>';
    }
}

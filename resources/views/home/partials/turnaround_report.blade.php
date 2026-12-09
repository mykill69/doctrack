{{-- Report content. This partial is rendered on the first page load and is
     also returned by /turnaround/data so the JavaScript filter can replace it
     without changing the address bar. --}}
@php
    $compliance = $overallStats['compliance_rate'];
    $complianceClass = $compliance >= 80 ? 'bg-success' : ($compliance >= 50 ? 'bg-warning' : 'bg-danger');
@endphp

{{-- ================= KPI cards ================= --}}
<section class="sta-kpis" aria-label="Summary">
    <div class="sta-kpi kpi-info">
        <div class="sta-kpi-top">
            <span class="sta-kpi-label">Acknowledged</span>
            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-check-double"></i></span>
        </div>
        <div class="sta-kpi-value tnum">{{ number_format($overallStats['total_transactions']) }}</div>
        <div class="sta-kpi-sub">{{ $typeLabel }} · per personnel</div>
    </div>

    <div class="sta-kpi kpi-brand">
        <div class="sta-kpi-top">
            <span class="sta-kpi-label">Average Turnaround</span>
            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-clock"></i></span>
        </div>
        <div class="sta-kpi-value is-text tnum">{{ $overallStats['avg_display'] }}</div>
        <div class="sta-kpi-sub">per transaction</div>
    </div>

    <div class="sta-kpi kpi-success">
        <div class="sta-kpi-top">
            <span class="sta-kpi-label">Fastest</span>
            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-bolt"></i></span>
        </div>
        <div class="sta-kpi-value is-text tnum">{{ $overallStats['fastest'] }}</div>
        <div class="sta-kpi-sub">quickest completion</div>
    </div>

    <div class="sta-kpi kpi-danger">
        <div class="sta-kpi-top">
            <span class="sta-kpi-label">Slowest</span>
            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-hourglass-end"></i></span>
        </div>
        <div class="sta-kpi-value is-text tnum">{{ $overallStats['slowest'] }}</div>
        <div class="sta-kpi-sub">longest completion</div>
    </div>

    <div class="sta-kpi kpi-warning">
        <div class="sta-kpi-top">
            <span class="sta-kpi-label">On-time Rate</span>
            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-bullseye"></i></span>
        </div>
        <div class="sta-kpi-value tnum">{{ $compliance }}%</div>
        <div class="progress" role="progressbar" aria-label="On-time rate"
            aria-valuenow="{{ $compliance }}" aria-valuemin="0" aria-valuemax="100">
            <div class="progress-bar {{ $complianceClass }}" style="width: {{ $compliance }}%"></div>
        </div>
        <div class="sta-kpi-sub tnum">
            {{ number_format($overallStats['on_time']) }} on time · {{ number_format($overallStats['not_on_time']) }} late
        </div>
    </div>
</section>

{{-- ================= Report ================= --}}
<section class="sta-panel">
    <div class="sta-panel-head">
        <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap: 10px;">
            <div class="sta-chips">
                <span class="sta-chip chip-success"><i class="fas fa-check-circle" aria-hidden="true"></i> On Time: {{ number_format($overallStats['on_time']) }}</span>
                <span class="sta-chip chip-danger"><i class="fas fa-exclamation-circle" aria-hidden="true"></i> Not on-time: {{ number_format($overallStats['not_on_time']) }}</span>
                <span class="sta-chip chip-muted"><i class="fas fa-stopwatch" aria-hidden="true"></i> Total Turnaround: {{ $overallStats['total_display'] }}</span>
            </div>
            <form method="POST" action="{{ route('turnaround.pdf') }}" target="_blank" class="mb-2">
                @csrf
                <input type="hidden" name="type" value="{{ $type }}">
                <input type="hidden" name="start_date" value="{{ $startDate }}">
                <input type="hidden" name="end_date" value="{{ $endDate }}">
                <button type="submit" class="btn btn-sm btn-outline-danger sta-btn">
                    <i class="fas fa-file-pdf mr-1" aria-hidden="true"></i> Export as PDF
                </button>
            </form>
        </div>

        <ul class="nav sta-tabs" role="tablist">
            @foreach ([
                'details' => ['fa-list-ul', 'Details', $turnaroundData->count()],
                'office' => ['fa-building', 'By Office / Department', $officeReport->count()],
                'daily' => ['fa-calendar-day', 'Daily', $dailyReport->count()],
                'weekly' => ['fa-calendar-week', 'Weekly', $weeklyReport->count()],
                'monthly' => ['fa-calendar-alt', 'Monthly', $monthlyReport->count()],
            ] as $key => [$icon, $label, $count])
                <li class="nav-item" role="presentation">
                    <a class="nav-link {{ $key === 'details' ? 'active' : '' }}" data-toggle="tab" href="#tab-{{ $key }}"
                        role="tab" aria-controls="tab-{{ $key }}" aria-selected="{{ $key === 'details' ? 'true' : 'false' }}">
                        <i class="fas {{ $icon }}" aria-hidden="true"></i> {{ $label }}
                        <span class="count tnum">{{ number_format($count) }}</span>
                    </a>
                </li>
            @endforeach
        </ul>
    </div>

    <div class="tab-content sta-panel-body">
        {{-- Details --}}
        <div class="tab-pane fade show active" id="tab-details" role="tabpanel">
            <div class="table-responsive">
                <table id="turnaroundTable" class="table table-hover" style="width: 100%;">
                    <thead>
                        <tr>
                            <th>Personnel</th>
                            <th>Office / Department</th>
                            <th>Control #</th>
                            <th>{{ $type === 'routing' ? 'Date Routed Back To Records' : 'Date Sent' }}</th>
                            <th>Date Acknowledged</th>
                            <th>Turnaround Time</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    {{-- Rows are drawn by DataTables from the JSON below (only the visible page is rendered) --}}
                    <tbody></tbody>
                </table>
            </div>
            @php
                // [personnel, office, ctrl, started, finished, minutes, durationText, onTime]
                $turnaroundRows = \App\Support\TurnaroundRemark::compactRows($turnaroundData->map(fn ($row) => [
                    $row['personnel'],
                    $row['office'],
                    $row['ctrl_no'],
                    $row['started_at'],
                    $row['finished_at'],
                    $row['duration_minutes'],
                    $row['duration_display'],
                    $row['remarks'] === 'On Time',
                ]));
            @endphp
            <script type="application/json" id="turnaroundRows">@json($turnaroundRows)</script>
        </div>

        {{-- By office/department --}}
        <div class="tab-pane fade" id="tab-office" role="tabpanel">
            @include('home.partials.turnaround_office_table', ['rows' => $officeReport])
        </div>

        {{-- Daily / Weekly / Monthly --}}
        @foreach (['daily' => [$dailyReport, 'Date'], 'weekly' => [$weeklyReport, 'Week'], 'monthly' => [$monthlyReport, 'Month']] as $key => [$report, $periodLabel])
            <div class="tab-pane fade" id="tab-{{ $key }}" role="tabpanel">
                @include('home.partials.turnaround_summary_table', ['rows' => $report, 'periodLabel' => $periodLabel])
            </div>
        @endforeach
    </div>
</section>

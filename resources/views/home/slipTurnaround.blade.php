@extends('layouts.main')

@include('home.partials.sta_styles')

@php
    $isPresident = $stage === 'president';

    $tabs = ['details' => ['icon' => 'fa-list-ul', 'label' => 'Details', 'count' => $rows->count()]];
    if (!$isPresident) {
        $tabs['office'] = ['icon' => 'fa-building', 'label' => 'By Office / Department', 'count' => $officeReport->count()];
    }
    $tabs += [
        'daily' => ['icon' => 'fa-calendar-day', 'label' => 'Daily', 'count' => $dailyReport->count()],
        'weekly' => ['icon' => 'fa-calendar-week', 'label' => 'Weekly', 'count' => $weeklyReport->count()],
        'monthly' => ['icon' => 'fa-calendar-alt', 'label' => 'Monthly', 'count' => $monthlyReport->count()],
    ];

    $periodTabs = [
        'daily' => ['report' => $dailyReport, 'label' => 'Day'],
        'weekly' => ['report' => $weeklyReport, 'label' => 'Week'],
        'monthly' => ['report' => $monthlyReport, 'label' => 'Month'],
    ];

    $complianceClass = $stats['compliance'] >= 80 ? 'bg-success' : ($stats['compliance'] >= 50 ? 'bg-warning' : 'bg-danger');
@endphp

@section('body')
    <div class="content-wrapper sta" style="background: var(--sta-bg);">
        <div class="content" style="padding-top: 1%;">
            <div class="container-fluid">

                {{-- ================= Header ================= --}}
                <section class="sta-header" aria-labelledby="staTitle">
                    <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap: 16px;">
                        <div style="min-width: 260px; flex: 1;">
                            <div class="sta-eyebrow"><i class="fas fa-stopwatch mr-1" aria-hidden="true"></i> Slip Turnaround</div>
                            <h1 id="staTitle" class="sta-title">{{ $title }}</h1>
                            <p class="sta-subtitle">{{ $subtitle }}</p>
                        </div>

                        <form method="GET" class="sta-filter" aria-label="Filter by date">
                            <div class="form-group">
                                <label for="start_date">From</label>
                                <input type="date" id="start_date" name="start_date" value="{{ $startDate }}" class="form-control">
                            </div>
                            <div class="form-group">
                                <label for="end_date">To</label>
                                <input type="date" id="end_date" name="end_date" value="{{ $endDate }}" class="form-control">
                            </div>
                            <button type="submit" class="btn sta-btn sta-btn-primary">
                                <i class="fas fa-filter mr-1" aria-hidden="true"></i> Apply
                            </button>
                            <a href="{{ url()->current() }}" class="btn btn-light border sta-btn">
                                <i class="fas fa-undo mr-1" aria-hidden="true"></i> Reset
                            </a>
                        </form>
                    </div>

                    <div class="sta-flow" aria-label="Turnaround is measured between these two steps">
                        <span class="sta-flow-step"><span class="num">1</span>{{ $startLabel }}</span>
                        <i class="fas fa-long-arrow-alt-right sta-flow-arrow" aria-hidden="true"></i>
                        <span class="sta-flow-step"><span class="num">2</span>{{ $endLabel }}</span>
                        <span class="sta-flow-note ml-1">
                            <i class="fas fa-info-circle mr-1" aria-hidden="true"></i>
                            {{ \Carbon\Carbon::parse($startDate)->format('M j, Y') }} – {{ \Carbon\Carbon::parse($endDate)->format('M j, Y') }}
                            · On Time = within {{ $onTimeHours }} hours · pending items are excluded from averages
                        </span>
                    </div>
                </section>

                {{-- ================= KPI cards ================= --}}
                <section class="sta-kpis {{ $isPresident ? 'sta-kpis-4' : '' }}" aria-label="Summary">
                    @if ($isPresident)
                        <div class="sta-kpi kpi-info">
                            <div class="sta-kpi-top">
                                <span class="sta-kpi-label">Slips Created</span>
                                <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-file-signature"></i></span>
                            </div>
                            <div class="sta-kpi-value tnum">{{ number_format($createdCount) }}</div>
                            <div class="sta-kpi-sub">Routed to the President's Office</div>
                        </div>

                        <div class="sta-kpi kpi-success">
                            <div class="sta-kpi-top">
                                <span class="sta-kpi-label">Routed Back</span>
                                <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-reply"></i></span>
                            </div>
                            <div class="sta-kpi-value tnum">{{ number_format($stats['completed']) }}</div>
                            <div class="sta-kpi-sub">
                                <i class="fas fa-hourglass-half mr-1" aria-hidden="true"></i>{{ number_format($stats['pending']) }} still with the President
                            </div>
                        </div>
                    @else
                        <div class="sta-kpi kpi-info">
                            <div class="sta-kpi-top">
                                <span class="sta-kpi-label">Acknowledged</span>
                                <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-check-double"></i></span>
                            </div>
                            <div class="sta-kpi-value tnum">{{ number_format($stats['completed']) }}</div>
                            <div class="sta-kpi-sub">
                                <i class="fas fa-hourglass-half mr-1" aria-hidden="true"></i>{{ number_format($stats['pending']) }} not yet acknowledged
                            </div>
                        </div>
                    @endif

                    <div class="sta-kpi kpi-brand">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Average Turnaround</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-clock"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum" title="{{ $stats['avg'] }}">{{ $stats['avg_short'] }}</div>
                        <div class="sta-kpi-sub">{{ $stats['completed'] ? $stats['avg'] : 'No completed items yet' }}</div>
                    </div>

                    @unless ($isPresident)
                        <div class="sta-kpi kpi-success">
                            <div class="sta-kpi-top">
                                <span class="sta-kpi-label">Fastest</span>
                                <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-bolt"></i></span>
                            </div>
                            <div class="sta-kpi-value tnum" title="{{ $stats['fastest'] }}">{{ $stats['fastest_short'] }}</div>
                            <div class="sta-kpi-sub">{{ $stats['completed'] ? $stats['fastest'] : '—' }}</div>
                        </div>

                        <div class="sta-kpi kpi-danger">
                            <div class="sta-kpi-top">
                                <span class="sta-kpi-label">Slowest</span>
                                <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-hourglass-end"></i></span>
                            </div>
                            <div class="sta-kpi-value tnum" title="{{ $stats['slowest'] }}">{{ $stats['slowest_short'] }}</div>
                            <div class="sta-kpi-sub">{{ $stats['completed'] ? $stats['slowest'] : '—' }}</div>
                        </div>
                    @endunless

                    <div class="sta-kpi kpi-warning">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">On-time Rate</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-bullseye"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum">{{ $stats['compliance'] }}%</div>
                        <div class="progress" role="progressbar" aria-label="On-time rate"
                            aria-valuenow="{{ $stats['compliance'] }}" aria-valuemin="0" aria-valuemax="100">
                            <div class="progress-bar {{ $complianceClass }}" style="width: {{ $stats['compliance'] }}%"></div>
                        </div>
                        <div class="sta-kpi-sub tnum">
                            {{ number_format($stats['on_time']) }} on time · {{ number_format($stats['not_on_time']) }} late
                        </div>
                    </div>
                </section>

                {{-- ================= Tabs ================= --}}
                <section class="sta-panel">
                    <div class="sta-panel-head">
                        <div class="sta-chips">
                            <span class="sta-chip chip-success"><i class="fas fa-check-circle" aria-hidden="true"></i> On Time: {{ number_format($stats['on_time']) }}</span>
                            <span class="sta-chip chip-danger"><i class="fas fa-exclamation-circle" aria-hidden="true"></i> Not on-time: {{ number_format($stats['not_on_time']) }}</span>
                            <span class="sta-chip chip-muted"><i class="fas fa-hourglass-half" aria-hidden="true"></i> Pending: {{ number_format($stats['pending']) }} ({{ $pendingLabel }})</span>
                            @if (!$isPresident && !empty($awaitingRouting))
                                <span class="sta-chip chip-warning">
                                    <i class="fas fa-inbox" aria-hidden="true"></i>
                                    Received from President, not yet routed by Records: {{ number_format($awaitingRouting) }}
                                </span>
                            @endif
                        </div>

                        <ul class="nav sta-tabs" id="staTabs" role="tablist">
                            @foreach ($tabs as $key => $tab)
                                <li class="nav-item" role="presentation">
                                    <a class="nav-link {{ $activeTab === $key ? 'active' : '' }}" id="tab-{{ $key }}"
                                        data-toggle="tab" href="#pane-{{ $key }}" role="tab" data-tab="{{ $key }}"
                                        aria-controls="pane-{{ $key }}" aria-selected="{{ $activeTab === $key ? 'true' : 'false' }}">
                                        <i class="fas {{ $tab['icon'] }}" aria-hidden="true"></i>
                                        {{ $tab['label'] }}
                                        <span class="count tnum">{{ number_format($tab['count']) }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="tab-content sta-panel-body">

                        {{-- ---------- Details ---------- --}}
                        <div class="tab-pane fade {{ $activeTab === 'details' ? 'show active' : '' }}" id="pane-details"
                            role="tabpanel" aria-labelledby="tab-details">
                            <div class="table-responsive">
                                <table id="tblDetails" class="table table-hover" style="width:100%">
                                    <thead>
                                        <tr>
                                            <th>CTRL #</th>
                                            <th>Source / Subject</th>
                                            @if ($isPresident)
                                                <th>Acted by</th>
                                            @else
                                                <th>Personnel</th>
                                                <th>Office / Department</th>
                                            @endif
                                            <th>{{ $startLabel }}</th>
                                            @unless ($isPresident)
                                                <th>Routed by Records</th>
                                            @endunless
                                            <th>{{ $endLabel }}</th>
                                            <th>Turnaround</th>
                                            <th>Remarks</th>
                                        </tr>
                                    </thead>
                                    {{-- Rows are drawn by DataTables from the JSON below (only the visible page is rendered) --}}
                                    <tbody></tbody>
                                </table>
                            </div>
                            {{-- [ctrl, source, subject, acted_by|personnel, office, start, routed_at, end, minutes, duration, completed, remarks] --}}
                            @php
                                $detailRows = \App\Support\TurnaroundRemark::compactRows($rows->map(fn ($row) => [
                                    $row['ctrl_no'],
                                    $row['source'],
                                    \Illuminate\Support\Str::limit($row['subject'], 110),
                                    $isPresident ? $row['acted_by'] : $row['personnel'],
                                    $row['office'] ?? null,
                                    $row['start'],
                                    $row['routed_at'] ?? null,
                                    $row['end'],
                                    $row['minutes'],
                                    $row['duration'],
                                    $row['completed'],
                                    $row['remarks'],
                                ]));
                            @endphp
                            <script type="application/json" id="detailRows">@json($detailRows)</script>
                        </div>

                        {{-- ---------- By Office (President -> Personnel only) ---------- --}}
                        @unless ($isPresident)
                            <div class="tab-pane fade {{ $activeTab === 'office' ? 'show active' : '' }}" id="pane-office"
                                role="tabpanel" aria-labelledby="tab-office">
                                <p class="sta-flow-note mb-3">
                                    <i class="fas fa-info-circle mr-1" aria-hidden="true"></i>
                                    Average time each office/department takes to acknowledge, counted from when Records received the slip from the President's Office.
                                    Remarks: On Time when the office average is within {{ $onTimeHours }} hours.
                                </p>
                                <div class="table-responsive">
                                    <table id="tblOffice" class="table table-hover" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>Office / Department</th>
                                                <th>Acknowledged</th>
                                                <th>Average Turnaround</th>
                                                <th>Fastest</th>
                                                <th>Slowest</th>
                                                <th>On Time / Late</th>
                                                <th>On-time Rate</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($officeReport as $office)
                                                <tr>
                                                    <td class="font-weight-bold">{{ $office['label'] }}</td>
                                                    <td class="tnum">{{ number_format($office['count']) }}</td>
                                                    <td class="tnum font-weight-bold" data-order="{{ $office['avg_minutes'] }}">{{ $office['avg'] }}</td>
                                                    <td class="tnum">{{ $office['fastest'] }}</td>
                                                    <td class="tnum">{{ $office['slowest'] }}</td>
                                                    <td class="tnum">
                                                        <span class="text-success font-weight-bold">{{ $office['on_time'] }}</span> /
                                                        <span class="text-danger font-weight-bold">{{ $office['not_on_time'] }}</span>
                                                    </td>
                                                    <td class="tnum" data-order="{{ $office['compliance'] }}">{{ $office['compliance'] }}%</td>
                                                    <td data-order="{{ $office['avg_on_time'] ? 1 : 0 }}">
                                                        {!! \App\Support\TurnaroundRemark::badge($office['avg_on_time']) !!}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endunless

                        {{-- ---------- Daily / Weekly / Monthly ---------- --}}
                        @foreach ($periodTabs as $key => $period)
                            <div class="tab-pane fade {{ $activeTab === $key ? 'show active' : '' }}" id="pane-{{ $key }}"
                                role="tabpanel" aria-labelledby="tab-{{ $key }}">
                                <div class="table-responsive">
                                    <table id="tbl-{{ $key }}" class="table table-hover" style="width:100%">
                                        <thead>
                                            <tr>
                                                <th>{{ $period['label'] }}</th>
                                                @if ($isPresident)
                                                    <th>Slips Created</th>
                                                    <th>Routed Back</th>
                                                @else
                                                    <th>Acknowledged</th>
                                                @endif
                                                <th>Average Turnaround</th>
                                                <th>Fastest</th>
                                                <th>Slowest</th>
                                                <th>On Time / Late</th>
                                                <th>Remarks</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($period['report'] as $p)
                                                <tr>
                                                    <td class="font-weight-bold" data-order="{{ $p['sort'] }}">{{ $p['label'] }}</td>
                                                    @if ($isPresident)
                                                        <td class="tnum font-weight-bold">{{ number_format($p['created'] ?? 0) }}</td>
                                                    @endif
                                                    <td class="tnum">{{ number_format($p['count']) }}</td>
                                                    <td class="tnum font-weight-bold" data-order="{{ $p['avg_minutes'] ?? -1 }}">{{ $p['avg'] }}</td>
                                                    <td class="tnum">{{ $p['fastest'] }}</td>
                                                    <td class="tnum">{{ $p['slowest'] }}</td>
                                                    <td class="tnum">
                                                        <span class="text-success font-weight-bold">{{ $p['on_time'] }}</span> /
                                                        <span class="text-danger font-weight-bold">{{ $p['not_on_time'] }}</span>
                                                    </td>
                                                    <td data-order="{{ $p['avg_on_time'] === null ? -1 : ($p['avg_on_time'] ? 1 : 0) }}">
                                                        {!! \App\Support\TurnaroundRemark::badge($p['avg_on_time']) !!}
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endforeach

                    </div>
                </section>

            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const exportTitle = @json('Slip Turnaround - ' . $title . ' (' . $startDate . ' to ' . $endDate . ')');

            const dtBase = {
                pageLength: 25,
                lengthMenu: [[10, 25, 50, 100, 200, 300, 400, 500], [10, 25, 50, 100, 200, 300, 400, 500]],
                autoWidth: false,
                dom: "<'row align-items-center mb-2'<'col-md-4'l><'col-md-4 text-md-center'B><'col-md-4'f>>" +
                    "rt<'row align-items-center mt-2'<'col-md-5'i><'col-md-7'p>>",
                buttons: [
                    { extend: 'excelHtml5', title: exportTitle, className: 'btn-sm btn-success', text: '<i class="fas fa-file-excel mr-1"></i>Excel' },
                    { extend: 'print', title: exportTitle, className: 'btn-sm btn-secondary', text: '<i class="fas fa-print mr-1"></i>Print' }
                ],
                language: { search: 'Search:', emptyTable: 'No data for the selected dates.' }
            };

            // ---------- Details: rows from compact JSON, only the visible page is drawn ----------
            // row = [ctrl, source, subject, acted_by|personnel, office, start, routed_at, end, minutes, duration, completed, remarks]
            const isPresident = @json($isPresident);
            let detailRows = [];
            try { detailRows = JSON.parse(document.getElementById('detailRows').textContent || '[]'); } catch (e) {}

            const detailColumns = [
                { data: 0, render: STA.text, className: 'dt-ctrl tnum' },
                {
                    data: 1,
                    render: function(d, type, row) {
                        if (type !== 'display') return (d || '') + ' ' + (row[2] || '');
                        return '<div class="font-weight-bold">' + STA.esc(d) + '</div><div class="cell-sub">' + STA.esc(row[2]) + '</div>';
                    }
                },
                { data: 3, render: STA.text },
            ];
            if (!isPresident) detailColumns.push({ data: 4, render: STA.text });
            detailColumns.push({ data: 5, render: STA.date, className: 'tnum' });
            if (!isPresident) detailColumns.push({ data: 6, render: STA.date, className: 'tnum' });
            detailColumns.push(
                { data: 7, render: STA.date, className: 'tnum' },
                {
                    data: 8,
                    className: 'tnum',
                    render: function(d, type, row) {
                        if (type === 'sort' || type === 'type') return d;
                        if (type !== 'display') return row[9];
                        return '<span class="font-weight-bold">' + STA.esc(row[9]) + '</span>' + (row[10] ? '' : '<div class="cell-sub">so far</div>');
                    }
                },
                {
                    data: 11,
                    render: function(d, type, row) {
                        if (type !== 'display') return d;
                        if (!row[10]) return STA.badge(null, d);
                        return STA.badge(d === 'On Time');
                    }
                }
            );

            // Start-date column of the Details table
            const detailsDateCol = isPresident ? 3 : 4;
            const tables = {
                details: $('#tblDetails').DataTable($.extend({}, dtBase, {
                    data: detailRows,
                    columns: detailColumns,
                    deferRender: true,
                    order: [[detailsDateCol, 'desc']]
                })),
            };
            if ($('#tblOffice').length) tables.office = $('#tblOffice').DataTable($.extend({}, dtBase, { order: [[2, 'desc']] }));
            ['daily', 'weekly', 'monthly'].forEach(function(k) {
                tables[k] = $('#tbl-' + k).DataTable($.extend({}, dtBase, { order: [[0, 'desc']] }));
            });

            // Remember the open tab in this browser tab (not in the URL), so it stays
            // open after Apply / reload. Also fix column widths of hidden tables.
            const tabKey = 'staTab:' + window.location.pathname;

            $('#staTabs a[data-toggle="tab"]').on('shown.bs.tab', function(e) {
                const key = $(e.target).data('tab');
                if (tables[key]) tables[key].columns.adjust();
                try { sessionStorage.setItem(tabKey, key); } catch (err) {}
            });

            let savedTab = null;
            try { savedTab = sessionStorage.getItem(tabKey); } catch (err) {}
            if (savedTab && savedTab !== 'details' && $('#tab-' + savedTab).length) {
                $('#tab-' + savedTab).tab('show');
            }
        });
    </script>
@endsection

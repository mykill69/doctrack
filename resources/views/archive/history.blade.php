@extends('layouts.main')

@php
    $title = 'Archived History Logbook';
@endphp

@include('home.partials.sta_styles')
@include('archive.partials.styles')

@section('body')
    <div class="content-wrapper sta" style="background: var(--sta-bg);">
        <div class="content" style="padding-top: 1%;">
            <div class="container-fluid">

                {{-- ================= Header ================= --}}
                <section class="sta-header" aria-labelledby="histTitle">
                    <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap: 16px;">
                        <div style="min-width: 260px; flex: 1;">
                            <div class="sta-eyebrow"><i class="fas fa-history mr-1" aria-hidden="true"></i> Records Management</div>
                            <h1 id="histTitle" class="sta-title">Archived History Logbook</h1>
                            <p class="sta-subtitle">
                                Search and view transactions from archived years. Records here can be viewed but not changed.
                            </p>
                        </div>
                        <div class="d-flex flex-wrap align-items-center" style="gap: 8px;">
                            <span class="arch-readonly"><i class="fas fa-lock" aria-hidden="true"></i> Read-only</span>
                            <a href="{{ route('archive.index') }}" class="btn btn-light border sta-btn">
                                <i class="fas fa-archive mr-1" aria-hidden="true"></i> Archive Logbook
                            </a>
                        </div>
                    </div>
                </section>

                {{-- ================= Summary ================= --}}
                <section class="sta-kpis sta-kpis-4" aria-label="Archive summary">
                    <div class="sta-kpi kpi-brand">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Routing Slips</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-route"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum">{{ number_format($summary['routing_slip']) }}</div>
                        <div class="sta-kpi-sub">archived</div>
                    </div>
                    <div class="sta-kpi kpi-info">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Document Tracking</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-file-alt"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum">{{ number_format($summary['document_tracking']) }}</div>
                        <div class="sta-kpi-sub">archived transactions</div>
                    </div>
                    <div class="sta-kpi kpi-success">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Archived Years</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-calendar-check"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum">{{ number_format($summary['years']) }}</div>
                        <div class="sta-kpi-sub">{{ count($years) ? implode(', ', array_slice(collect($years)->all(), 0, 4)) . (count($years) > 4 ? '…' : '') : 'none yet' }}</div>
                    </div>
                    <div class="sta-kpi kpi-warning">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Last Archived</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-clock"></i></span>
                        </div>
                        <div class="sta-kpi-value is-text tnum">
                            {{ $summary['last_archived_at'] ? \Carbon\Carbon::parse($summary['last_archived_at'])->format('M j, Y') : 'Never' }}
                        </div>
                        <div class="sta-kpi-sub">
                            {{ $summary['last_archived_at'] ? \Carbon\Carbon::parse($summary['last_archived_at'])->format('h:i A') : 'No archive run yet' }}
                        </div>
                    </div>
                </section>

                @if (!$summary['routing_slip'] && !$summary['document_tracking'])
                    <div class="arch-empty mb-3">
                        <span class="arch-empty-icon" aria-hidden="true" style="color: var(--sta-info);"><i class="fas fa-info-circle"></i></span>
                        <div>
                            <div class="arch-empty-title">The archive is empty</div>
                            <p class="mb-0">
                                Nothing has been archived yet. Archived years will appear here after they are archived from the
                                <a href="{{ route('archive.index') }}">Archive Logbook</a>.
                            </p>
                        </div>
                    </div>
                @endif

                {{-- ================= Tabs ================= --}}
                <section class="sta-panel">
                    <div class="sta-panel-head">
                        <ul class="nav sta-tabs" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a class="nav-link active" id="routing-tab" data-toggle="tab" href="#routingPane" role="tab"
                                    aria-controls="routingPane" aria-selected="true">
                                    <i class="fas fa-route" aria-hidden="true"></i> Routing Slip
                                    <span class="count tnum">{{ number_format($summary['routing_slip']) }}</span>
                                </a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a class="nav-link" id="document-tab" data-toggle="tab" href="#documentPane" role="tab"
                                    aria-controls="documentPane" aria-selected="false">
                                    <i class="fas fa-file-alt" aria-hidden="true"></i> Document Tracking
                                    <span class="count tnum">{{ number_format($summary['document_tracking']) }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="tab-content sta-panel-body">
                        {{-- ---------- Routing Slip ---------- --}}
                        <div class="tab-pane fade show active" id="routingPane" role="tabpanel" aria-labelledby="routing-tab">
                            <div class="arch-filters" role="search" aria-label="Filter archived routing slips">
                                <div>
                                    <label for="routingYear">Year</label>
                                    <select id="routingYear" class="form-control archive-filter">
                                        <option value="">All archived years</option>
                                        @foreach ($years as $year)
                                            <option value="{{ $year }}">{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="routingDateFrom">Date From</label>
                                    <input type="date" id="routingDateFrom" class="form-control archive-filter">
                                </div>
                                <div>
                                    <label for="routingDateTo">Date To</label>
                                    <input type="date" id="routingDateTo" class="form-control archive-filter">
                                </div>
                                <div>
                                    <label for="routingCtrlNo">CTRL #</label>
                                    <input type="text" id="routingCtrlNo" class="form-control archive-filter" placeholder="e.g. 1234">
                                </div>
                                <div>
                                    <label for="routingSubject">Subject</label>
                                    <input type="text" id="routingSubject" class="form-control archive-filter" placeholder="Subject matter">
                                </div>
                                <div>
                                    <label for="routingSource">Source</label>
                                    <input type="text" id="routingSource" class="form-control archive-filter" placeholder="Source">
                                </div>
                                <div>
                                    <label for="routingActionUnit">Action Unit</label>
                                    <select id="routingActionUnit" class="form-control archive-filter">
                                        <option value="">All action units</option>
                                        @foreach ($actionUnits as $actionUnit)
                                            <option value="{{ $actionUnit }}">{{ $actionUnit }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="arch-filter-actions">
                                    <button type="button" id="routingApply" class="btn sta-btn sta-btn-primary">
                                        <i class="fas fa-filter mr-1"></i> Apply Filters
                                    </button>
                                    <button type="button" id="routingReset" class="btn btn-light border sta-btn">
                                        <i class="fas fa-undo mr-1"></i> Reset
                                    </button>
                                    <span class="arch-filter-hint"><i class="fas fa-keyboard mr-1" aria-hidden="true"></i>Tip: press Enter in any field to apply</span>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="routingHistoryTable" class="table table-hover arch-table" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>CTRL #</th>
                                            <th>Date Received</th>
                                            <th>Source</th>
                                            <th>Subject Matter</th>
                                            <th>Action Unit</th>
                                            <th>Received By/Date</th>
                                            <th>Action Taken</th>
                                            <th>Date Released</th>
                                            <th>Remarks</th>
                                            <th>File Name</th>
                                            <th>Updated Date/By</th>
                                            <th>Validity</th>
                                            <th>Logbook Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>

                        {{-- ---------- Document Tracking ---------- --}}
                        <div class="tab-pane fade" id="documentPane" role="tabpanel" aria-labelledby="document-tab">
                            <div class="arch-filters" role="search" aria-label="Filter archived document tracking">
                                <div>
                                    <label for="documentYear">Year</label>
                                    <select id="documentYear" class="form-control document-filter">
                                        <option value="">All archived years</option>
                                        @foreach ($years as $year)
                                            <option value="{{ $year }}">{{ $year }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div>
                                    <label for="documentDateFrom">Date From</label>
                                    <input type="date" id="documentDateFrom" class="form-control document-filter">
                                </div>
                                <div>
                                    <label for="documentDateTo">Date To</label>
                                    <input type="date" id="documentDateTo" class="form-control document-filter">
                                </div>
                                <div>
                                    <label for="documentCtrlNo">CTRL #</label>
                                    <input type="text" id="documentCtrlNo" class="form-control document-filter" placeholder="e.g. CPSU123">
                                </div>
                                <div>
                                    <label for="documentSubject">Subject</label>
                                    <input type="text" id="documentSubject" class="form-control document-filter" placeholder="Document title/type">
                                </div>
                                <div>
                                    <label for="documentSource">Source</label>
                                    <input type="text" id="documentSource" class="form-control document-filter" placeholder="Source">
                                </div>
                                <div class="arch-filter-actions">
                                    <button type="button" id="documentApply" class="btn sta-btn sta-btn-primary">
                                        <i class="fas fa-filter mr-1"></i> Apply Filters
                                    </button>
                                    <button type="button" id="documentReset" class="btn btn-light border sta-btn">
                                        <i class="fas fa-undo mr-1"></i> Reset
                                    </button>
                                    <span class="arch-filter-hint"><i class="fas fa-keyboard mr-1" aria-hidden="true"></i>Tip: press Enter in any field to apply</span>
                                </div>
                            </div>

                            <div class="table-responsive">
                                <table id="documentHistoryTable" class="table table-hover arch-table" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th>CTRL #</th>
                                            <th>Date Received</th>
                                            <th>Source</th>
                                            <th>Subject Matter</th>
                                            <th>Action Unit</th>
                                            <th>Received By/Date</th>
                                            <th>Action Taken</th>
                                            <th>Date Released</th>
                                            <th>Remarks</th>
                                            <th>File Name</th>
                                            <th>Updated Date/By</th>
                                            <th>Validity</th>
                                            <th>Logbook Status</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                </table>
                            </div>
                        </div>
                    </div>
                </section>

            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    <script>
        $(function() {
            var routingColumns = [
                { data: 'ctrl_no', name: 'ctrl_no' },
                { data: 'date_received', name: 'date_received' },
                { data: 'source', name: 'source' },
                { data: 'subject', name: 'subject' },
                { data: 'action_unit', name: 'action_unit' },
                { data: 'received_by_date', name: 'received_by_date' },
                { data: 'action_taken', name: 'action_taken' },
                { data: 'date_released', name: 'date_released' },
                { data: 'remarks', name: 'remarks', orderable: false, searchable: false },
                { data: 'file_name', name: 'file_name', orderable: false },
                { data: 'updated_by', name: 'updated_by' },
                { data: 'validity', name: 'validity', orderable: false, searchable: false },
                { data: 'logbook_status', name: 'logbook_status', orderable: false, searchable: false },
                { data: 'action', name: 'action', orderable: false, searchable: false }
            ];

            var documentColumns = routingColumns.map(function(column) {
                return Object.assign({}, column);
            });

            documentColumns[4].orderable = false;
            documentColumns[4].searchable = false;

            function filterData(prefix) {
                return {
                    year: $('#' + prefix + 'Year').val(),
                    date_from: $('#' + prefix + 'DateFrom').val(),
                    date_to: $('#' + prefix + 'DateTo').val(),
                    ctrl_no: $('#' + prefix + 'CtrlNo').val(),
                    subject: $('#' + prefix + 'Subject').val(),
                    source: $('#' + prefix + 'Source').val(),
                    action_unit: $('#' + prefix + 'ActionUnit').length ? $('#' + prefix + 'ActionUnit').val() : ''
                };
            }

            var commonOptions = {
                processing: true,
                serverSide: true,
                deferRender: true,
                pageLength: 25,
                lengthMenu: [
                    [25, 50, 100],
                    [25, 50, 100]
                ],
                searchDelay: 400,
                language: {
                    processing: '<i class="fas fa-spinner fa-spin"></i> Loading...',
                    search: 'Search:',
                    searchPlaceholder: 'Search archived records...',
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ entries',
                    infoFiltered: '(filtered from _MAX_ total entries)',
                    zeroRecords: 'No archived records found.',
                    emptyTable: 'No archived records found.',
                    paginate: {
                        first: 'First',
                        last: 'Last',
                        next: 'Next',
                        previous: 'Previous'
                    }
                }
            };

            var routingTable = $('#routingHistoryTable').DataTable($.extend({}, commonOptions, {
                ajax: {
                    url: "{{ route('archive.history.routingData') }}",
                    type: 'GET',
                    data: function(d) {
                        return $.extend({}, d, filterData('routing'));
                    }
                },
                columns: routingColumns,
                order: [[1, 'desc']]
            }));

            var documentTable = $('#documentHistoryTable').DataTable($.extend({}, commonOptions, {
                ajax: {
                    url: "{{ route('archive.history.documentData') }}",
                    type: 'GET',
                    data: function(d) {
                        return $.extend({}, d, filterData('document'));
                    }
                },
                columns: documentColumns,
                order: [[1, 'desc']]
            }));

            function reload(table) {
                table.ajax.reload();
            }

            $('#routingApply').on('click', function() {
                reload(routingTable);
            });

            $('#routingReset').on('click', function() {
                $('#routingYear, #routingActionUnit').val('');
                $('#routingDateFrom, #routingDateTo, #routingCtrlNo, #routingSubject, #routingSource').val('');
                routingTable.search('').draw();
            });

            $('#documentApply').on('click', function() {
                reload(documentTable);
            });

            $('#documentReset').on('click', function() {
                $('#documentYear').val('');
                $('#documentDateFrom, #documentDateTo, #documentCtrlNo, #documentSubject, #documentSource').val('');
                documentTable.search('').draw();
            });

            $('.archive-filter, .document-filter').on('keypress', function(event) {
                if (event.which === 13) {
                    event.preventDefault();
                    $(this).hasClass('archive-filter') ? reload(routingTable) : reload(documentTable);
                }
            });

            $('a[data-toggle="tab"]').on('shown.bs.tab', function(event) {
                if ($(event.target).attr('href') === '#documentPane') {
                    documentTable.columns.adjust().draw(false);
                } else {
                    routingTable.columns.adjust().draw(false);
                }
            });
        });
    </script>
@endpush

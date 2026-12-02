@extends('layouts.main')

@php
    $title = 'Archive Logbook';
    $typeLabels = ['routing_slip' => 'Routing Slip', 'document_tracking' => 'Document Tracking', 'both' => 'Both'];
@endphp

@include('home.partials.sta_styles')
@include('archive.partials.styles')

@section('body')
    <div class="content-wrapper sta" style="background: var(--sta-bg);">
        <div class="content" style="padding-top: 1%;">
            <div class="container-fluid">

                {{-- ================= Header ================= --}}
                <section class="sta-header" aria-labelledby="archTitle">
                    <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap: 16px;">
                        <div style="min-width: 260px; flex: 1;">
                            <div class="sta-eyebrow"><i class="fas fa-archive mr-1" aria-hidden="true"></i> Records Management</div>
                            <h1 id="archTitle" class="sta-title">Archive Logbook</h1>
                            <p class="sta-subtitle">
                                Move a previous year's transactions out of the daily logbooks to keep them fast and tidy.
                            </p>
                        </div>
                        <a href="{{ route('archive.history') }}" class="btn btn-light border sta-btn">
                            <i class="fas fa-history mr-1" aria-hidden="true"></i> View Archived History
                        </a>
                    </div>
                    <div class="arch-safe mt-3">
                        <i class="fas fa-shield-alt" aria-hidden="true"></i>
                        <div>
                            <strong>Nothing is deleted.</strong>
                            Archiving only marks records as archived — all data, attachments and history stay available
                            (read-only) in the Archived History Logbook.
                        </div>
                    </div>
                </section>

                {{-- ================= Summary ================= --}}
                <section class="sta-kpis sta-kpis-4" aria-label="Archive summary">
                    <div class="sta-kpi kpi-brand">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Archived Routing Slips</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-route"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum">{{ number_format($summary['routing_slip']) }}</div>
                        <div class="sta-kpi-sub">in the archive</div>
                    </div>
                    <div class="sta-kpi kpi-info">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Archived Documents</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-file-alt"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum">{{ number_format($summary['document_tracking']) }}</div>
                        <div class="sta-kpi-sub">document tracking transactions</div>
                    </div>
                    <div class="sta-kpi kpi-success">
                        <div class="sta-kpi-top">
                            <span class="sta-kpi-label">Archived Years</span>
                            <span class="sta-kpi-icon" aria-hidden="true"><i class="fas fa-calendar-check"></i></span>
                        </div>
                        <div class="sta-kpi-value tnum">{{ number_format($summary['years']) }}</div>
                        <div class="sta-kpi-sub">{{ count($years) }} {{ \Illuminate\Support\Str::plural('year', count($years)) }} ready to archive</div>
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

                {{-- ================= Archive a year ================= --}}
                <section class="sta-panel" aria-labelledby="archRunTitle">
                    <div class="arch-panel-head">
                        <h2 id="archRunTitle" class="arch-panel-title"><i class="fas fa-archive mr-2" aria-hidden="true"></i>Archive a Previous Year</h2>
                    </div>
                    <div class="sta-panel-body">
                        @if (empty($years))
                            <div class="arch-empty">
                                <span class="arch-empty-icon" aria-hidden="true"><i class="fas fa-check-circle"></i></span>
                                <div>
                                    <div class="arch-empty-title">You're all caught up</div>
                                    <p class="mb-0">
                                        There are no previous years eligible for archiving. Transactions from the current year
                                        ({{ now()->year }}) and years that were already archived are not listed.
                                    </p>
                                </div>
                            </div>
                        @else
                            <ol class="arch-steps" aria-label="Steps">
                                <li><span class="num">1</span> Choose a year and type</li>
                                <li><span class="num">2</span> Review the records found</li>
                                <li><span class="num">3</span> Archive</li>
                            </ol>

                            <div class="arch-form">
                                <div class="form-group">
                                    <label for="archiveYear">Previous Year</label>
                                    <select id="archiveYear" class="form-control">
                                        @foreach ($years as $year)
                                            <option value="{{ $year }}" {{ (string) $year === (string) $defaultYear ? 'selected' : '' }}>
                                                {{ $year }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="archiveType">Transaction Type</label>
                                    <select id="archiveType" class="form-control">
                                        <option value="both">Both</option>
                                        <option value="routing_slip">Routing Slip</option>
                                        <option value="document_tracking">Document Tracking</option>
                                    </select>
                                </div>
                                <div class="arch-form-actions">
                                    <button type="button" id="previewBtn" class="btn btn-light border sta-btn">
                                        <i class="fas fa-search mr-1"></i> Preview Records
                                    </button>
                                    <button type="button" id="archiveBtn" class="btn sta-btn sta-btn-primary" disabled>
                                        <i class="fas fa-archive mr-1"></i> Archive Selected Year
                                    </button>
                                </div>
                            </div>

                            <div id="previewPanel" class="mt-3" style="display: none;" aria-live="polite">
                                <div class="arch-preview">
                                    <div class="arch-preview-item">
                                        <span class="icon" style="--accent: var(--sta-brand); --accent-50: var(--sta-brand-50);" aria-hidden="true"><i class="fas fa-route"></i></span>
                                        <div>
                                            <div class="label">Routing Slips</div>
                                            <div class="value tnum" id="previewRouting">0</div>
                                        </div>
                                    </div>
                                    <div class="arch-preview-item">
                                        <span class="icon" style="--accent: var(--sta-info); --accent-50: var(--sta-info-50);" aria-hidden="true"><i class="fas fa-file-alt"></i></span>
                                        <div>
                                            <div class="label">Document Tracking</div>
                                            <div class="value tnum" id="previewDocument">0</div>
                                        </div>
                                    </div>
                                    <div class="arch-preview-item is-total">
                                        <span class="icon" style="--accent: var(--sta-warning); --accent-50: var(--sta-warning-50);" aria-hidden="true"><i class="fas fa-layer-group"></i></span>
                                        <div>
                                            <div class="label">Eligible Transactions</div>
                                            <div class="value tnum" id="previewTotal">0</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </section>

                {{-- ================= Recent operations ================= --}}
                <section class="sta-panel" aria-labelledby="archOpsTitle">
                    <div class="arch-panel-head">
                        <h2 id="archOpsTitle" class="arch-panel-title"><i class="fas fa-list-ul mr-2" aria-hidden="true"></i>Recent Archive Operations</h2>
                        <span class="arch-panel-note">Last 10</span>
                    </div>
                    <div class="sta-panel-body">
                        @if ($recentOperations->isEmpty())
                            <div class="sta-empty">
                                <i class="fas fa-inbox" aria-hidden="true"></i>
                                No archive operations yet. Each time a year is archived it will be recorded here.
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover mb-0">
                                    <thead>
                                        <tr>
                                            <th>Year</th>
                                            <th>Transaction Type</th>
                                            <th>Records</th>
                                            <th>Archived By</th>
                                            <th>Date Archived</th>
                                            <th>Status</th>
                                            <th>Message</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($recentOperations as $operation)
                                            <tr>
                                                <td class="font-weight-bold tnum">{{ $operation->archive_year }}</td>
                                                <td>{{ $typeLabels[$operation->transaction_type] ?? ucwords(str_replace('_', ' ', $operation->transaction_type)) }}</td>
                                                <td class="tnum font-weight-bold">{{ number_format($operation->records_count) }}</td>
                                                <td>{{ $operation->archivedBy ? trim($operation->archivedBy->fname . ' ' . $operation->archivedBy->lname) : 'N/A' }}</td>
                                                <td class="tnum">
                                                    @if ($operation->archived_at)
                                                        {{ \Carbon\Carbon::parse($operation->archived_at)->format('M j, Y') }}
                                                        <div class="cell-sub">{{ \Carbon\Carbon::parse($operation->archived_at)->format('h:i A') }}</div>
                                                    @else
                                                        <span class="cell-sub">N/A</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if ($operation->status === 'completed')
                                                        <span class="sta-status st-ontime"><i class="fas fa-check" aria-hidden="true"></i> Completed</span>
                                                    @elseif ($operation->status === 'skipped')
                                                        <span class="sta-status st-pending"><i class="fas fa-forward" aria-hidden="true"></i> Skipped</span>
                                                    @elseif ($operation->status === 'failed')
                                                        <span class="sta-status st-late"><i class="fas fa-times" aria-hidden="true"></i> Failed</span>
                                                    @else
                                                        <span class="sta-status arch-st-processing"><i class="fas fa-spinner" aria-hidden="true"></i> Processing</span>
                                                    @endif
                                                </td>
                                                <td><span class="cell-sub">{{ $operation->message ?: '—' }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </section>

            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    <script>
        $(function() {
            var previewData = null;
            var previewUrl = "{{ route('archive.preview') }}";
            var archiveUrl = "{{ route('archive.store') }}";
            var csrfToken = $('meta[name="csrf-token"]').attr('content');

            function resetPreview() {
                previewData = null;
                $('#previewPanel').hide();
                $('#archiveBtn').prop('disabled', true);
            }

            function countForType(type) {
                if (!previewData) {
                    return 0;
                }

                if (type === 'routing_slip') {
                    return previewData.routing_slip;
                }

                if (type === 'document_tracking') {
                    return previewData.document_tracking;
                }

                return previewData.total;
            }

            function refreshButtonState() {
                var count = countForType($('#archiveType').val());
                $('#archiveBtn').prop('disabled', !previewData || count <= 0);
            }

            function loadPreview() {
                var year = $('#archiveYear').val();

                if (!year) {
                    return;
                }

                $('#previewBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Loading...');

                $.ajax({
                    url: previewUrl,
                    type: 'GET',
                    data: { year: year },
                    dataType: 'json'
                }).done(function(response) {
                    previewData = response.counts;
                    $('#previewRouting').text(response.counts.routing_slip.toLocaleString());
                    $('#previewDocument').text(response.counts.document_tracking.toLocaleString());
                    $('#previewTotal').text(response.counts.total.toLocaleString());
                    $('#previewPanel').show();
                    refreshButtonState();
                }).fail(function(xhr) {
                    var message = xhr.responseJSON && xhr.responseJSON.message
                        ? xhr.responseJSON.message
                        : 'Unable to preview the selected year.';
                    Swal.fire('Error', message, 'error');
                }).always(function() {
                    $('#previewBtn').prop('disabled', false).html('<i class="fas fa-search mr-1"></i> Preview Records');
                });
            }

            $('#previewBtn').on('click', loadPreview);

            $('#archiveYear').on('change', function() {
                resetPreview();
                loadPreview();
            });

            $('#archiveType').on('change', function() {
                refreshButtonState();
            });

            $('#archiveBtn').on('click', function() {
                var year = $('#archiveYear').val();
                var type = $('#archiveType').val();
                var count = countForType(type);
                var typeLabel = $('#archiveType option:selected').text();

                if (!year || count <= 0) {
                    return;
                }

                Swal.fire({
                    title: 'Archive ' + year + '?',
                    html: 'You are about to archive <strong>' + count.toLocaleString() +
                        '</strong> ' + typeLabel + ' transaction(s) from <strong>' + year + '</strong>.' +
                        '<br><br><span class="text-muted">Records will only be marked as archived. All data, ' +
                        'files and history remain available in the Archived History Logbook.</span>',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Yes, archive records',
                    confirmButtonColor: '#1F5036',
                    cancelButtonText: 'Cancel'
                }).then(function(result) {
                    if (!result.isConfirmed) {
                        return;
                    }

                    $('#archiveBtn').prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-1"></i> Archiving...');

                    $.ajax({
                        url: archiveUrl,
                        type: 'POST',
                        data: {
                            _token: csrfToken,
                            year: year,
                            type: type
                        },
                        dataType: 'json'
                    }).done(function(response) {
                        Swal.fire({
                            title: response.status === 'completed' ? 'Archive Completed' : 'Nothing to Archive',
                            text: response.message,
                            icon: response.status === 'completed' ? 'success' : 'info'
                        }).then(function() {
                            window.location.reload();
                        });
                    }).fail(function(xhr) {
                        var message = xhr.responseJSON && xhr.responseJSON.message
                            ? xhr.responseJSON.message
                            : 'The archive operation failed.';
                        Swal.fire('Error', message, 'error');
                    }).always(function() {
                        $('#archiveBtn').prop('disabled', false).html('<i class="fas fa-archive mr-1"></i> Archive Selected Year');
                        refreshButtonState();
                    });
                });
            });

            if ($('#archiveYear').length) {
                loadPreview();
            }
        });
    </script>
@endpush

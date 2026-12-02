@extends('layouts.main')

@include('home.partials.sta_styles')

<style>
    #turnaroundReport.loading { opacity: .55; pointer-events: none; transition: opacity .15s ease; }
    .sta .sta-filter select.form-control { min-width: 170px; }
    .sta .dataTables_processing {
        background: rgba(255, 255, 255, .95); border: 1px solid var(--sta-line);
        border-radius: 8px; padding: 10px; font-weight: 600; z-index: 1000;
    }
</style>

@section('body')
    <div class="content-wrapper sta" style="background: var(--sta-bg);">
        <div class="content" style="padding-top: 1%;">
            <div class="container-fluid">

                {{-- ================= Header + filters ================= --}}
                <section class="sta-header" aria-labelledby="taTitle">
                    <div class="d-flex flex-wrap justify-content-between align-items-start" style="gap: 16px;">
                        <div style="min-width: 260px; flex: 1;">
                            <div class="sta-eyebrow"><i class="fas fa-clock mr-1" aria-hidden="true"></i> Turnaround Time Report</div>
                            <h1 id="taTitle" class="sta-title">
                                <span id="turnaroundTypeLabel">{{ strtoupper($typeLabel) }}</span>
                            </h1>
                            <p class="sta-subtitle">
                                <strong>Routing slips:</strong> from when Records routed the slip to the personnel until they acknowledged it.
                                <strong>Tracking documents:</strong> from when it was sent until it was acknowledged.
                                On Time = within 24 hours.
                            </p>
                        </div>

                        <form id="turnaroundFilterForm" class="sta-filter" onsubmit="return false;" aria-label="Filter report">
                            <div class="form-group">
                                <label for="type">Transaction Type</label>
                                <select id="type" class="form-control">
                                    <option value="routing" {{ $type === 'routing' ? 'selected' : '' }}>Routing Slips</option>
                                    <option value="tracking" {{ $type === 'tracking' ? 'selected' : '' }}>Tracking Documents</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="start_date">From</label>
                                <input type="date" id="start_date" class="form-control" value="{{ $startDate }}">
                            </div>
                            <div class="form-group">
                                <label for="end_date">To</label>
                                <input type="date" id="end_date" class="form-control" value="{{ $endDate }}">
                            </div>
                            <button type="submit" class="btn sta-btn sta-btn-primary">
                                <i class="fas fa-filter mr-1" aria-hidden="true"></i> Apply
                            </button>
                            <button type="button" id="turnaroundResetBtn" class="btn btn-light border sta-btn">
                                <i class="fas fa-undo mr-1" aria-hidden="true"></i> Reset
                            </button>
                            <span id="turnaroundLoading" class="sta-flow-note align-self-center" style="display: none;" role="status">
                                <i class="fas fa-spinner fa-spin mr-1" aria-hidden="true"></i> Loading...
                            </span>
                        </form>
                    </div>
                </section>

                <div id="turnaroundReport">
                    @include('home.partials.turnaround_report')
                </div>

            </div>
        </div>
    </div>
@endsection

@push('page_scripts')
    <script>
        $(document).ready(function() {
            const reportContainer = document.getElementById('turnaroundReport');
            const loadingIndicator = document.getElementById('turnaroundLoading');
            let requestSequence = 0;

            function initTurnaroundTable() {
                if (!document.getElementById('turnaroundTable')) {
                    return;
                }

                if ($.fn.DataTable.isDataTable('#turnaroundTable')) {
                    $('#turnaroundTable').DataTable().destroy();
                }

                // Rows: [personnel, office, ctrl, started, finished, minutes, durationText, onTime]
                let rows = [];
                try {
                    rows = JSON.parse(document.getElementById('turnaroundRows').textContent || '[]');
                } catch (e) {}

                $('#turnaroundTable').DataTable({
                    "data": rows,
                    "deferRender": true, // only the visible page is drawn
                    "autoWidth": false,
                    "pageLength": 25,
                    "lengthMenu": [
                        [10, 25, 50, 100, 200, 300, 400, 500],
                        [10, 25, 50, 100, 200, 300, 400, 500]
                    ],
                    "columns": [
                        { "data": 0, "render": STA.text, "className": "font-weight-bold" },
                        { "data": 1, "render": STA.text },
                        { "data": 2, "render": STA.text, "className": "dt-ctrl tnum" },
                        { "data": 3, "render": STA.date, "className": "tnum" },
                        { "data": 4, "render": STA.date, "className": "tnum" },
                        {
                            "data": 5,
                            "className": "tnum font-weight-bold",
                            "render": function(d, type, row) { return type === 'display' || type === 'filter' ? STA.esc(row[6]) : d; }
                        },
                        {
                            "data": 7,
                            "render": function(d, type) {
                                if (type === 'sort' || type === 'type') return d ? 1 : 0;
                                return type === 'display' ? STA.badge(d) : (d ? 'On Time' : 'Not on-time');
                            }
                        }
                    ],
                    "order": [
                        [3, "desc"]
                    ],
                    "language": {
                        "processing": '<i class="fas fa-spinner fa-spin"></i> Loading...',
                        "search": "Search:",
                        "searchPlaceholder": "Search transactions...",
                        "lengthMenu": "Show _MENU_ entries",
                        "info": "Showing _START_ to _END_ of _TOTAL_ entries",
                        "infoFiltered": "(filtered from _MAX_ total entries)",
                        "emptyTable": "No completed transactions found",
                        "zeroRecords": "No matching transactions found"
                    }
                });
            }

            function loadTurnaround() {
                const type = document.getElementById('type').value;
                const startDate = document.getElementById('start_date').value;
                const endDate = document.getElementById('end_date').value;
                const requestId = ++requestSequence;

                const params = new URLSearchParams();
                params.set('type', type);

                if (startDate !== '') {
                    params.set('start_date', startDate);
                }

                if (endDate !== '') {
                    params.set('end_date', endDate);
                }

                reportContainer.classList.add('loading');
                loadingIndicator.style.display = 'inline-block';

                fetch("{{ route('turnaround.data') }}?" + params.toString(), {
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(function(response) {
                        if (!response.ok) {
                            throw new Error('Unable to load the turnaround report.');
                        }

                        return response.json();
                    })
                    .then(function(data) {
                        if (requestId !== requestSequence) {
                            return;
                        }

                        if ($.fn.DataTable.isDataTable('#turnaroundTable')) {
                            $('#turnaroundTable').DataTable().destroy();
                        }

                        reportContainer.innerHTML = data.html;
                        document.getElementById('turnaroundTypeLabel').textContent = data.typeLabel;

                        initTurnaroundTable();
                    })
                    .catch(function(error) {
                        if (requestId !== requestSequence) {
                            return;
                        }

                        alert(error.message);
                    })
                    .finally(function() {
                        if (requestId !== requestSequence) {
                            return;
                        }

                        reportContainer.classList.remove('loading');
                        loadingIndicator.style.display = 'none';
                    });
            }

            document.getElementById('turnaroundFilterForm').addEventListener('submit', function(event) {
                event.preventDefault();
                loadTurnaround();
            });

            ['type', 'start_date', 'end_date'].forEach(function(id) {
                document.getElementById(id).addEventListener('change', loadTurnaround);
            });

            document.getElementById('turnaroundResetBtn').addEventListener('click', function() {
                document.getElementById('type').value = 'routing';
                document.getElementById('start_date').value = '';
                document.getElementById('end_date').value = '';
                loadTurnaround();
            });

            initTurnaroundTable();
        });
    </script>
@endpush

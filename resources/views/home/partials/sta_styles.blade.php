{{-- Shared design tokens/styles for the turnaround report pages (.sta scope) --}}
<style>
    /* ===== Slip Turnaround – design tokens ===== */
    .sta {
        --sta-brand: #1F5036;
        --sta-brand-600: #2a6a48;
        --sta-brand-50: #ecf4ef;
        --sta-ink: #1f2933;
        --sta-muted: #5b6672;
        --sta-line: #e3e8ee;
        --sta-surface: #ffffff;
        --sta-bg: #f4f6f8;
        --sta-success: #15803d;
        --sta-success-50: #e8f6ee;
        --sta-warning: #b45309;
        --sta-warning-50: #fdf3e3;
        --sta-danger: #b91c1c;
        --sta-danger-50: #fdecec;
        --sta-info: #0e7490;
        --sta-info-50: #e6f4f7;
        --sta-radius: 12px;
        --sta-shadow: 0 1px 2px rgba(16, 24, 40, .06), 0 1px 3px rgba(16, 24, 40, .08);
        color: var(--sta-ink);
        font-size: 15px;
    }

    .sta .tnum { font-variant-numeric: tabular-nums; }

    /* ----- Header ----- */
    .sta-header {
        background: var(--sta-surface);
        border: 1px solid var(--sta-line);
        border-top: 4px solid var(--sta-brand);
        border-radius: var(--sta-radius);
        box-shadow: var(--sta-shadow);
        padding: 18px 20px;
        margin-bottom: 18px;
    }
    .sta-eyebrow {
        font-size: .75rem; font-weight: 700; letter-spacing: .08em;
        text-transform: uppercase; color: var(--sta-brand);
    }
    .sta-title { font-size: 1.3rem; font-weight: 700; margin: 2px 0 4px; line-height: 1.3; }
    .sta-subtitle { color: var(--sta-muted); margin: 0; }

    .sta-flow { display: flex; flex-wrap: wrap; align-items: center; gap: 8px; margin-top: 12px; }
    .sta-flow-step {
        display: inline-flex; align-items: center; gap: 8px;
        background: var(--sta-brand-50); color: var(--sta-brand);
        border: 1px solid #cfe3d7; border-radius: 999px;
        padding: 5px 12px; font-weight: 600; font-size: .85rem;
    }
    .sta-flow-step .num {
        width: 20px; height: 20px; border-radius: 50%;
        background: var(--sta-brand); color: #fff;
        display: inline-flex; align-items: center; justify-content: center;
        font-size: .72rem;
    }
    .sta-flow-arrow { color: var(--sta-muted); }
    .sta-flow-note { color: var(--sta-muted); font-size: .82rem; }

    .sta-filter { display: flex; flex-wrap: wrap; gap: 10px; align-items: flex-end; }
    .sta-filter .form-group { margin: 0; }
    .sta-filter label { font-size: .75rem; font-weight: 600; color: var(--sta-muted); margin-bottom: 3px; display: block; }
    .sta-filter .form-control { min-height: 38px; border-radius: 8px; }
    .sta-btn { min-height: 38px; border-radius: 8px; font-weight: 600; padding: 6px 14px; }
    .sta-btn-primary { background: var(--sta-brand); border-color: var(--sta-brand); color: #fff; }
    .sta-btn-primary:hover, .sta-btn-primary:focus { background: var(--sta-brand-600); border-color: var(--sta-brand-600); color: #fff; }

    /* ----- KPI cards ----- */
    .sta-kpis { display: grid; grid-template-columns: repeat(5, minmax(0, 1fr)); gap: 14px; margin-bottom: 18px; }
    .sta-kpis.sta-kpis-4 { grid-template-columns: repeat(4, minmax(0, 1fr)); }
    @media (max-width: 1399.98px) { .sta-kpis { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 1199.98px) { .sta-kpis.sta-kpis-4 { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 767.98px) { .sta-kpis { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 479.98px) { .sta-kpis, .sta-kpis.sta-kpis-4 { grid-template-columns: 1fr; } }

    .sta-kpi {
        background: var(--sta-surface); border: 1px solid var(--sta-line);
        border-radius: var(--sta-radius); box-shadow: var(--sta-shadow);
        padding: 16px 16px 14px; position: relative; overflow: hidden;
        transition: transform .18s ease, box-shadow .18s ease;
    }
    .sta-kpi:hover { transform: translateY(-2px); box-shadow: 0 6px 16px rgba(16, 24, 40, .10); }
    .sta-kpi::before { content: ""; position: absolute; inset: 0 auto 0 0; width: 4px; background: var(--accent); }
    .sta-kpi-top { display: flex; justify-content: space-between; align-items: center; gap: 8px; }
    .sta-kpi-label { font-size: .78rem; font-weight: 700; letter-spacing: .04em; text-transform: uppercase; color: var(--sta-muted); }
    .sta-kpi-icon {
        width: 36px; height: 36px; border-radius: 10px; flex: 0 0 36px;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--accent-50); color: var(--accent);
    }
    .sta-kpi-value { font-size: 1.85rem; font-weight: 800; line-height: 1.15; margin-top: 8px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .sta-kpi-value.is-text { font-size: 1.2rem; white-space: normal; line-height: 1.3; min-height: 2.6em; }
    .sta-kpi-sub { font-size: .8rem; color: var(--sta-muted); margin-top: 2px; min-height: 1.2em; }
    .sta-kpi .progress { height: 6px; border-radius: 999px; background: #edf1f4; margin-top: 8px; }

    .kpi-info    { --accent: var(--sta-info);    --accent-50: var(--sta-info-50); }
    .kpi-brand   { --accent: var(--sta-brand);   --accent-50: var(--sta-brand-50); }
    .kpi-success { --accent: var(--sta-success); --accent-50: var(--sta-success-50); }
    .kpi-warning { --accent: var(--sta-warning); --accent-50: var(--sta-warning-50); }
    .kpi-danger  { --accent: var(--sta-danger);  --accent-50: var(--sta-danger-50); }

    /* ----- Panel + tabs ----- */
    .sta-panel {
        background: var(--sta-surface); border: 1px solid var(--sta-line);
        border-radius: var(--sta-radius); box-shadow: var(--sta-shadow); margin-bottom: 18px;
    }
    .sta-panel-head { padding: 14px 18px 0; border-bottom: 1px solid var(--sta-line); }
    .sta-chips { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 12px; }
    .sta-chip {
        display: inline-flex; align-items: center; gap: 6px;
        border-radius: 999px; padding: 4px 11px; font-size: .8rem; font-weight: 600;
        border: 1px solid transparent;
    }
    .chip-success { background: var(--sta-success-50); color: var(--sta-success); border-color: #bfe5cc; }
    .chip-danger  { background: var(--sta-danger-50);  color: var(--sta-danger);  border-color: #f5c2c2; }
    .chip-info    { background: var(--sta-info-50);    color: var(--sta-info);    border-color: #b9dfe7; }
    .chip-muted   { background: #f1f3f5; color: #46505a; border-color: #dde2e7; }
    .chip-warning { background: var(--sta-warning-50); color: var(--sta-warning); border-color: #f3d9ad; }

    .sta-tabs { border-bottom: 0; flex-wrap: nowrap; overflow-x: auto; scrollbar-width: thin; }
    .sta-tabs .nav-link {
        border: 0; border-bottom: 3px solid transparent; border-radius: 0;
        color: var(--sta-muted); font-weight: 600; padding: 10px 14px; white-space: nowrap;
        min-height: 44px; display: inline-flex; align-items: center; gap: 8px;
    }
    .sta-tabs .nav-link:hover { color: var(--sta-brand); background: var(--sta-brand-50); }
    .sta-tabs .nav-link.active { color: var(--sta-brand); border-bottom-color: var(--sta-brand); background: transparent; }
    .sta-tabs .nav-link .count {
        background: #eef1f4; color: #46505a; border-radius: 999px; font-size: .72rem; padding: 1px 8px;
    }
    .sta-tabs .nav-link.active .count { background: var(--sta-brand); color: #fff; }
    .sta-panel-body { padding: 16px 18px 18px; }

    /* ----- Tables ----- */
    .sta table.dataTable { border-collapse: collapse !important; }
    .sta .table thead th {
        background: #f7f9fa; color: #3d4752; font-size: .75rem; letter-spacing: .04em;
        text-transform: uppercase; border-bottom: 1px solid var(--sta-line) !important; border-top: 0;
        vertical-align: middle; white-space: nowrap;
    }
    .sta .table td { vertical-align: top; border-color: #eef1f4; font-size: .9rem; }
    .sta .table-hover tbody tr:hover { background: #f6faf7; }
    .sta .cell-sub { color: var(--sta-muted); font-size: .8rem; }
    .sta .ctrl { font-weight: 700; color: var(--sta-brand); }

    .sta-status {
        display: inline-flex; align-items: center; gap: 5px; white-space: nowrap;
        border-radius: 999px; padding: 3px 10px; font-size: .78rem; font-weight: 700;
    }
    .st-ontime  { background: var(--sta-success-50); color: var(--sta-success); }
    .st-late    { background: var(--sta-danger-50);  color: var(--sta-danger); }
    .st-pending { background: #f1f3f5; color: #46505a; }

    .sta-bar { display: flex; align-items: center; gap: 8px; min-width: 140px; }
    .sta-bar .progress { flex: 1; height: 8px; border-radius: 999px; background: #edf1f4; }
    .sta-bar .progress-bar { border-radius: 999px; }

    .sta-chart-card { border: 1px solid var(--sta-line); border-radius: 10px; padding: 14px; margin-bottom: 16px; }
    .sta-chart-title { font-weight: 700; font-size: .9rem; margin-bottom: 2px; }
    .sta-chart-note { color: var(--sta-muted); font-size: .78rem; margin-bottom: 10px; }
    .sta-chart-wrap { position: relative; height: 320px; }

    .sta-empty { text-align: center; padding: 36px 12px; color: var(--sta-muted); }
    .sta-empty i { font-size: 2rem; color: #c2cbd3; margin-bottom: 8px; display: block; }

    .sta a:focus-visible, .sta button:focus-visible, .sta .nav-link:focus-visible, .sta input:focus-visible {
        outline: 3px solid #86b7a0; outline-offset: 2px;
    }

    .sta .dt-buttons .btn { border-radius: 8px; font-weight: 600; }
    .sta .dataTables_filter input { border-radius: 8px; min-height: 34px; }

    .sta table.dataTable td.dt-ctrl { font-weight: 700; color: var(--sta-brand); }
    @media (prefers-reduced-motion: reduce) {
        .sta-kpi, .sta-kpi:hover { transition: none; transform: none; }
    }
</style>

<script>
    // Shared cell renderers for the turnaround DataTables (rows come from compact JSON).
    window.STA = {
        esc: function(v) {
            return String(v === null || v === undefined ? '' : v)
                .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;').replace(/'/g, '&#39;');
        },
        // text column (escaped)
        text: function(d) { return STA.esc(d); },
        // [timestamp, "M j, Y", "h:i A"] or null
        date: function(d, type) {
            if (type === 'sort' || type === 'type') return d ? d[0] : 0;
            if (!d) return type === 'display' ? '<span class="cell-sub">—</span>' : '';
            return type === 'display'
                ? STA.esc(d[1]) + '<div class="cell-sub">' + STA.esc(d[2]) + '</div>'
                : d[1] + ' ' + d[2];
        },
        badge: function(onTime, pendingText) {
            if (pendingText) {
                return '<span class="sta-status st-pending"><i class="fas fa-hourglass-half" aria-hidden="true"></i> ' + STA.esc(pendingText) + '</span>';
            }
            return onTime
                ? '<span class="sta-status st-ontime"><i class="fas fa-check" aria-hidden="true"></i> On Time</span>'
                : '<span class="sta-status st-late"><i class="fas fa-exclamation" aria-hidden="true"></i> Not on-time</span>';
        }
    };
</script>

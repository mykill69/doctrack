{{-- Archive pages – extra styles on top of home.partials.sta_styles (.sta scope) --}}
<style>
    .sta .arch-safe {
        display: flex; gap: 10px; align-items: flex-start;
        background: var(--sta-brand-50); border: 1px solid #cfe3d7; color: #23432f;
        border-radius: 10px; padding: 10px 14px; font-size: .88rem;
    }
    .sta .arch-safe > i { color: var(--sta-brand); margin-top: 3px; }

    .sta .arch-readonly {
        display: inline-flex; align-items: center; gap: 6px;
        background: #f1f3f5; color: #3d4752; border: 1px solid #dde2e7;
        border-radius: 999px; padding: 5px 12px; font-size: .8rem; font-weight: 700;
    }

    .sta .arch-panel-head {
        display: flex; justify-content: space-between; align-items: center; gap: 10px;
        padding: 14px 18px; border-bottom: 1px solid var(--sta-line);
    }
    .sta .arch-panel-title { font-size: 1rem; font-weight: 700; margin: 0; color: var(--sta-ink); }
    .sta .arch-panel-title i { color: var(--sta-brand); }
    .sta .arch-panel-note { color: var(--sta-muted); font-size: .8rem; }

    /* Steps */
    .sta .arch-steps { display: flex; flex-wrap: wrap; gap: 8px 22px; list-style: none; padding: 0; margin: 0 0 16px; }
    .sta .arch-steps li { display: inline-flex; align-items: center; gap: 8px; color: var(--sta-muted); font-weight: 600; font-size: .85rem; }
    .sta .arch-steps .num {
        width: 22px; height: 22px; border-radius: 50%; background: var(--sta-brand-50); color: var(--sta-brand);
        border: 1px solid #cfe3d7; display: inline-flex; align-items: center; justify-content: center; font-size: .75rem;
    }

    /* Form row */
    .sta .arch-form { display: flex; flex-wrap: wrap; gap: 12px; align-items: flex-end; }
    .sta .arch-form .form-group { margin: 0; min-width: 200px; }
    .sta .arch-form label { font-size: .75rem; font-weight: 600; color: var(--sta-muted); margin-bottom: 3px; display: block; }
    .sta .arch-form .form-control { min-height: 40px; border-radius: 8px; }
    .sta .arch-form-actions { display: flex; flex-wrap: wrap; gap: 8px; }
    .sta .sta-btn:disabled { opacity: .55; cursor: not-allowed; }

    /* Preview */
    .sta .arch-preview { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; }
    @media (max-width: 767.98px) { .sta .arch-preview { grid-template-columns: 1fr; } }
    .sta .arch-preview-item {
        display: flex; align-items: center; gap: 12px;
        border: 1px solid var(--sta-line); border-radius: 10px; padding: 12px 14px; background: #fbfcfd;
    }
    .sta .arch-preview-item.is-total { border-color: #f3d9ad; background: var(--sta-warning-50); }
    .sta .arch-preview-item .icon {
        width: 40px; height: 40px; border-radius: 10px; flex: 0 0 40px;
        display: inline-flex; align-items: center; justify-content: center;
        background: var(--accent-50); color: var(--accent);
    }
    .sta .arch-preview-item .label { font-size: .75rem; font-weight: 700; text-transform: uppercase; letter-spacing: .04em; color: var(--sta-muted); }
    .sta .arch-preview-item .value { font-size: 1.5rem; font-weight: 800; line-height: 1.2; }

    /* Empty state */
    .sta .arch-empty {
        display: flex; gap: 14px; align-items: center;
        border: 1px dashed #cfe3d7; background: #f7fbf8; border-radius: 10px; padding: 18px;
        color: var(--sta-muted);
    }
    .sta .arch-empty-icon { font-size: 1.8rem; color: var(--sta-success); }
    .sta .arch-empty-title { font-weight: 700; color: var(--sta-ink); margin-bottom: 2px; }

    .sta .arch-st-processing { background: var(--sta-warning-50); color: var(--sta-warning); }

    /* History filters */
    .sta .arch-filters {
        display: grid; grid-template-columns: repeat(6, minmax(0, 1fr)); gap: 12px;
        background: #f9fafb; border: 1px solid var(--sta-line); border-radius: 10px; padding: 14px; margin-bottom: 14px;
    }
    @media (max-width: 1399.98px) { .sta .arch-filters { grid-template-columns: repeat(3, minmax(0, 1fr)); } }
    @media (max-width: 767.98px) { .sta .arch-filters { grid-template-columns: 1fr; } }
    .sta .arch-filters label { font-size: .75rem; font-weight: 600; color: var(--sta-muted); margin-bottom: 3px; display: block; }
    .sta .arch-filters .form-control { min-height: 38px; border-radius: 8px; font-size: .88rem; }
    .sta .arch-filters .arch-filter-actions { display: flex; gap: 8px; align-items: flex-end; grid-column: 1 / -1; flex-wrap: wrap; }
    .sta .arch-filters .arch-filter-hint { color: var(--sta-muted); font-size: .78rem; margin-left: auto; align-self: center; }

    /* Server-side tables */
    .sta .arch-table { font-size: .84rem; }
    .sta .arch-table td { vertical-align: top; }
    .sta .dataTables_processing {
        background: rgba(255, 255, 255, .95); border: 1px solid var(--sta-line);
        border-radius: 8px; padding: 10px; font-weight: 600; z-index: 1000;
    }
</style>

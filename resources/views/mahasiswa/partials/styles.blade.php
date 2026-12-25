<style>
    .room-schedule-header,
    .room-schedule-controls,
    .room-date-navigation {
        display: flex;
        align-items: center;
    }

    .room-schedule-header {
        flex-wrap: wrap;
    }

    .room-schedule-controls {
        flex-wrap: wrap;
        justify-content: flex-end;
        gap: 10px;
    }

    .room-date-navigation {
        gap: 6px;
    }

    .room-date-navigation .control {
        width: 155px;
    }

    .room-schedule-meta {
        margin: 4px 0 0;
        color: var(--muted);
        font-size: .875rem;
    }

    .room-schedule-grid-wrap {
        border: 1px solid #ececf1;
        border-radius: 10px;
        max-height: min(68vh, 680px);
    }

    .room-schedule-grid {
        min-width: 1030px;
        table-layout: fixed;
    }

    .room-schedule-grid th,
    .room-schedule-grid td {
        padding: 5px;
        border-right: 1px solid #ececf1;
        border-top: 1px solid #ececf1;
        text-align: center;
    }

    .room-schedule-grid thead th {
        position: sticky;
        z-index: 3;
        top: 0;
        min-width: 34px;
        background: #566168;
        color: #fff;
        font-size: .75rem;
        letter-spacing: 0;
        text-align: center;
        text-transform: none;
    }

    .room-schedule-grid thead th:first-child,
    .room-schedule-grid .room-schedule-name {
        position: sticky;
        left: 0;
        width: 210px;
        min-width: 210px;
        text-align: left;
    }

    .room-schedule-grid thead th:first-child {
        z-index: 4;
    }

    .room-schedule-grid tbody .room-schedule-name {
        z-index: 2;
        background: #fff;
        color: var(--ink);
        font-size: .875rem;
        letter-spacing: 0;
        text-transform: none;
    }

    .room-schedule-grid thead th:nth-child(2),
    .room-schedule-grid .room-schedule-capacity {
        width: 105px;
    }

    .room-name-button {
        display: inline-flex;
        padding: 0;
        border: 0;
        background: transparent;
        color: #4774aa;
        font: inherit;
        font-weight: 650;
        text-align: left;
        text-decoration: none;
    }

    .room-name-button:hover {
        color: var(--brand);
        text-decoration: underline;
    }

    .room-hour-slot-link {
        cursor: pointer;
        text-decoration: none;
    }

    .room-hour-slot {
        display: block;
        width: 100%;
        min-width: 24px;
        height: 32px;
        padding: 0;
        border: 0;
        border-radius: 2px;
        background: #fff;
    }

    button.room-hour-slot {
        cursor: pointer;
    }

    button.room-hour-slot:hover,
    button.room-hour-slot:focus-visible {
        outline: 2px solid #31333b;
        outline-offset: -2px;
    }

    .room-hour-slot.is-available {
        background: #fff;
    }

    .room-hour-slot.is-partial,
    .room-hour-slot.is-pending {
        background: #f2bf00;
    }

    .room-hour-slot.is-approved {
        background: #e94d5b;
    }

    .room-hour-slot.is-class {
        background: #4838ed;
    }

    .room-hour-slot.is-closed {
        background: #aeb9ca;
    }

    .room-schedule-legend {
        display: flex;
        flex-wrap: wrap;
        gap: 10px 18px;
        margin-top: 15px;
        color: #686a75;
        font-size: .75rem;
    }

    .room-schedule-legend span {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .room-schedule-legend .room-hour-slot {
        width: 16px;
        min-width: 16px;
        height: 16px;
        border: 1px solid rgba(30, 32, 40, .12);
    }

    .room-schedule-help {
        margin: 10px 0 0;
        color: var(--muted);
        font-size: .75rem;
    }

    .room-schedule-detail-wrap {
        border: 1px solid #ececf1;
        border-radius: 10px;
    }

    .room-schedule-detail-table {
        min-width: 440px;
    }

    .room-schedule-detail-table th:first-child,
    .room-schedule-detail-table td:first-child {
        width: 90px;
        text-align: center;
        white-space: nowrap;
    }

    .room-schedule-detail-row.is-closed td {
        background: #aeb9ca;
    }

    .room-schedule-detail-row.is-approved td:last-child {
        background: #e94d5b;
        color: #fff;
    }

    .room-schedule-detail-row.is-pending td:last-child,
    .room-schedule-detail-row.is-partial td:last-child {
        background: #f2bf00;
        color: #292b35;
    }

    .room-schedule-detail-row.is-class td:last-child {
        background: #4838ed;
        color: #fff;
    }

    .room-schedule-detail-row.is-selected td:first-child {
        box-shadow: inset 0 0 0 2px var(--brand);
        font-weight: 750;
    }

    .room-schedule-entry + .room-schedule-entry {
        margin-top: 5px;
    }

    .room-schedule-available {
        display: block;
        margin-top: 6px;
        font-weight: 700;
    }

    @media (max-width: 760px) {
        .room-schedule-header,
        .room-schedule-controls {
            align-items: flex-start;
            flex-direction: column;
        }

        .room-schedule-controls,
        .room-schedule-controls .search-control {
            width: 100%;
        }
    }

    .room-schedule-note {
        margin-bottom: 14px;
        font-size: .875rem;
    }

    .dashboard-view .page-eyebrow,
    .dashboard-view .data-table th,
    .dashboard-view .status,
    .dashboard-view .stat-card-footnote,
    .dashboard-view .field-hint,
    .dashboard-view .activity-copy small {
        font-size: .75rem;
    }

    .dashboard-view .dashboard-banner p,
    .dashboard-view .page-heading p:not(.page-eyebrow),
    .dashboard-view .surface-header p,
    .dashboard-view .stat-card-label,
    .dashboard-view .data-table td,
    .dashboard-view .cell-main strong,
    .dashboard-view .table-footer,
    .dashboard-view .notice-card,
    .dashboard-view .field label,
    .dashboard-view .control,
    .dashboard-view .control-select,
    .dashboard-view .control-textarea,
    .dashboard-view .file-input,
    .dashboard-view .btn-primary,
    .dashboard-view .btn-secondary,
    .dashboard-view .btn-quiet,
    .dashboard-view .activity-copy strong,
    .dashboard-view .room-schedule-meta,
    .dashboard-view .room-schedule-detail-table td,
    .dashboard-view .room-schedule-note {
        font-size: .875rem;
    }
</style>

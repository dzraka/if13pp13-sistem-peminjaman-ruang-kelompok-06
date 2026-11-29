<style>
    .visually-hidden {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
        clip-path: inset(50%);
    }

    .dialog {
        position: fixed;
        top: 50%;
        left: 50%;
        width: min(760px, calc(100vw - 36px));
        min-height: 300px;
        max-height: min(84vh, 760px);
        margin: 0;
        transform: translate(-50%, -50%);
        padding: 0;
        overflow: auto;
        border: 1px solid #e9e9ee;
        border-radius: 17px;
        background: #fff;
        color: var(--ink);
        box-shadow: 0 25px 85px rgba(26,27,34,.24);
    }

    .dialog::backdrop {
        background: rgba(28, 27, 33, .45);
        backdrop-filter: blur(3px);
    }

    .dialog-header, .dialog-footer {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        padding: 18px 22px;
    }

    .dialog-header {
        border-bottom: 1px solid #efeff3;
    }

    .dialog-header h2 {
        margin: 0;
        font-size: 17px;
    }

    .dialog-close {
        display: grid;
        width: 28px;
        height: 28px;
        place-items: center;
        border: 1px solid #ececf1;
        border-radius: 8px;
        background: #fff;
        color: #686a75;
    }

    .dialog-body {
        min-height: 190px;
        padding: 22px;
    }

    .dialog-body .cell-secondary {
        color: #626572;
        font-size: 14px;
        line-height: 1.65;
    }

    .dialog-footer {
        justify-content: flex-end;
        border-top: 1px solid #efeff3;
        background: #fcfcfd;
    }

    .toast {
        position: fixed;
        z-index: 80;
        right: 22px;
        bottom: 22px;
        max-width: min(400px, calc(100% - 32px));
        padding: 12px 15px;
        border: 1px solid #e6e0d7;
        border-radius: 11px;
        background: #fffdf9;
        box-shadow: 0 10px 35px rgba(32,32,38,.14);
        color: #66543c;
        font-size: 10px;
        line-height: 1.5;
    }

    .dashboard-mobile-nav {
        display: none;
    }

    @media (max-width: 1050px) {
        .dashboard-shell {
            grid-template-columns: 215px minmax(0, 1fr);
        }

        .stats-grid.stats-four {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }

        .room-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 760px) {
        .dashboard-shell {
            display: block;
        }

        .dashboard-shell.sidebar-hidden .dashboard-sidebar {
            display: none;
        }

        .dashboard-sidebar {
            position: static;
            display: flex;
            flex-direction: row;
            align-items: center;
            height: auto;
            min-height: 57px;
            padding: 8px 13px;
            border-right: 0;
            border-bottom: 1px solid var(--line);
        }

        .dashboard-brand-mark {
            width: 34px;
            height: 34px;
            flex-basis: 34px;
        }

        .dashboard-brand-copy strong {
            max-width: 145px;
            font-size: 9px;
        }

        .dashboard-brand-copy small, .dashboard-menu-label {
            display: none;
        }

        .dashboard-menu {
            display: flex;
            gap: 3px;
            margin-left: auto;
        }

        .dashboard-menu a {
            position: relative;
            justify-content: center;
            gap: 0;
            width: 35px;
            min-height: 35px;
            padding: 0;
        }

        .dashboard-menu a span:not(.menu-count) {
            position: absolute;
            width: 1px;
            height: 1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
        }

        .menu-count {
            position: absolute;
            transform: translate(10px, -10px);
        }

        .dashboard-topbar {
            position: static;
            min-height: 57px;
            padding: 0 15px;
        }

        .dashboard-topbar-title small {
            display: none;
        }

        .dashboard-main {
            padding: 23px 15px 28px;
        }

        .split-grid {
            grid-template-columns: 1fr;
        }

        .dashboard-mobile-nav {
            display: flex;
            justify-content: space-around;
            gap: 6px;
            padding: 8px 10px max(8px, env(safe-area-inset-bottom));
            border-top: 1px solid var(--line);
            background: rgba(255,255,255,.96);
        }
    }

    @media (max-width: 520px) {
        body {
            min-width: 320px;
        }

        .dashboard-brand-copy strong {
            max-width: 108px;
        }

        .dashboard-user-copy, .dashboard-logout span {
            display: none;
        }

        .dashboard-logout {
            width: 32px;
            justify-content: center;
            margin-left: 0;
            padding: 0;
        }

        .page-heading {
            align-items: flex-start;
            flex-direction: column;
            gap: 13px;
        }

        .stats-grid, .stats-grid.stats-four {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 9px;
        }

        .stat-card {
            padding: 12px;
        }

        .stat-card-value {
            font-size: 21px;
        }

        .dashboard-banner {
            align-items: flex-start;
            flex-direction: column;
            padding: 19px;
        }

        .banner-date {
            padding: 8px 10px;
        }

        .surface-header, .surface-body {
            padding-right: 13px;
            padding-left: 13px;
        }

        .field-grid {
            grid-template-columns: 1fr;
        }

        .field-grid .field-full {
            grid-column: auto;
        }

        .room-grid {
            grid-template-columns: 1fr;
        }

        .data-table {
            min-width: 620px;
        }

        .table-tools {
            width: 100%;
        }

        .table-tools .search-control, .table-tools .control-select {
            width: 100%;
        }

        .calendar-cell {
            min-height: 48px;
            padding: 5px;
            font-size: 8px;
        }

        .calendar-event {
            font-size: 6px;
        }
    }

    @media (prefers-reduced-motion: reduce) {
        *, *::before, *::after {
            scroll-behavior: auto !important;
            animation-duration: .01ms !important;
            transition-duration: .01ms !important;
        }
    }
</style>
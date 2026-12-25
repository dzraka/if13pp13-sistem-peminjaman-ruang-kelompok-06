<style>
    .dashboard-banner {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        overflow: hidden;
        padding: 23px 25px;
        border-radius: 17px;
        background:
            radial-gradient(circle at 90% 20%, rgba(255,255,255,.18), transparent 28%),
            linear-gradient(125deg, #a9212d, #cf3945 70%, #b72b39);
        box-shadow: 0 12px 30px rgba(184,36,50,.14);
        color: white;
    }

    .dashboard-banner::after {
        position: absolute;
        top: -90px;
        right: 12%;
        width: 205px;
        height: 205px;
        border: 1px solid rgba(255,255,255,.15);
        border-radius: 50%;
        content: "";
        pointer-events: none;
    }

    .dashboard-banner-copy {
        position: relative;
        z-index: 1;
        max-width: 560px;
    }

    .dashboard-banner-copy .semester-pill {
        display: inline-flex;
        align-items: center;
        gap: 7px;
        padding: 5px 9px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 999px;
        background: rgba(255,255,255,.1);
        font-size: 8px;
        font-weight: 650;
    }

    .semester-pill::before {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #86deb0;
        content: "";
    }

    .dashboard-banner h1 {
        margin: 13px 0 6px;
        font-size: clamp(21px, 2.5vw, 28px);
        letter-spacing: -.04em;
    }

    .dashboard-banner p {
        max-width: 490px;
        margin: 0;
        color: rgba(255,255,255,.79);
        font-size: 10px;
        line-height: 1.7;
    }

    .banner-date {
        position: relative;
        z-index: 1;
        flex: 0 0 auto;
        padding: 11px 13px;
        border: 1px solid rgba(255,255,255,.2);
        border-radius: 11px;
        background: rgba(255,255,255,.11);
        font-size: 9px;
        backdrop-filter: blur(8px);
    }

    .btn-primary, .btn-secondary, .btn-danger, .btn-success, .btn-blue, .btn-quiet {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        min-height: 35px;
        padding: 0 12px;
        border: 1px solid transparent;
        border-radius: 9px;
        font-size: 9px;
        font-weight: 700;
        text-decoration: none;
        transition: background-color .15s ease, border-color .15s ease, color .15s ease, transform .15s ease;
    }

    .btn-primary:hover, .btn-success:hover, .btn-danger:hover, .btn-blue:hover {
        transform: translateY(-1px);
    }

    .btn-primary {
        background: var(--brand);
        box-shadow: 0 5px 12px rgba(191,38,52,.16);
        color: #fff;
    }

    .btn-primary:hover {
        background: var(--brand-dark);
    }

    .btn-primary:disabled, .btn-secondary:disabled, .btn-success:disabled, .btn-danger:disabled, .btn-blue:disabled {
        cursor: not-allowed;
        opacity: .58;
        transform: none;
    }

    .btn-secondary, .btn-quiet {
        border-color: #e8e8ed;
        background: #fff;
        color: #61636f;
    }

    .btn-secondary:hover, .btn-quiet:hover {
        border-color: #ebc8ca;
        color: var(--brand);
    }

    .btn-blue {
        background: #2563eb;
        box-shadow: 0 5px 12px rgba(37,99,235,.16);
        color: #fff;
    }

    .btn-blue:hover {
        background: #1d4ed8;
    }

    .btn-danger {
        border-color: #f3d9db;
        background: #fff5f5;
        color: #b6323d;
    }

    .btn-danger:hover {
        background: #a51e2b;
    }

    .btn-success {
        background: #338466;
        color: white;
    }

    .btn-success:hover {
        background: #286d53;
    }

    .toolbar {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .control, .control-select, .control-textarea {
        width: 100%;
        min-height: 36px;
        padding: 8px 10px;
        border: 1px solid #e6e7ec;
        border-radius: 9px;
        outline: none;
        background: #fff;
        color: #353743;
        font-size: 10px;
        transition: border-color .15s, box-shadow .15s;
    }

    .control:focus, .control-select:focus, .control-textarea:focus {
        border-color: #d78c92;
        box-shadow: 0 0 0 3px rgba(191,38,52,.08);
    }

    .control::placeholder, .control-textarea::placeholder {
        color: #a1a2ab;
    }

    .control-textarea {
        min-height: 86px;
        resize: vertical;
        line-height: 1.55;
    }

    .search-control {
        width: min(250px, 100%);
    }

    .field-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 13px;
    }

    .field-grid .field-full {
        grid-column: 1 / -1;
    }

    .field {
        display: grid;
        align-content: start;
        gap: 6px;
    }

    .field label, .field-label {
        color: #444651;
        font-size: 9px;
        font-weight: 700;
    }

    .field-hint {
        color: var(--muted);
        font-size: 8px;
        line-height: 1.5;
    }

    .file-input {
        min-height: 40px;
        padding: 8px;
        border: 1px dashed #dedfe5;
        border-radius: 9px;
        background: #fcfcfd;
        color: #666873;
        font-size: 9px;
    }

    .table-tools {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .table-wrap {
        overflow: auto;
        border-top: 1px solid #f0f0f3;
    }

    .data-table {
        width: 100%;
        border-collapse: collapse;
        text-align: left;
    }

    .data-table th {
        padding: 10px 13px;
        background: #fcfcfd;
        color: #8c8e98;
        font-size: 8px;
        font-weight: 750;
        letter-spacing: .06em;
        text-transform: uppercase;
        white-space: nowrap;
    }

    .data-table td {
        padding: 11px 13px;
        border-top: 1px solid #f1f1f4;
        color: #686a75;
        font-size: 9px;
        vertical-align: middle;
    }

    .data-table tbody tr {
        transition: background-color .13s ease;
    }

    .data-table tbody tr:hover {
        background: #fffdfd;
    }

    .cell-main {
        display: grid;
        gap: 4px;
        min-width: 108px;
    }

    .cell-main strong {
        color: #353640;
        font-size: 9px;
        font-weight: 700;
    }

    .cell-main small, .cell-secondary {
        color: #92949e;
        font-size: 8px;
        line-height: 1.45;
    }

    .status {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 8px;
        border-radius: 999px;
        background: var(--status-bg, #f1f1f4);
        color: var(--status-color, #666873);
        font-size: 8px;
        font-weight: 700;
        white-space: nowrap;
    }

    .status::before {
        width: 5px;
        height: 5px;
        border-radius: 50%;
        background: currentColor;
        content: "";
    }

    .status.pending {
        --status-bg: #fff5e8;
        --status-color: #a96d1c;
    }

    .status.approved, .status.active {
        --status-bg: #eaf7ef;
        --status-color: #34815f;
    }

    .status.class {
        --status-bg: #edf4ff;
        --status-color: #4774aa;
    }

    .status.rejected, .status.inactive {
        --status-bg: #fff0f0;
        --status-color: #b13a43;
    }

    .status.cancelled {
        --status-bg: #f1f1f4;
        --status-color: #767681;
    }

    .table-count {
        display: inline-flex;
        align-items: center;
        padding: 4px 7px;
        border-radius: 999px;
        background: var(--brand-soft);
        color: var(--brand);
        font-size: 8px;
        font-weight: 700;
    }

    .table-footer {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 10px 15px;
        border-top: 1px solid #f0f0f3;
        color: #92949e;
        font-size: 8px;
    }

    .table-footer p {
        margin: 0;
    }

    .empty-state {
        padding: 32px 16px;
        color: #92949e;
        font-size: 9px;
        text-align: center;
    }

    .empty-state i {
        display: block;
        margin-bottom: 8px;
        color: #c2c3ca;
        font-size: 23px;
    }

    .split-grid {
        display: grid;
        grid-template-columns: minmax(0, 1.45fr) minmax(260px, .75fr);
        align-items: start;
        gap: 15px;
    }

    .booking-detail-page .detail-list {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 10px;
        margin: 0;
    }

    .booking-detail-page .detail-list > div {
        min-width: 0;
        padding: 12px 14px;
        border: 1px solid var(--line);
        border-radius: 11px;
        background: #fcfcfd;
    }

    .booking-detail-page .detail-list > div:nth-child(n + 5) {
        grid-column: 1 / -1;
    }

    .booking-detail-page .detail-list dt {
        color: var(--muted);
        font-size: 11px;
        font-weight: 700;
        letter-spacing: .035em;
        text-transform: uppercase;
    }

    .booking-detail-page .detail-list dd {
        margin: 5px 0 0;
        color: var(--ink);
        font-size: 14px;
        font-weight: 600;
        line-height: 1.55;
        overflow-wrap: anywhere;
    }

    .booking-detail-page .detail-list > div:first-child dd span {
        display: block;
        margin-top: 2px;
        color: var(--muted);
        font-size: 12px;
        font-weight: 500;
    }

    .booking-detail-page .booking-document-link {
        width: fit-content;
    }

    .booking-detail-page .booking-history-list {
        display: grid;
        gap: 0;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .booking-detail-page .booking-history-list li {
        position: relative;
        display: grid;
        gap: 5px;
        min-width: 0;
        padding: 2px 0 20px 24px;
    }

    .booking-detail-page .booking-history-list li::before,
    .booking-detail-page .booking-history-list li::after {
        position: absolute;
        left: 3px;
        content: "";
    }

    .booking-detail-page .booking-history-list li::before {
        z-index: 1;
        top: 5px;
        width: 10px;
        height: 10px;
        border: 2px solid #fff;
        border-radius: 50%;
        background: var(--brand);
        box-shadow: 0 0 0 1px var(--brand);
    }

    .booking-detail-page .booking-history-list li::after {
        top: 17px;
        bottom: 0;
        left: 8px;
        width: 1px;
        background: var(--line);
    }

    .booking-detail-page .booking-history-list li:last-child {
        padding-bottom: 0;
    }

    .booking-detail-page .booking-history-list li:last-child::after {
        display: none;
    }

    .booking-detail-page .booking-history-list strong {
        font-size: 14px;
    }

    .booking-detail-page .booking-history-list span {
        color: var(--muted);
        font-size: 12px;
        line-height: 1.5;
    }

    .booking-detail-page .booking-cancel-form {
        margin-top: 16px;
        padding-top: 16px;
        border-top: 1px solid var(--line);
    }

    @media (max-width: 520px) {
        .booking-detail-page .detail-list {
            grid-template-columns: 1fr;
        }

        .booking-detail-page .booking-document-link {
            width: 100%;
        }
    }

    .stack {
        display: grid;
        gap: 13px;
    }

    .notice-card {
        padding: 14px;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        background: #fffbf6;
        color: #795b37;
        font-size: 9px;
        line-height: 1.65;
    }

    .notice-card strong {
        color: #1f2937;
    }

    .room-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .room-card {
        padding: 14px;
        border: 1px solid #ededf1;
        border-radius: 13px;
        background: #fff;
        transition: transform .16s, box-shadow .16s;
    }

    .room-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(34,36,48,.06);
    }

    .room-card-top {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 9px;
    }

    .room-card-icon {
        display: grid;
        width: 33px;
        height: 33px;
        place-items: center;
        border-radius: 10px;
        background: #fff1f1;
        color: var(--brand);
        font-size: 15px;
    }

    .room-card h3 {
        margin: 12px 0 4px;
        font-size: 11px;
    }

    .room-card p {
        margin: 0;
        color: var(--muted);
        font-size: 8px;
        line-height: 1.6;
    }

    .room-card-meta {
        display: flex;
        justify-content: space-between;
        gap: 8px;
        margin-top: 13px;
        padding-top: 10px;
        border-top: 1px solid #f0f0f3;
        color: #777984;
        font-size: 8px;
    }

    .calendar-grid {
        display: grid;
        grid-template-columns: repeat(7, minmax(0, 1fr));
        gap: 6px;
    }

    .calendar-cell {
        min-height: 63px;
        padding: 7px;
        border: 1px solid #eeeeF2;
        border-radius: 8px;
        background: #fff;
        color: #4a4b55;
        font-size: 9px;
    }

    .calendar-cell.is-muted {
        color: #b4b5bc;
        background: #fcfcfd;
    }

    .calendar-cell.is-today {
        border-color: #edc4c7;
        background: #fff6f6;
    }

    .calendar-event {
        display: block;
        overflow: hidden;
        margin-top: 5px;
        padding: 3px 4px;
        border-radius: 5px;
        background: #fff0f0;
        color: var(--brand);
        font-size: 7px;
        line-height: 1.3;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .activity-list {
        display: grid;
    }

    .activity-item {
        display: grid;
        grid-template-columns: 28px minmax(0, 1fr) auto;
        align-items: center;
        gap: 10px;
        padding: 11px 0;
        border-bottom: 1px solid #f1f1f4;
    }

    .activity-item:last-child {
        border-bottom: 0;
    }

    .activity-icon {
        display: grid;
        width: 28px;
        height: 28px;
        place-items: center;
        border-radius: 9px;
        background: #f7f5f4;
        color: #77717a;
        font-size: 12px;
    }

    .activity-copy strong {
        display: block;
        color: #444550;
        font-size: 9px;
    }

    .activity-copy small {
        display: block;
        margin-top: 4px;
        color: #92949e;
        font-size: 8px;
    }
</style>
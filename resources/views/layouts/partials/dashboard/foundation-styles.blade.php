<style>
    :root {
        --brand: #bf2634;
        --brand-dark: #a51e2b;
        --brand-soft: #fff1f1;
        --ink: #292b35;
        --muted: #8a8d98;
        --line: #ececf1;
        --canvas: #f7f7fa;
        --green: #318465;
        --amber: #ae751e;
        --blue: #4774aa;
    }

    body {
        min-width: 360px;
        min-height: 100vh;
        color: var(--ink);
        background:
            radial-gradient(ellipse at 86% 0, rgba(191, 38, 52, .045), transparent 28%),
            var(--canvas);
    }

    button, input, select, textarea {
        font: inherit;
    }

    button, a, select {
        -webkit-tap-highlight-color: transparent;
    }

    button {
        cursor: pointer;
    }

    .dashboard-shell {
        display: grid;
        grid-template-columns: 248px minmax(0, 1fr);
        min-height: 100vh;
        color: var(--ink);
        background:
            radial-gradient(ellipse at 86% 0, rgba(191, 38, 52, .045), transparent 28%),
            var(--canvas);
    }

    .dashboard-sidebar {
        position: sticky;
        top: 0;
        display: flex;
        flex-direction: column;
        height: 100vh;
        padding: 23px 15px 15px;
        border-right: 1px solid var(--line);
        background: rgba(255,255,255,.92);
    }

    .dashboard-shell.sidebar-collapsed {
        grid-template-columns: 76px minmax(0, 1fr);
    }

    .dashboard-shell.sidebar-collapsed .dashboard-sidebar {
        padding-right: 12px;
        padding-left: 12px;
    }

    .dashboard-shell.sidebar-collapsed .dashboard-brand {
        justify-content: center;
        padding: 0;
    }

    .dashboard-shell.sidebar-collapsed .dashboard-brand-copy,
    .dashboard-shell.sidebar-collapsed .dashboard-menu-label {
        display: none;
    }

    .dashboard-shell.sidebar-collapsed .dashboard-menu a {
        position: relative;
        justify-content: center;
        gap: 0;
        padding: 0;
        font-size: 0;
    }

    .dashboard-shell.sidebar-collapsed .dashboard-menu a span:not(.menu-count) {
        position: absolute;
        width: 1px;
        height: 1px;
        overflow: hidden;
        clip: rect(0, 0, 0, 0);
        white-space: nowrap;
    }

    .dashboard-shell.sidebar-collapsed .dashboard-menu a:hover {
        transform: none;
    }

    .dashboard-shell.sidebar-collapsed .menu-count {
        display: none;
    }

    .dashboard-brand {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 46px;
        padding: 0 5px;
        color: inherit;
        text-decoration: none;
    }

    .dashboard-brand-mark {
        display: block;
        width: 40px;
        height: 40px;
        flex: 0 0 40px;
        border: 1px solid #f3dedf;
        border-radius: 13px;
        background: #fff;
        object-fit: contain;
        padding: 3px;
    }

    .dashboard-brand-copy, .dashboard-user-copy {
        display: grid;
        gap: 4px;
        min-width: 0;
    }

    .dashboard-brand-copy strong {
        font-size: 10px;
        line-height: 1.4;
    }

    .dashboard-brand-copy small {
        color: var(--muted);
        font-size: 10px;
        letter-spacing: .03em;
    }

    .dashboard-menu-label {
        margin: 31px 10px 10px;
        color: #a0a1aa;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .12em;
        text-transform: uppercase;
    }

    .dashboard-menu {
        display: grid;
        gap: 5px;
    }

    .dashboard-menu a {
        display: flex;
        align-items: center;
        gap: 11px;
        min-height: 40px;
        padding: 0 11px;
        border-radius: 10px;
        color: #686a76;
        font-size: 11px;
        font-weight: 600;
        text-decoration: none;
        transition: background-color .16s ease, color .16s ease, transform .16s ease;
    }

    .dashboard-menu a:hover {
        transform: translateX(2px);
        background: #fbf5f5;
        color: var(--brand);
    }

    .dashboard-menu a.is-active {
        background: var(--brand-soft);
        color: var(--brand);
    }

    .dashboard-menu i {
        width: 17px;
        flex: 0 0 17px;
        font-size: 16px;
        text-align: center;
    }

    .menu-count {
        min-width: 20px;
        margin-left: auto;
        padding: 3px 6px;
        border-radius: 999px;
        background: var(--brand);
        color: #fff;
        font-size: 10px;
        text-align: center;
    }

    .dashboard-workspace {
        min-width: 0;
    }

    .dashboard-topbar {
        position: sticky;
        z-index: 20;
        top: 0;
        display: flex;
        align-items: center;
        justify-content: space-between;
        min-height: 67px;
        padding: 0 clamp(20px, 4vw, 46px);
        border-bottom: 1px solid var(--line);
        background: rgba(255,255,255,.9);
        backdrop-filter: blur(14px);
    }

    .dashboard-topbar-heading {
        display: flex;
        align-items: center;
        gap: 13px;
        min-width: 0;
    }

    .dashboard-sidebar-toggle {
        width: 36px;
        min-width: 36px;
        padding: 0;
        font-size: 15px;
    }

    .dashboard-topbar-title {
        display: grid;
        gap: 4px;
    }

    .dashboard-topbar-title strong {
        font-size: 14px;
    }

    .dashboard-topbar-title small {
        color: var(--muted);
        font-size: 12px;
    }

    .dashboard-topbar-user {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .dashboard-avatar {
        display: grid;
        width: 34px;
        height: 34px;
        flex: 0 0 34px;
        place-items: center;
        border: 1px solid #f2dfe0;
        border-radius: 50%;
        background: #fff1f1;
        color: var(--brand);
        font-size: 12px;
        font-weight: 750;
    }

    .dashboard-user-copy strong {
        max-width: 160px;
        overflow: hidden;
        font-size: 12px;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .dashboard-user-copy small {
        color: var(--muted);
        font-size: 10px;
    }

    .dashboard-logout {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        min-height: 32px;
        margin-left: 7px;
        padding: 0 10px;
        border: 1px solid var(--line);
        border-radius: 9px;
        background: #fff;
        color: #696b76;
        font-size: 11px;
        font-weight: 650;
        transition: border-color .15s, color .15s;
    }

    .dashboard-logout:hover {
        border-color: #efc6c9;
        color: var(--brand);
    }

    .dashboard-main {
        width: min(1320px, 100%);
        margin: 0 auto;
        padding: 30px clamp(20px, 4vw, 46px) 36px;
    }

    .dashboard-view[hidden], [hidden] {
        display: none !important;
    }

    .dashboard-view {
        animation: view-in .2s ease both;
    }

    @keyframes view-in {
        from { opacity: 0; transform: translateY(4px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-heading {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 18px;
        margin-bottom: 21px;
    }

    .page-eyebrow {
        margin: 0 0 7px;
        color: var(--brand);
        font-size: 11px;
        font-weight: 750;
        letter-spacing: .11em;
        text-transform: uppercase;
    }

    .page-heading h1 {
        margin: 0;
        font-size: clamp(21px, 2.4vw, 27px);
        letter-spacing: -.045em;
        line-height: 1.2;
    }

    .page-heading p:not(.page-eyebrow) {
        margin: 7px 0 0;
        color: var(--muted);
        font-size: 11px;
        line-height: 1.65;
    }

    .page-content-stack {
        display: grid;
        gap: 16px;
    }

    .surface-card {
        min-width: 0;
        border: 1px solid #ededf1;
        border-radius: 15px;
        background: #fff;
        box-shadow: 0 4px 15px rgba(34, 36, 48, .025);
    }

    .surface-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        padding: 16px 18px;
        font-size: 14px;
        border-bottom: 1px solid #f0f0f3;
    }

    .surface-header h2, .surface-header h3 {
        margin: 0;
        font-size: 16px;
        letter-spacing: -.01em;
    }

    .surface-header p {
        margin: 5px 0 0;
        color: var(--muted);
        font-size: 12px;
        line-height: 1.6;
    }

    .surface-body {
        padding: 17px 18px;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 12px;
    }

    .stats-grid.stats-four {
        grid-template-columns: repeat(4, minmax(0, 1fr));
    }

    .stat-card {
        min-width: 0;
        padding: 14px 15px;
        border: 1px solid #ededf1;
        border-radius: 13px;
        background: #fff;
        transition: transform .16s ease, box-shadow .16s ease;
    }

    .stat-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(34,36,48,.065);
    }

    .stat-card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 8px;
    }

    .stat-card-label {
        color: #767985;
        font-size: 9px;
        font-weight: 600;
        line-height: 1.45;
    }

    .stat-card-icon {
        display: grid;
        width: 27px;
        height: 27px;
        flex: 0 0 27px;
        place-items: center;
        border-radius: 9px;
        background: var(--tint, #fff1f1);
        color: var(--tone, var(--brand));
        font-size: 13px;
    }

    .stat-card-value {
        display: block;
        margin-top: 8px;
        font-size: 24px;
        font-weight: 750;
        letter-spacing: -.05em;
        line-height: 1;
    }

    .stat-card-footnote {
        display: block;
        margin-top: 6px;
        color: #999ba5;
        font-size: 8px;
        line-height: 1.4;
    }
</style>
<style>
    :root {
        --rtcl-primary: #3157d5;
        --rtcl-primary-dark: #2445b5;
        --rtcl-primary-soft: #eef2ff;
        --rtcl-ink: #172033;
        --rtcl-muted: #687386;
        --rtcl-border: #e5e9f0;
        --rtcl-page: #f5f7fb;
        --rtcl-surface: #ffffff;
        --rtcl-radius: 14px;
        --rtcl-shadow: 0 4px 18px rgba(20, 35, 70, .045);
    }

    /* General */
    body {
        min-height: 100vh;
        background: var(--rtcl-page);
        color: var(--rtcl-ink);
        font-family: Inter, system-ui, sans-serif;
        font-size: .925rem;
    }

    h1, h2, h3, h4, h5, h6 {
        color: var(--rtcl-ink);
    }

    a {
        transition: .2s ease;
    }

    .text-muted, .text-secondary {
        color: var(--rtcl-muted) !important;
    }

    /* Layout */
    body > .d-flex > .flex-fill {
        min-width: 0;
    }

    body > .d-flex > .flex-fill > .container,
    body > .d-flex > .flex-fill > .container-fluid {
        width: 100%;
        max-width: none;
        padding-inline: clamp(1rem, 2.5vw, 2.25rem);
    }

    /* Sidebar */
    #portal-sidebar {
        z-index: 1020;
        background: var(--rtcl-surface) !important;
        border-color: var(--rtcl-border) !important;
        box-shadow: 4px 0 20px rgba(20, 35, 70, .025);
    }

    #portal-sidebar .nav-link {
        min-height: 42px;
        padding: .65rem .8rem;
        border-radius: 9px;
        color: #596579;
        font-size: .875rem;
        font-weight: 500;
    }

    #portal-sidebar .nav-link:hover {
        color: var(--rtcl-primary);
        background: #f4f6fc;
    }

    #portal-sidebar .nav-link.active {
        color: var(--rtcl-primary);
        background: var(--rtcl-primary-soft);
        font-weight: 650;
    }

    #portal-sidebar .nav-header {
        color: #929bad;
        font-size: .68rem;
        letter-spacing: .09em;
        margin-top: 1.35rem;
    }

    #portal-sidebar button.nav-link {
        border: 0;
        text-align: left;
    }

    /* Sidebar Account */
    .sidebar-account-section {
        width: 100%;
        margin-top: auto;
    }

    .sidebar-account:hover {
        background: #f1f5f9;
    }

    .sidebar-avatar {
        width: 42px;
        height: 42px;
        min-width: 42px;
        border-radius: 50%;
        object-fit: cover;
    }

    .sidebar-avatar-placeholder {
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--rtcl-primary-soft);
        color: var(--rtcl-primary);
        font-weight: 700;
    }

    /* Cards */
    .card {
        background: var(--rtcl-surface);
        border: 1px solid var(--rtcl-border);
        border-radius: var(--rtcl-radius);
        box-shadow: var(--rtcl-shadow);
        overflow: hidden;
    }

    .card-header {
        background: var(--rtcl-surface);
        border-bottom: 1px solid var(--rtcl-border);
    }

    /* Buttons */
    .btn {
        border-radius: 9px;
        font-weight: 600;
        padding: .55rem .9rem;
    }

    .btn-primary {
        background: var(--rtcl-primary);
        border-color: var(--rtcl-primary);
    }

    .btn-primary:hover {
        background: var(--rtcl-primary-dark);
        border-color: var(--rtcl-primary-dark);
    }

    .btn-outline-primary {
        color: var(--rtcl-primary);
        border-color: #cbd5fa;
    }

    .btn-outline-danger {
        color: #b54752;
        border-color: #f0d5d8;
    }

    /* Forms */
    .form-control,
    .form-select,
    .input-group-text {
        min-height: 42px;
        border: 1px solid #dfe4ed;
        border-radius: 9px;
        color: var(--rtcl-ink);
        font-size: .9rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #9aacf2;
        box-shadow: 0 0 0 .2rem rgba(49, 87, 213, .11);
    }

    .form-label {
        color: #354056;
        font-size: .875rem;
        font-weight: 600;
    }

    /* Tables */
    .table {
        color: var(--rtcl-ink);
        margin-bottom: 0;
    }

    .table thead th {
        background: #f8f9fc;
        color: #69758a;
        font-size: .72rem;
        font-weight: 700;
        text-transform: uppercase;
        padding: .85rem 1rem;
        white-space: nowrap;
    }

    .table tbody td {
        padding: .9rem 1rem;
        border-color: #edf0f5;
        vertical-align: middle;
    }

    /* Other Components */
    .border,
    .border-top,
    .border-bottom,
    .border-start,
    .border-end {
        border-color: var(--rtcl-border) !important;
    }

    .alert,
    .dropdown-menu {
        border-radius: 10px;
    }

    .dropdown-menu {
        border: 1px solid var(--rtcl-border);
        box-shadow: var(--rtcl-shadow);
    }

    .pagination {
        gap: .25rem;
    }

    .page-link {
        color: var(--rtcl-primary);
        border-color: var(--rtcl-border);
        border-radius: 8px !important;
    }

    .page-item.active .page-link {
        background: var(--rtcl-primary);
        border-color: var(--rtcl-primary);
    }

    /* File Input Fix */
    input[type="file"].form-control {
        height: 42px;
        min-height: 42px;
        padding: 0;
        overflow: hidden;
    }

    input[type="file"].form-control::file-selector-button {
        height: 42px;
        margin: 0 12px 0 0;
        padding: 0 1rem;
        border: none;
        border-right: 1px solid #dfe4ed;
        background-color: #f8f9fa;
        color: var(--rtcl-ink);
    }

    footer {
        background: var(--rtcl-surface) !important;
        border-color: var(--rtcl-border) !important;
    }

    /* Desktop */
    @media (min-width: 768px) {
        #portal-sidebar {
            width: 260px;
            min-width: 260px;
            height: 100vh;
            position: sticky;
            top: 0;
            flex-shrink: 0;
            overflow-y: auto;
        }

        body.sidebar-collapsed #portal-sidebar {
            width: 72px;
            min-width: 72px;
        }

        body.sidebar-collapsed #portal-sidebar .sidebar-text,
        body.sidebar-collapsed #portal-sidebar .nav-header,
        body.sidebar-collapsed .sidebar-account-details {
            display: none !important;
        }

        body.sidebar-collapsed #portal-sidebar .nav-link {
            justify-content: center;
        }

    }

    /* Mobile */
    @media (max-width: 767.98px) {
        #portal-sidebar {
            width: 100%;
            border-right: 0 !important;
            border-bottom: 1px solid var(--rtcl-border);
        }

        body > .d-flex > .flex-fill > .container,
        body > .d-flex > .flex-fill > .container-fluid {
            padding-inline: 1rem;
        }

        .table-responsive {
            border: 1px solid var(--rtcl-border);
            border-radius: 10px;
        }

        .pagination {
            flex-wrap: wrap;
            justify-content: center;
        }
    }
</style>
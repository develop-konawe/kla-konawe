<style>
    /* ── Portal KLA Konawe: Admin Sidebar Navy Theme ─────────────────────────── */
    .fi-body {
        background-color: #f8fafc;
    }

    .dark .fi-body {
        background-color: #0b1120;
    }

    /* Sidebar container */
    .fi-sidebar {
        background: linear-gradient(180deg, #0c4a6e 0%, #0a3858 55%, #082f49 100%) !important;
        border-inline-end: 1px solid rgba(125, 211, 252, 0.14);
        box-shadow: 4px 0 24px rgba(8, 47, 73, 0.12);
    }

    .dark .fi-sidebar {
        background: linear-gradient(180deg, #082f49 0%, #072236 60%, #061826 100%) !important;
        border-inline-end-color: rgba(125, 211, 252, 0.1);
        box-shadow: 4px 0 24px rgba(0, 0, 0, 0.35);
    }

    /* Mobile drawer sidebar header */
    .fi-body-has-topbar .fi-sidebar-header {
        background: #0c4a6e !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
        box-shadow: none !important;
    }

    .dark .fi-body-has-topbar .fi-sidebar-header {
        background: #082f49 !important;
    }

    /* Sidebar scroll area */
    .fi-sidebar-nav {
        padding-top: 1.5rem;
        padding-bottom: 1.5rem;
        gap: 1.25rem;
        scrollbar-width: thin;
        scrollbar-color: rgba(125, 211, 252, 0.3) transparent;
    }

    .fi-sidebar-nav::-webkit-scrollbar {
        width: 5px;
    }

    .fi-sidebar-nav::-webkit-scrollbar-track {
        background: transparent;
    }

    .fi-sidebar-nav::-webkit-scrollbar-thumb {
        background-color: rgba(125, 211, 252, 0.28);
        border-radius: 9999px;
    }

    .fi-sidebar-nav-groups {
        gap: 1.25rem;
    }

    /* Navigation group headers */
    .fi-sidebar-group-btn {
        padding: 0.35rem 0.625rem;
        border-radius: 0.5rem;
        transition: background-color 0.15s ease;
    }

    .fi-sidebar-group.fi-collapsible > .fi-sidebar-group-btn:hover {
        background-color: rgba(255, 255, 255, 0.06);
    }

    .fi-sidebar-group-label {
        color: #7dd3fc !important;
        font-size: 0.7rem !important;
        font-weight: 700 !important;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .fi-sidebar-group-collapse-btn,
    .fi-sidebar-group-collapse-btn .fi-icon {
        color: rgba(186, 230, 253, 0.72) !important;
    }

    .fi-sidebar-group-collapse-btn:hover,
    .fi-sidebar-group-collapse-btn:hover .fi-icon {
        color: #ffffff !important;
    }

    /* Navigation items (default state) */
    .fi-sidebar-item-btn {
        border-radius: 0.625rem !important;
        padding: 0.55rem 0.75rem !important;
        transition: background-color 0.15s ease, color 0.15s ease, box-shadow 0.15s ease !important;
    }

    .fi-sidebar-item-label {
        color: rgba(240, 249, 255, 0.88) !important;
        font-weight: 500 !important;
    }

    .fi-sidebar-item-btn > .fi-icon {
        color: rgba(125, 211, 252, 0.78) !important;
        transition: color 0.15s ease !important;
    }

    /* Navigation items (hover & focus state) */
    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover,
    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:focus-visible {
        background-color: rgba(255, 255, 255, 0.1) !important;
    }

    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover > .fi-sidebar-item-label,
    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:focus-visible > .fi-sidebar-item-label {
        color: #ffffff !important;
    }

    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:hover > .fi-icon,
    .fi-sidebar-item.fi-sidebar-item-has-url > .fi-sidebar-item-btn:focus-visible > .fi-icon {
        color: #38bdf8 !important;
    }

    /* Navigation items (active state) */
    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn {
        background: linear-gradient(90deg, rgba(14, 165, 233, 0.34) 0%, rgba(56, 189, 248, 0.16) 100%) !important;
        box-shadow: inset 3px 0 0 #38bdf8, 0 2px 10px rgba(2, 132, 199, 0.22);
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-label {
        color: #ffffff !important;
        font-weight: 700 !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-icon {
        color: #38bdf8 !important;
    }

    /* Grouped item connector lines & dots */
    .fi-sidebar-item-grouped-border-part-not-first,
    .fi-sidebar-item-grouped-border-part-not-last {
        background-color: rgba(186, 230, 253, 0.25) !important;
    }

    .fi-sidebar-item-grouped-border-part {
        background-color: rgba(186, 230, 253, 0.5) !important;
    }

    .fi-sidebar-item.fi-active > .fi-sidebar-item-btn > .fi-sidebar-item-grouped-border > .fi-sidebar-item-grouped-border-part {
        background-color: #38bdf8 !important;
    }

    /* Topbar subtle polish to harmonize with navy sidebar */
    .fi-topbar {
        border-bottom: 1px solid rgba(14, 165, 233, 0.14);
        box-shadow: 0 1px 8px rgba(12, 74, 110, 0.05) !important;
    }

    .dark .fi-topbar {
        background-color: #0f172a !important;
        border-bottom-color: rgba(125, 211, 252, 0.12);
    }

    /* Mobile close sidebar button on dark navy header */
    .fi-sidebar-close-sidebar-btn,
    .fi-sidebar-close-sidebar-btn .fi-icon {
        color: #e0f2fe !important;
    }
</style>

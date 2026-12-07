<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>{{TITLE}}</title>

  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/css/all.css" rel="stylesheet" />
  <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.3.1/js/all.js" integrity="sha512-YbiNgTNv2GVfwJwqGr9Xv9xWzPIEwaDOv3f2S6HFbRVeo/xuM87nKqkmBPctPP3sbvxv3EpNIRss+3gjEJbVrA==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
  
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: {
            sans: ['Inter', 'ui-sans-serif', 'system-ui', 'sans-serif'],
          },
          colors: {
            canvas: 'var(--erp-canvas)',
            surface: 'var(--erp-surface)',
            line: 'var(--erp-border)',
            ink: 'var(--erp-text)',
            muted: 'var(--erp-muted)',
            active: 'var(--erp-active)',
            positive: 'var(--erp-positive)',
            'positive-bg': 'var(--erp-positive-bg)',
            negative: 'var(--erp-negative)',
            'negative-bg': 'var(--erp-negative-bg)',
            primary: 'var(--erp-primary)',
            'on-primary': 'var(--erp-on-primary)',
            pink: '#E14B8E',
            brand: '#4338CA',
            orange: '#F97316',
            purple: '#7C3AED',
          },
          borderRadius: {
            card: '12px',
          },
        },
      },
    };
  </script>

  <style>
    :root {
      --erp-canvas: #F7F8FA;
      --erp-surface: #FFFFFF;
      --erp-border: #EAECEF;
      --erp-text: #111315;
      --erp-muted: #6B7280;
      --erp-active: #F0F1F4;
      --erp-positive: #10B981;
      --erp-positive-bg: #ECFDF5;
      --erp-negative: #EF4444;
      --erp-negative-bg: #FEF2F2;
      --erp-primary: #111315;
      --erp-on-primary: #FFFFFF;
    }

    [data-theme="dark"] {
      --erp-canvas: #0F1115;
      --erp-surface: #171A1F;
      --erp-border: #282C34;
      --erp-text: #F7F8FA;
      --erp-muted: #9CA3AF;
      --erp-active: #242830;
      --erp-primary: #F7F8FA;
      --erp-on-primary: #111315;
    }
  </style>

  <style type="text/tailwindcss">
    @layer components {
      body { @apply bg-canvas font-sans text-sm text-ink antialiased; }

      .erp-shell { @apply flex min-h-screen w-full; }
      .erp-sidebar { @apply sticky top-0 z-20 flex h-screen w-60 shrink-0 flex-col border-r border-line bg-surface px-4 py-5 transition-all duration-200; }
      .erp-sidebar-scroll { @apply min-h-0 flex-1 overflow-y-auto; }
      .erp-main-shell { @apply flex min-w-0 flex-1 flex-col; }
      .erp-content { @apply mx-auto w-full max-w-[1440px] px-8 pb-12 pt-[30px]; }

      .erp-brand { @apply flex items-center gap-2.5 px-1.5 pb-[22px]; }
      .erp-brand-logo { @apply inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-[10px] bg-[#111315]; }
      .erp-brand-text { @apply flex min-w-0 flex-1 flex-col leading-tight; }
      .erp-brand-title { @apply whitespace-nowrap text-sm font-bold tracking-[-0.01em]; }
      .erp-brand-version { @apply text-[11px] text-muted; }

      .erp-icon-button { @apply inline-flex h-[30px] w-[30px] shrink-0 items-center justify-center rounded-lg text-muted transition-colors hover:bg-active hover:text-ink; }
      .erp-icon { @apply shrink-0; }

      .erp-nav-group + .erp-nav-group { @apply mt-[22px]; }
      .erp-nav-group-label { @apply mb-2 ml-2.5 text-[10px] font-bold uppercase tracking-[0.09em] text-muted; }
      .erp-nav-list { @apply flex list-none flex-col gap-0.5 p-0; }
      .erp-nav-link { @apply flex min-h-[38px] w-full items-center gap-[11px] rounded-lg px-2.5 text-[13px] font-medium text-muted no-underline transition-colors hover:bg-active hover:text-ink; }
      .erp-nav-link.is-active { @apply bg-active font-bold text-ink; }
      .erp-nav-label { @apply min-w-0 flex-1 whitespace-nowrap; }
      .erp-chevron { @apply text-muted transition-transform; }
      .erp-nav-link[aria-expanded="true"] .erp-chevron { @apply rotate-180; }
      .erp-subnav { @apply mb-1.5 ml-[23px] mt-1 flex flex-col gap-px border-l border-line py-0.5 pl-3; }
      .erp-subnav-link { @apply block min-h-[31px] w-full rounded-[7px] px-2 py-1.5 text-left text-[12.5px] text-muted no-underline transition-colors hover:bg-active hover:text-ink; }
      .erp-subnav-link.is-active { @apply bg-active text-ink; }

      .erp-user-wrap { @apply block w-full; }
      .erp-user { @apply flex w-full cursor-pointer items-center gap-2.5 border-t border-line bg-transparent px-1.5 pt-3.5 text-left; }
      .erp-avatar { @apply inline-flex h-[34px] w-[34px] shrink-0 items-center justify-center rounded-full bg-blue-600 to-brand text-[11px] font-bold text-white; }
      .erp-user-meta { @apply flex min-w-0 flex-1 flex-col leading-[1.3]; }
      .erp-user-name { @apply whitespace-nowrap text-[12.5px] font-bold; }
      .erp-user-email { @apply truncate text-[11px] text-muted; }

      .erp-header { @apply sticky top-0 z-[15] flex h-16 shrink-0 items-center justify-between gap-5 border-b border-line bg-surface px-8; }
      .erp-header-left, .erp-header-right { @apply flex min-w-0 items-center gap-3.5; }
      .erp-header-right { @apply gap-2.5; }
      .erp-breadcrumb { @apply flex min-w-0 items-center gap-2 whitespace-nowrap text-[13px] text-muted; }
      .erp-breadcrumb-item { @apply text-muted no-underline; }
      .erp-breadcrumb-item.is-current { @apply font-bold text-ink; }
      .erp-breadcrumb-separator { @apply inline-flex text-[#B7BBC2]; }

      .erp-search { @apply flex h-9 w-56 items-center gap-2 rounded-lg border border-line bg-canvas px-2 pl-[11px] text-muted; }
      .erp-search input { @apply min-w-0 flex-1 bg-transparent text-[12.5px] text-ink outline-none placeholder:text-muted; }
      .erp-kbd { @apply shrink-0 rounded-[5px] border border-line bg-surface px-1.5 py-0.5 text-[10.5px] font-semibold leading-normal text-muted; }
      .erp-task-pill { @apply inline-flex h-[34px] items-center gap-[7px] whitespace-nowrap rounded-full border border-line bg-surface px-3 text-xs font-semibold; }
      .erp-task-dot { @apply h-[7px] w-[7px] rounded-full bg-orange; }
      .erp-theme-toggle { @apply inline-flex gap-0.5 rounded-full bg-active p-[3px]; }
      .erp-theme-toggle .erp-icon-button { @apply h-7 w-7 rounded-full; }
      .erp-theme-toggle .erp-icon-button.is-active { @apply bg-surface text-ink shadow-sm; }
      .erp-notification { @apply relative; }
      .erp-notification-dot { @apply absolute right-[5px] top-[5px] h-[7px] w-[7px] rounded-full border-2 border-surface bg-orange; }

      .erp-button { @apply inline-flex min-h-9 items-center justify-center gap-2 whitespace-nowrap rounded-lg border border-line bg-surface px-3.5 text-[12.5px] font-semibold transition-colors hover:bg-active; }
      .erp-button--primary { @apply border-primary bg-primary text-on-primary hover:border-primary hover:opacity-90; }
      .erp-button--compact { @apply min-h-8 px-[11px] text-xs; }

      .erp-dropdown-wrap { @apply relative inline-flex; }
      .erp-dropdown-menu { @apply absolute right-0 top-[calc(100%+7px)] z-40 hidden min-w-[164px] rounded-[10px] border border-line bg-surface p-1.5 shadow-xl; }
      .erp-dropdown-wrap.is-open > .erp-dropdown-menu { @apply block; }
      .erp-dropdown-menu--up { @apply bottom-[calc(100%+7px)] left-0 right-auto top-auto; }
      .erp-dropdown-item { @apply flex min-h-8 w-full items-center gap-2 rounded-[7px] px-2.5 py-1.5 text-left text-xs text-ink no-underline transition-colors hover:bg-active; }

      .erp-page-heading { @apply mb-6 flex items-center justify-between gap-5; }
      .erp-page-title { @apply m-0 text-[28px] font-bold leading-tight tracking-[-0.03em]; }
      .erp-page-actions { @apply flex items-center gap-2.5; }

      .erp-card { @apply rounded-xl border border-line bg-surface shadow-sm; }
      .erp-kpi-grid { @apply grid grid-cols-1 gap-5 xl:grid-cols-3; }
      .erp-kpi-card { @apply min-h-[152px] px-5 pb-4 pt-[18px]; }
      .erp-kpi-top { @apply flex items-start justify-between gap-3; }
      .erp-kpi-title { @apply m-0 text-[13px] font-semibold leading-normal; }
      .erp-kpi-subtitle { @apply mb-0 mt-[3px] text-[11.5px] text-muted; }
      .erp-kpi-bottom { @apply mt-[22px] flex items-end justify-between gap-3.5; }
      .erp-kpi-metrics { @apply flex flex-wrap items-center gap-2.5; }
      .erp-kpi-value { @apply whitespace-nowrap text-[23px] font-bold tracking-[-0.035em]; }
      .erp-kpi-badge { @apply inline-flex items-center rounded-full px-2 py-[3px] text-[11px] font-bold leading-normal; }
      .erp-kpi-badge--positive { @apply bg-positive-bg text-positive; }
      .erp-kpi-badge--negative { @apply bg-negative-bg text-negative; }
      .erp-sparkline { @apply h-12 w-[116px] shrink-0 overflow-visible; }

      .erp-card-header { @apply flex flex-wrap items-center justify-between gap-4; }
      .erp-card-header--stacked { @apply items-start; }
      .erp-card-heading-group { @apply flex flex-wrap items-center gap-[18px]; }
      .erp-card-title { @apply m-0 text-[15px] font-semibold tracking-[-0.01em]; }
      .erp-card-subtitle { @apply mb-0 mt-1 text-[11.5px] text-muted; }
      .erp-legend { @apply flex flex-wrap items-center gap-[18px]; }
      .erp-legend-item { @apply inline-flex items-center gap-[7px] whitespace-nowrap text-[11.5px] text-muted; }
      .erp-legend-dot { @apply h-2 w-2 rounded-full; }
      .erp-card-controls { @apply flex flex-wrap items-center gap-2; }
      .erp-segmented { @apply inline-flex gap-0.5 rounded-full bg-active p-[3px]; }
      .erp-segmented button { @apply min-h-7 rounded-full px-[11px] text-[11.5px] font-medium text-muted transition-colors; }
      .erp-segmented button.is-active { @apply bg-surface font-bold text-ink shadow-sm; }

      .erp-chart-card { @apply mt-5 px-[22px] pb-4 pt-5; }
      .erp-invoice-grid { @apply mt-5 grid grid-cols-1 gap-5 xl:grid-cols-2; }
      .erp-invoice-card { @apply min-w-0 px-[22px] pb-3.5 pt-5; }
      .erp-chart-frame { @apply relative mt-4; }
      .erp-chart-svg { @apply block h-auto w-full overflow-visible; }
      .erp-grid-line { @apply stroke-line; }
      .erp-axis-label { @apply fill-muted font-sans text-[10.5px]; }
      .erp-chart-tooltip { @apply pointer-events-none absolute z-[2] min-w-[108px] -translate-x-1/2 -translate-y-full rounded-[9px] border border-line bg-surface p-2.5 shadow-xl; }
      .erp-chart-tooltip strong { @apply block text-sm font-bold leading-tight; }
      .erp-chart-tooltip span { @apply mt-[3px] block whitespace-nowrap text-[10.5px] text-muted; }

      .erp-table-card { @apply mt-5 px-5 pb-3 pt-5; }
      .erp-table-wrap { @apply w-full overflow-x-auto; }
      .erp-table { @apply w-full border-collapse text-left text-[13px]; }
      .erp-table thead { @apply border-b border-line; }
      .erp-table th { @apply whitespace-nowrap px-4 py-3 text-[11px] font-semibold uppercase tracking-[0.06em] text-muted; }
      .erp-table td { @apply whitespace-nowrap border-b border-line px-4 py-3 text-[13px] text-ink; }
      .erp-table tbody tr { @apply transition-colors hover:bg-canvas; }
      .erp-table tbody tr:last-child td { @apply border-b-0; }
      .erp-action-cell { @apply flex items-center justify-end gap-1; }
      .erp-action-button { @apply inline-flex h-8 w-8 items-center justify-center rounded-lg text-muted transition-colors hover:bg-active hover:text-ink; }
      .erp-action-button--view { @apply text-brand hover:text-brand; }
      .erp-action-button--edit { @apply text-positive hover:text-positive; }
      .erp-action-button--danger { @apply text-negative hover:bg-negative-bg hover:text-negative; }

      .erp-table-footer { @apply flex flex-wrap items-center justify-between gap-3 border-t border-line px-1 pt-3.5; }
      .erp-pagination-info { @apply m-0 text-[11.5px] text-muted; }
      .erp-pagination { @apply flex flex-wrap items-center gap-1; }
      .erp-pagination-button { @apply inline-flex h-8 min-w-8 items-center justify-center gap-1.5 rounded-lg px-2 text-[12px] font-semibold text-muted no-underline transition-colors hover:bg-active hover:text-ink; }
      .erp-pagination-button.is-active { @apply bg-primary text-on-primary hover:bg-primary hover:text-on-primary; }
      .erp-pagination-button[aria-disabled="true"] { @apply pointer-events-none opacity-40; }

      body.sidebar-collapsed .erp-sidebar { @apply w-[72px] px-3; }
      body.sidebar-collapsed .erp-nav-link { @apply justify-center px-0; }
      body.sidebar-collapsed .erp-user { @apply justify-center px-0; }
      body.sidebar-collapsed .erp-brand { @apply justify-center px-0; }
    }
  </style>
</head>
<body>
  <!-- Shared SVG sprite. Referenced by every component with <use href="#i-...">. -->
  <svg xmlns="http://www.w3.org/2000/svg" class="hidden" aria-hidden="true">
    <symbol id="i-logo" viewBox="0 0 24 24"><path d="M12 3 4 7.5v9L12 21l8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/><path d="m8.2 9.6 3.8 2.2 3.8-2.2"/></symbol>
    <symbol id="i-home" viewBox="0 0 24 24"><path d="M3 10.5 12 3l9 7.5"/><path d="M5.5 9.5V20h13V9.5"/><path d="M9.5 20v-6h5v6"/></symbol>
    <symbol id="i-accounting" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 7h8"/><path d="M8 11h2m4 0h2M8 15h2m4 0h2"/><path d="M10 19h4"/></symbol>
    <symbol id="i-buying" viewBox="0 0 24 24"><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M3 4h2l2.3 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.6L21 8H6"/></symbol>
    <symbol id="i-selling" viewBox="0 0 24 24"><path d="M20 12 12 20 4 12V4h8l8 8Z"/><circle cx="8.5" cy="8.5" r="1.2"/></symbol>
    <symbol id="i-stock" viewBox="0 0 24 24"><path d="m12 3 8 4.5v9L12 21l-8-4.5v-9L12 3Z"/><path d="m4 7.5 8 4.5 8-4.5M12 12v9"/></symbol>
    <symbol id="i-manufacturing" viewBox="0 0 24 24"><path d="M3 21V10l6 4V10l6 4V7l6 3v11H3Z"/><path d="M7 17h1m4 0h1m4 0h1"/></symbol>
    <symbol id="i-quality" viewBox="0 0 24 24"><path d="M12 3 4.5 6v5.5c0 4.6 3.1 8.4 7.5 9.5 4.4-1.1 7.5-4.9 7.5-9.5V6L12 3Z"/><path d="m9 12 2 2 4-4"/></symbol>
    <symbol id="i-projects" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11"/></symbol>
    <symbol id="i-crm" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3.2"/><path d="M3.5 20a5.5 5.5 0 0 1 11 0"/><path d="M16 5.5a3 3 0 0 1 0 5.6M17.5 14.5a5 5 0 0 1 3 4.5"/></symbol>
    <symbol id="i-support" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="3"/><path d="m5.6 5.6 3.4 3.4m6 6 3.4 3.4m0-12.8-3.4 3.4m-6 6-3.4 3.4"/></symbol>
    <symbol id="i-settings" viewBox="0 0 24 24"><path d="M4 7h9m4 0h3M4 17h3m4 0h9"/><circle cx="15" cy="7" r="2"/><circle cx="9" cy="17" r="2"/></symbol>
    <symbol id="i-chevrons-up-down" viewBox="0 0 24 24"><path d="m7 9 5-5 5 5M7 15l5 5 5-5"/></symbol>
    <symbol id="i-chevron-down" viewBox="0 0 24 24"><path d="m6 9 6 6 6-6"/></symbol>
    <symbol id="i-chevron-right" viewBox="0 0 24 24"><path d="m9 6 6 6-6 6"/></symbol>
    <symbol id="i-panel-left" viewBox="0 0 24 24"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M9 4v16m5-9-2 2 2 2"/></symbol>
    <symbol id="i-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m20 20-3.6-3.6"/></symbol>
    <symbol id="i-bell" viewBox="0 0 24 24"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 7-3 9h18c0-2-3-2-3-9"/><path d="M10 21h4"/></symbol>
    <symbol id="i-sun" viewBox="0 0 24 24"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M2 12h2m16 0h2M4.9 4.9l1.4 1.4m11.4 11.4 1.4 1.4M19.1 4.9l-1.4 1.4M6.3 17.7l-1.4 1.4"/></symbol>
    <symbol id="i-moon" viewBox="0 0 24 24"><path d="M20 14.5A8.5 8.5 0 0 1 9.5 4 8.5 8.5 0 1 0 20 14.5Z"/></symbol>
    <symbol id="i-more" viewBox="0 0 24 24"><circle cx="12" cy="5" r="1.35" fill="currentColor" stroke="none"/><circle cx="12" cy="12" r="1.35" fill="currentColor" stroke="none"/><circle cx="12" cy="19" r="1.35" fill="currentColor" stroke="none"/></symbol>
    <symbol id="i-download" viewBox="0 0 24 24"><path d="M12 3v12m0 0 4-4m-4 4-4-4M4 17v3h16v-3"/></symbol>
    <symbol id="i-upload" viewBox="0 0 24 24"><path d="M12 21V9m0 0 4 4m-4-4-4 4M4 7V4h16v3"/></symbol>
    <symbol id="i-arrow-up-right" viewBox="0 0 24 24"><path d="M7 17 17 7M8 7h9v9"/></symbol>
    <symbol id="i-filter" viewBox="0 0 24 24"><path d="M4 5h16l-6.5 7.5V19l-3 1.5v-8L4 5Z"/></symbol>
    <symbol id="i-check" viewBox="0 0 24 24"><path d="m5 12 4 4L19 6"/></symbol>
    <symbol id="i-eye" viewBox="0 0 24 24"><path d="M2.5 12S6 5.5 12 5.5 21.5 12 21.5 12 18 18.5 12 18.5 2.5 12 2.5 12Z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="i-edit" viewBox="0 0 24 24"><path d="M4 20h4L19 9a2.1 2.1 0 0 0-3-3L5 17v3Z"/><path d="m14.5 6.5 3 3"/></symbol>
    <symbol id="i-trash" viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3m-9 0 1 13h10l1-13"/><path d="M10 11v5m4-5v5"/></symbol>
  </svg>

  <div class="erp-shell">
    {{SIDEBAR}}
    <div class="erp-main-shell">
      {{HEADER}}
      <main class="erp-content">
        {{CONTENT}}
      </main>
    </div>
  </div>

  <script>
    document.addEventListener('click', function (event) {
      const target = event.target;

      // Collapse sidebar
      const collapse = target.closest('[data-collapse]');
      if (collapse) {
        const sidebar = document.getElementById('erp-sidebar');
        const collapsed = sidebar.classList.toggle('w-[72px]');
        sidebar.classList.toggle('w-60', !collapsed);
        sidebar.classList.toggle('px-3', collapsed);
        sidebar.classList.toggle('px-4', !collapsed);
        document.querySelectorAll('[data-collapse-hide]').forEach((el) => el.classList.toggle('hidden', collapsed));
        document.querySelectorAll('.erp-nav-link, .erp-user, .erp-brand').forEach((el) => el.classList.toggle('justify-center', collapsed));
        document.querySelectorAll('.erp-nav-link, .erp-user').forEach((el) => el.classList.toggle('px-0', collapsed));
        collapse.setAttribute('aria-pressed', collapsed ? 'true' : 'false');
        return;
      }

      // Light / dark mode
      const theme = target.closest('[data-theme-set]');
      if (theme) {
        const value = theme.getAttribute('data-theme-set');
        document.documentElement.setAttribute('data-theme', value);
        const group = theme.closest('[data-theme-group]');
        if (group) {
          group.querySelectorAll('[data-theme-set]').forEach((button) => {
            const active = button === theme;
            button.classList.toggle('is-active', active);
            button.setAttribute('aria-pressed', active ? 'true' : 'false');
          });
        }
        return;
      }

      // Segmented controls
      const segment = target.closest('[data-segment]');
      if (segment) {
        const group = segment.closest('[data-segment-group]');
        if (group) {
          group.querySelectorAll('[data-segment]').forEach((button) => button.classList.toggle('is-active', button === segment));
        }
        return;
      }

      // Dropdowns
      const dropdown = target.closest('[data-dropdown]');
      if (dropdown) {
        const wrap = dropdown.closest('[data-dropdown-wrap]');
        if (wrap) {
          const wasOpen = wrap.classList.contains('is-open');
          document.querySelectorAll('[data-dropdown-wrap].is-open').forEach((open) => {
            open.classList.remove('is-open');
            const trigger = open.querySelector('[data-dropdown]');
            if (trigger) trigger.setAttribute('aria-expanded', 'false');
          });
          if (!wasOpen) {
            wrap.classList.add('is-open');
            dropdown.setAttribute('aria-expanded', 'true');
          }
        }
        return;
      }

      // Expandable navigation group
      const expand = target.closest('[data-expand]');
      if (expand) {
        const expanded = expand.getAttribute('aria-expanded') === 'true';
        expand.setAttribute('aria-expanded', expanded ? 'false' : 'true');
        const panel = document.getElementById(expand.getAttribute('aria-controls') || '');
        if (panel) panel.classList.toggle('hidden', expanded);
      }
    });

    document.addEventListener('click', function (event) {
      if (event.target.closest('[data-dropdown-wrap]')) return;
      document.querySelectorAll('[data-dropdown-wrap].is-open').forEach((wrap) => {
        wrap.classList.remove('is-open');
        const trigger = wrap.querySelector('[data-dropdown]');
        if (trigger) trigger.setAttribute('aria-expanded', 'false');
      });
    });
  </script>

  <!-- SweetAlert2: tersedia sebagai Swal di semua halaman yang memakai layout ini. -->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <!-- Searchable select untuk input FK (data banyak). -->
  <link href="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/css/tom-select.css" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/tom-select@2.4.3/dist/js/tom-select.complete.min.js"></script>
  <style>
    .ts-wrapper { font-size: 13px; width: 100%; }
    .ts-wrapper .ts-control {
      min-height: 2.5rem;
      border-radius: 0.625rem;
      border: 1px solid var(--erp-border);
      background: var(--erp-surface);
      color: var(--erp-text);
      padding: 0.45rem 2.25rem 0.45rem 0.75rem;
      box-shadow: none;
      display: flex;
      align-items: center;
      gap: 0.375rem;
      transition: border-color 150ms ease, box-shadow 150ms ease, background-color 150ms ease;
    }
    .ts-wrapper.single .ts-control { background-image: none; }
    .ts-wrapper.single .ts-control::after {
      content: '';
      position: absolute;
      right: 0.85rem;
      top: 50%;
      width: 0.45rem;
      height: 0.45rem;
      margin-top: -0.3rem;
      border-right: 2px solid var(--erp-muted);
      border-bottom: 2px solid var(--erp-muted);
      transform: rotate(45deg);
      pointer-events: none;
      transition: transform 150ms ease, border-color 150ms ease;
    }
    .ts-wrapper.single.dropdown-active .ts-control::after {
      transform: rotate(-135deg);
      margin-top: -0.1rem;
      border-color: var(--erp-text);
    }
    .ts-wrapper.focus .ts-control,
    .ts-wrapper .ts-control:focus,
    .ts-wrapper.dropdown-active .ts-control {
      border-color: var(--erp-primary);
      box-shadow: 0 0 0 3px color-mix(in srgb, var(--erp-primary) 10%, transparent);
    }
    .ts-wrapper:hover:not(.disabled):not(.focus) .ts-control {
      border-color: color-mix(in srgb, var(--erp-primary) 28%, var(--erp-border));
    }
    .ts-wrapper .ts-control .item {
      display: inline-flex;
      align-items: center;
      gap: 0.5rem;
      min-width: 0;
      max-width: 100%;
      color: var(--erp-text);
    }
    .ts-wrapper .ts-control input {
      color: var(--erp-text);
      font-size: 13px;
      min-width: 4rem;
    }
    .ts-wrapper .ts-control input::placeholder { color: var(--erp-muted); }
    .ts-wrapper.is-invalid .ts-control {
      border-color: #ef4444;
      box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.08);
    }
    .ts-dropdown {
      margin-top: 0.35rem;
      border: 1px solid var(--erp-border);
      border-radius: 0.75rem;
      background: var(--erp-surface);
      color: var(--erp-text);
      overflow: hidden;
      box-shadow: 0 12px 28px rgba(17, 19, 21, 0.10), 0 2px 6px rgba(17, 19, 21, 0.04);
      z-index: 60;
    }
    .ts-dropdown .ts-dropdown-content { padding: 0.25rem; max-height: 280px; }
    .ts-dropdown .option {
      padding: 0.6rem 0.7rem;
      border-radius: 0.5rem;
      font-size: 13px;
      line-height: 1.35;
      cursor: pointer;
    }
    .ts-dropdown .option + .option { margin-top: 1px; }
    .ts-dropdown .option:hover,
    .ts-dropdown .active {
      background: var(--erp-active);
      color: var(--erp-text);
    }
    .ts-dropdown .no-results {
      padding: 0.75rem 0.7rem;
      color: var(--erp-muted);
      font-size: 12px;
    }
    .ts-dropdown .dropdown-input-wrap { padding: 0.35rem 0.35rem 0.2rem; }
    .ts-dropdown .dropdown-input {
      width: 100%;
      border: 1px solid var(--erp-border);
      border-radius: 0.5rem;
      padding: 0.55rem 0.7rem;
      font-size: 12px;
      color: var(--erp-text);
      background: var(--erp-canvas);
      outline: none;
    }
    .ts-dropdown .dropdown-input:focus {
      border-color: var(--erp-primary);
      box-shadow: 0 0 0 3px color-mix(in srgb, var(--erp-primary) 10%, transparent);
    }
    .ts-opt {
      display: flex;
      align-items: baseline;
      justify-content: space-between;
      gap: 0.75rem;
      min-width: 0;
    }
    .ts-opt-label {
      min-width: 0;
      overflow: hidden;
      text-overflow: ellipsis;
      white-space: nowrap;
      font-weight: 500;
      color: var(--erp-text);
    }
    .ts-opt-id {
      flex-shrink: 0;
      font-size: 11px;
      font-weight: 500;
      color: var(--erp-muted);
      font-variant-numeric: tabular-nums;
      letter-spacing: 0.01em;
    }
    .ts-dropdown .active .ts-opt-id,
    .ts-dropdown .option:hover .ts-opt-id { color: var(--erp-muted); }
    .ts-wrapper.disabled .ts-control,
    .ts-wrapper.disabled .ts-control * { cursor: default !important; }
  </style>

  <script>
    (function () {
      const pesanToast = {
        ditambahkan: 'Data berhasil ditambahkan',
        diedit: 'Data berhasil diedit',
        dihapus: 'Data berhasil dihapus',
        added: 'Data berhasil ditambahkan',
        edited: 'Data berhasil diedit',
        deleted: 'Data berhasil dihapus',
      };

      function erpToast(status) {
        if (typeof Swal === 'undefined') return;
        const title = pesanToast[status] || 'Data berhasil disimpan';

        Swal.fire({
          toast: true,
          position: 'top-end',
          icon: 'success',
          title: title,
          showConfirmButton: false,
          timer: 3000,
          timerProgressBar: true,
          didOpen: (toast) => {
            toast.addEventListener('mouseenter', Swal.stopTimer);
            toast.addEventListener('mouseleave', Swal.resumeTimer);
          },
        });
      }

      // Controller bisa redirect ke ?success=ditambahkan|diedit|dihapus.
      const url = new URL(window.location.href);
      const success = url.searchParams.get('success');
      if (success && pesanToast[success]) {
        erpToast(success);
        url.searchParams.delete('success');
        history.replaceState({}, '', url.toString());
      }

      function escapeHtml(value) {
        return String(value == null ? '' : value)
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#39;');
      }

      function parseOptionMeta(text, el) {
        var raw = String(text || '').trim();
        var label = (el && el.getAttribute('data-label')) || raw;
        var id = (el && el.getAttribute('data-id')) || '';
        if (!id) {
          var parts = raw.split(' - ');
          if (parts.length > 1) {
            id = parts.pop().trim();
            label = parts.join(' - ').trim();
          }
        }
        return { label: label, id: id };
      }

      function renderOptionRow(data, escape) {
        var meta = parseOptionMeta(data.text, null);
        // TomSelect passes escaped text in data.text sometimes; use raw stored values when present.
        if (data.label || data.metaId) {
          meta = { label: data.label || data.text, id: data.metaId || '' };
        } else {
          meta = parseOptionMeta(data.text, null);
        }
        var label = escape(meta.label);
        var id = meta.id ? '<span class="ts-opt-id">' + escape(meta.id) + '</span>' : '';
        return '<div class="ts-opt"><span class="ts-opt-label">' + label + '</span>' + id + '</div>';
      }

      function initSearchSelect() {
        if (typeof TomSelect === 'undefined') return;
        document.querySelectorAll('select[data-search-select]').forEach(function (el) {
          if (el.tomselect) return;
          var placeholder = el.getAttribute('data-placeholder') || 'Cari...';
          var isRequired = el.hasAttribute('required');
          if (isRequired) {
            el.required = false;
            el.dataset.tsRequired = '1';
          }

          // Enrich option data from data-label/data-id attributes for rendering/search.
          Array.prototype.forEach.call(el.options, function (opt) {
            if (!opt.value) return;
            var meta = parseOptionMeta(opt.textContent, opt);
            opt.dataset.label = meta.label;
            opt.dataset.id = meta.id;
          });

          var ts = new TomSelect(el, {
            create: false,
            allowEmptyOption: true,
            placeholder: placeholder,
            searchField: ['text', 'label', 'metaId'],
            sortField: [{field: 'label', direction: 'asc'}],
            maxOptions: 500,
            plugins: ['dropdown_input'],
            render: {
              option: function (data, escape) {
                var label = data.label || parseOptionMeta(data.text, null).label;
                var id = data.metaId || parseOptionMeta(data.text, null).id;
                var out = '<div class="ts-opt"><span class="ts-opt-label">' + escape(label) + '</span>';
                if (id) out += '<span class="ts-opt-id">' + escape(id) + '</span>';
                out += '</div>';
                return out;
              },
              item: function (data, escape) {
                var label = data.label || parseOptionMeta(data.text, null).label;
                var id = data.metaId || parseOptionMeta(data.text, null).id;
                var out = '<div class="ts-opt"><span class="ts-opt-label">' + escape(label) + '</span>';
                if (id) out += '<span class="ts-opt-id">' + escape(id) + '</span>';
                out += '</div>';
                return out;
              },
              no_results: function (data, escape) {
                return '<div class="no-results">Tidak ada hasil untuk "' + escape(data.input) + '"</div>';
              }
            },
            onInitialize: function () {
              var self = this;
              // Ensure TomSelect internal option data carries our metadata.
              Object.keys(self.options).forEach(function (key) {
                var opt = self.options[key];
                var meta = parseOptionMeta(opt.text, null);
                opt.label = opt.label || meta.label;
                opt.metaId = opt.metaId || meta.id;
              });
            }
          });

          if (isRequired) {
            var sync = function () {
              ts.wrapper.classList.toggle('is-invalid', !el.value);
            };
            ts.on('change', sync);
            var form = el.closest('form');
            if (form && !form.dataset.tsRequiredBound) {
              form.dataset.tsRequiredBound = '1';
              form.addEventListener('submit', function (e) {
                var invalid = null;
                form.querySelectorAll('select[data-search-select][data-ts-required="1"]').forEach(function (s) {
                  if (!invalid && !s.value) invalid = s;
                });
                if (invalid && invalid.tomselect) {
                  e.preventDefault();
                  invalid.tomselect.focus();
                  invalid.tomselect.wrapper.classList.add('is-invalid');
                }
              });
            }
          }
        });
      }

      function initFilePreview() {
        document.querySelectorAll('[data-file-preview]').forEach(function (input) {
          if (input.dataset.previewBound) return;
          input.dataset.previewBound = '1';
          input.addEventListener('change', function () {
            var targetId = input.getAttribute('data-file-preview');
            var target = targetId ? document.getElementById(targetId) : null;
            if (!target) return;
            target.innerHTML = '';
            var file = input.files && input.files[0];
            if (!file) return;
            if (file.type && file.type.indexOf('image/') === 0) {
              var img = document.createElement('img');
              img.src = URL.createObjectURL(file);
              img.className = 'mt-3 max-h-48 w-auto rounded-lg border border-line object-contain bg-white';
              img.alt = 'Preview';
              target.appendChild(img);
            } else {
              var box = document.createElement('div');
              box.className = 'mt-3 rounded-lg border border-line bg-active px-3 py-2 text-[12px] text-muted';
              box.textContent = 'File dipilih: ' + file.name;
              target.appendChild(box);
            }
          });
        });
      }

      function initTableSearch() {
        document.querySelectorAll('.erp-content table').forEach(function (table) {
          if (table.dataset.searchBound || table.hasAttribute('data-no-search')) return;

          var tbody = table.querySelector('tbody');
          if (!tbody) return;

          var headers = Array.prototype.map.call(table.querySelectorAll('thead th'), function (th) {
            return (th.textContent || '').trim().toLowerCase();
          });
          if (headers.length === 2 && headers[0] === 'keterangan' && headers[1] === 'nilai') {
            return;
          }

          table.dataset.searchBound = '1';

          var dataRows = Array.prototype.filter.call(tbody.querySelectorAll('tr'), function (tr) {
            return !tr.querySelector('td[colspan]');
          });

          var wrap = table.closest('.erp-table-wrap') || table.parentElement;
          if (!wrap || !wrap.parentElement) return;

          var bar = document.createElement('div');
          bar.className = 'mb-3 mt-4 flex flex-wrap items-center justify-between gap-3';

          var inputWrap = document.createElement('label');
          inputWrap.className = 'flex h-9 w-full max-w-xs items-center gap-2 rounded-lg border border-line bg-canvas px-3 text-muted focus-within:border-primary';

          inputWrap.innerHTML = '<svg class="erp-icon h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-search"></use></svg>';

          var input = document.createElement('input');
          input.type = 'search';
          input.placeholder = 'Cari di tabel...';
          input.setAttribute('aria-label', 'Cari data tabel');
          input.className = 'min-w-0 flex-1 bg-transparent text-[13px] text-ink outline-none placeholder:text-muted';
          inputWrap.appendChild(input);

          var status = document.createElement('span');
          status.className = 'text-[12px] text-muted tabular-nums';
          status.textContent = dataRows.length + ' data';

          bar.appendChild(inputWrap);
          bar.appendChild(status);
          wrap.parentElement.insertBefore(bar, wrap);

          var emptyRow = document.createElement('tr');
          emptyRow.style.display = 'none';
          emptyRow.setAttribute('data-search-empty', '1');
          var emptyCell = document.createElement('td');
          emptyCell.colSpan = Math.max(headers.length, 1);
          emptyCell.className = 'py-6 text-center text-[13px] text-muted';
          emptyCell.textContent = 'Tidak ada data yang cocok dengan pencarian.';
          emptyRow.appendChild(emptyCell);
          tbody.appendChild(emptyRow);

          function buildMatcher(rawQuery) {
            var q = (rawQuery || '').trim();
            if (!q) return function () { return true; };

            var slashRegex = q.match(/^\/(.+)\/([gimsuy]*)$/);
            if (slashRegex) {
              try {
                var re = new RegExp(slashRegex[1], slashRegex[2] || 'i');
                return function (text) { return re.test(text); };
              } catch (e) {}
            }

            if (/[|^$*+?()[\]{}\\]/.test(q)) {
              try {
                var patternRe = new RegExp(q, 'i');
                return function (text) { return patternRe.test(text); };
              } catch (e) {}
            }

            var tokens = q.toLowerCase().split(/\s+/).filter(Boolean);
            return function (text) {
              var lower = text.toLowerCase();
              return tokens.every(function (token) {
                return lower.indexOf(token) !== -1;
              });
            };
          }

          input.addEventListener('input', function () {
            var matcher = buildMatcher(input.value);
            var visibleCount = 0;

            dataRows.forEach(function (tr) {
              var rowText = Array.prototype.map.call(tr.querySelectorAll('td'), function (td) {
                return (td.textContent || '').replace(/\s+/g, ' ').trim();
              }).join(' ');

              var matched = matcher(rowText);
              tr.style.display = matched ? '' : 'none';
              if (matched) visibleCount++;
            });

            if (dataRows.length > 0) {
              emptyRow.style.display = visibleCount === 0 ? '' : 'none';
            }

            status.textContent = input.value.trim()
              ? 'Menampilkan ' + visibleCount + ' dari ' + dataRows.length + ' data'
              : dataRows.length + ' data';
          });
        });
      }

      if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', function () {
          initSearchSelect();
          initFilePreview();
          initTableSearch();
        });
      } else {
        initSearchSelect();
        initFilePreview();
        initTableSearch();
      }

      document.addEventListener('click', function (event) {
        const hapus = event.target.closest('[data-confirm-delete]');
        if (hapus) {
          if (typeof Swal === 'undefined') return;
          event.preventDefault();

          const baris = hapus.closest('tr');
          const sel = baris && baris.querySelector('td');
          const label = hapus.getAttribute('data-confirm-delete') || (sel ? sel.textContent.trim() : 'data ini');

          Swal.fire({
            title: 'Hapus data?',
            text: 'Data "' + label + '" akan dihapus.',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, hapus',
            cancelButtonText: 'Batal',
            confirmButtonColor: '#dc2626',
            reverseButtons: true,
            focusCancel: true,
          }).then((result) => {
            if (!result.isConfirmed) return;

            // Jika sudah ada endpoint hapus, isi data-delete-url di link.
            const target = hapus.getAttribute('data-delete-url') || hapus.getAttribute('href');
            if (target && target !== '#') {
              window.location.href = target;
              return;
            }

            // Fallback frontend saat controller hapus belum tersedia.
            if (baris) baris.remove();
            erpToast('dihapus');
          });
          return;
        }

        const trigger = event.target.closest('[data-success-toast]');
        if (trigger) erpToast(trigger.getAttribute('data-success-toast'));
      });
    })();
  </script>
</body>
</html>

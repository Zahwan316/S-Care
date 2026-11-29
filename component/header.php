<?php
  $url =  "//{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
  
  
?>

<header class="erp-header">
  <div class="erp-header-left">
    <button class="erp-icon-button" type="button" data-collapse aria-label="Toggle sidebar" aria-pressed="false">
      <svg class="erp-icon h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-panel-left"></use></svg>
    </button>
    <nav class="erp-breadcrumb" aria-label="Breadcrumb">
      <a class="erp-breadcrumb-item" href="#">Dashboard</a>
      <span class="erp-breadcrumb-separator"><svg class="erp-icon h-[13px] w-[13px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-right"></use></svg></span>
      <a class="erp-breadcrumb-item" href="#">Home</a>
      <span class="erp-breadcrumb-separator"><svg class="erp-icon h-[13px] w-[13px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-right"></use></svg></span>
      <span class="erp-breadcrumb-item is-current" aria-current="page"><?= $r_name; ?></span>
    </nav>
  </div>

  <div class="erp-header-right">
    <label class="erp-search">
      <svg class="erp-icon h-4 w-4" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-search"></use></svg>
      <input type="search" placeholder="Search" aria-label="Search">
      <span class="erp-kbd">⌘F</span>
    </label>

    <button class="erp-task-pill" type="button">
      <span class="erp-task-dot"></span>
      12 New Task
    </button>

    <div class="erp-theme-toggle" data-theme-group>
      <button class="erp-icon-button is-active" type="button" data-theme-set="light" aria-label="Light mode" aria-pressed="true">
        <svg class="erp-icon h-[15px] w-[15px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-sun"></use></svg>
      </button>
      <button class="erp-icon-button" type="button" data-theme-set="dark" aria-label="Dark mode" aria-pressed="false">
        <svg class="erp-icon h-[15px] w-[15px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-moon"></use></svg>
      </button>
    </div>

    <div class="erp-dropdown-wrap" data-dropdown-wrap>
      <button class="erp-icon-button erp-notification" type="button" data-dropdown aria-expanded="false" aria-label="Notifications">
        <svg class="erp-icon h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-bell"></use></svg>
        <span class="erp-notification-dot"></span>
      </button>
      <div class="erp-dropdown-menu" role="menu">
        <a class="erp-dropdown-item" href="#" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-accounting"></use></svg><span>New invoice approved</span></a>
        <a class="erp-dropdown-item" href="#" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-download"></use></svg><span>Payment received</span></a>
        <a class="erp-dropdown-item" href="#" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-arrow-up-right"></use></svg><span>View all notifications</span></a>
      </div>
    </div>
  </div>
</header>

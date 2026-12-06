<?php 
    session_start();
     $url =  "//{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
     $req_url = $_SERVER['REQUEST_URI'];

     function SET_ACTIVE_SIDEBAR($REQ_URL, $TARGET_PREFIX){
         if(str_contains($REQ_URL, $TARGET_PREFIX)) {
             return 'is-active';
         } 

         return '';
     }
     $USER = $_SESSION['nama_lengkap'];
     $USER_EMAIL = $_SESSION['email'];
?>


<aside id="erp-sidebar" class="erp-sidebar" aria-label="Primary sidebar">
  <!-- Brand -->
  <div class="erp-brand">
    <span class="erp-brand-logo" aria-hidden="true">
      <svg class="h-[22px] w-[22px]" fill="none" stroke="#fff" stroke-width="1.6" stroke-linejoin="round">
        <use href="#i-logo"></use>
      </svg>
    </span>
    <div class="erp-brand-text" data-collapse-hide>
      <span class="erp-brand-title">S-CARE</span>
     
    </div>
   
  </div>

  <!-- Navigation -->
  <nav class="erp-sidebar-scroll" aria-label="Main navigation">
    <div class="erp-nav-group">
      <p class="erp-nav-group-label" data-collapse-hide>Menu</p>
      <ul class="erp-nav-list">
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'home') ?>" href="home.php">
            <i class="fa fa-home"></i>
            <span class="erp-nav-label" data-collapse-hide>Home</span>
          </a>
        </li>
       
        <li>
            <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'tahun_ajaran') ?>" href="tahun_ajaran.php">
            <i class="fa-solid fa-calendar-days"></i>
            <span class="erp-nav-label" data-collapse-hide>Tahun Ajaran</span>
          </a>
        </li>
        
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'jurusan') ?>" href="jurusan.php">
            <i class="fa-solid fa-layer-group"></i>
            <span class="erp-nav-label" data-collapse-hide>Jurusan</span>
          </a>
        </li>
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'kelas') ?>" href="kelas.php">
            <i class="fa-solid fa-school-flag"></i>
            <span class="erp-nav-label" data-collapse-hide>Kelas</span>
          </a>
        </li>
        <li>
            <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'siswa') ?>" href="#" aria-current="page" data-expand aria-expanded="true" aria-controls="accounting-subnav">
            <i class="fa fa-graduation-cap"></i>
            <span class="erp-nav-label" data-collapse-hide>Siswa</span>
            <span class="erp-chevron" data-collapse-hide>
              <svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
            </span>
          </a>
          <div class="erp-subnav" id="accounting-subnav" data-collapse-hide>
            <a class="erp-subnav-link" href="siswa.php">Data</a>                    
          </div>
        </li>
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'prestasi') ?>" href="#" aria-current="page" data-expand aria-expanded="true" aria-controls="prestasi-subnav">
            <i class="fa fa-trophy"></i>
            <span class="erp-nav-label" data-collapse-hide>Prestasi</span>
            <span class="erp-chevron" data-collapse-hide>
              <svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
            </span>
          </a>
          <div class="erp-subnav" id="prestasi-subnav" data-collapse-hide>
            <a class="erp-subnav-link" href="prestasi.php">Data</a>
            <a class="erp-subnav-link" href="jenis_prestasi.php">Jenis Prestasi</a>         
          </div>
        </li>
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'pelanggaran') ?>" href="#" aria-current="page" data-expand aria-expanded="true" aria-controls="pelanggaran-subnav">
            <i class="fa fa-warning"></i>
            <span class="erp-nav-label" data-collapse-hide>Pelanggaran</span>
            <span class="erp-chevron" data-collapse-hide>
              <svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
            </span>
          </a>
          <div class="erp-subnav" id="pelanggaran-subnav" data-collapse-hide>
            <a class="erp-subnav-link" href="pelanggaran.php">Data Pelanggaran</a>
            <a class="erp-subnav-link" href="jenis_pelanggaran.php">Jenis Pelanggaran</a>
            <a class="erp-subnav-link" href="kategori_pelanggaran.php">Kategori Pelanggaran</a>
          </div>
        </li>
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'tindak_lanjut') ?>" href="#" aria-current="page" data-expand aria-expanded="true" aria-controls="tindak-lanjut-subnav">
            <i class="fa-solid fa-gavel"></i>
            <span class="erp-nav-label" data-collapse-hide>Tindak lanjut</span>
            <span class="erp-chevron" data-collapse-hide>
              <svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
            </span>
          </a>
          <div class="erp-subnav" id="tindak-lanjut-subnav" data-collapse-hide>
            <a class="erp-subnav-link" href="tindak_lanjut.php">Data</a>
            <a class="erp-subnav-link" href="jenis_sanksi.php">Jenis Sanksi</a>
          </div>
        </li>
       
        <li>
            <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'user') ?>" href="user.php">
            <i class="fa fa-user"></i>
            <span class="erp-nav-label" data-collapse-hide>User</span>
          </a>
        </li>
      </ul>
    </div>

    <!-- <div class="erp-nav-group">
      <p class="erp-nav-group-label" data-collapse-hide>Management</p>
      <ul class="erp-nav-list">
        <li>
          <a class="erp-nav-link" href="#">
            <svg class="erp-icon h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-crm"></use></svg>
            <span class="erp-nav-label" data-collapse-hide>CRM</span>
          </a>
        </li>
        <li>
          <a class="erp-nav-link" href="#">
            <svg class="erp-icon h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-support"></use></svg>
            <span class="erp-nav-label" data-collapse-hide>Support</span>
          </a>
        </li>
        <li>
          <a class="erp-nav-link" href="#">
            <svg class="erp-icon h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-settings"></use></svg>
            <span class="erp-nav-label" data-collapse-hide>Settings</span>
          </a>
        </li>
      </ul>
    </div> -->
  </nav>

  <!-- User footer -->
  <div class="erp-dropdown-wrap erp-user-wrap" data-dropdown-wrap>
    <button class="erp-user" type="button" data-dropdown aria-expanded="false">
      <span class="erp-avatar">WN</span>
      <span class="erp-user-meta" data-collapse-hide>
          <span class="erp-user-name"><?= $USER ?></span>
        <span class="erp-user-email"><?= $USER_EMAIL ?></span>
      </span>
      <span class="erp-icon-button" data-collapse-hide>
        <svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
      </span>
    </button>
    <div class="erp-dropdown-menu erp-dropdown-menu--up" role="menu">
      <a class="erp-dropdown-item" href="#" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-crm"></use></svg><span>My profile</span></a>
      <a class="erp-dropdown-item" href="#" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-settings"></use></svg><span>Preferences</span></a>
      <a class="erp-dropdown-item" href="/../controller/logout.php" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-arrow-up-right"></use></svg><span>Sign out</span></a>
    </div>
  </div>
</aside>

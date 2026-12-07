<?php 
    require __DIR__ . "/../controller/enum.php";
    require __DIR__ . "/../controller/session.php";
    
     $url =  "//{$_SERVER['HTTP_HOST']}{$_SERVER['REQUEST_URI']}";
     $req_url = $_SERVER['REQUEST_URI'];

     function SET_ACTIVE_SIDEBAR($REQ_URL, $TARGET_PREFIX){
         if(str_contains($REQ_URL, $TARGET_PREFIX)) {
             return 'is-active';
         } 

         return '';
     }
    
?>


<aside id="erp-sidebar" class="erp-sidebar" aria-label="Primary sidebar">
  <!-- Brand -->
  <div class="erp-brand">
    <span class="erp-brand-logo" aria-hidden="true">
       <svg xmlns="http://www.w3.org/2000/svg" height="24" width="24" viewBox="0 0 640 640"><!--!Font Awesome Free v7.3.1 by @fontawesome - https://fontawesome.com License - https://fontawesome.com/license/free Copyright 2026 Fonticons, Inc.--><path fill="rgb(255, 255, 255)" d="M288 56C288 42.7 298.7 32 312 32L424 32C437.3 32 448 42.7 448 56L448 104C448 117.3 437.3 128 424 128L352 128L352 147.2L480 224L544 224C579.3 224 608 252.7 608 288L608 512C608 547.3 579.3 576 544 576L96 576C60.7 576 32 547.3 32 512L32 288C32 252.7 60.7 224 96 224L160 224L288 147.2L288 56zM272 448L272 528L368 528L368 448C368 421.5 346.5 400 320 400C293.5 400 272 421.5 272 448zM144 480C152.8 480 160 472.8 160 464L160 432C160 423.2 152.8 416 144 416L112 416C103.2 416 96 423.2 96 432L96 464C96 472.8 103.2 480 112 480L144 480zM160 336L160 304C160 295.2 152.8 288 144 288L112 288C103.2 288 96 295.2 96 304L96 336C96 344.8 103.2 352 112 352L144 352C152.8 352 160 344.8 160 336zM528 480C536.8 480 544 472.8 544 464L544 432C544 423.2 536.8 416 528 416L496 416C487.2 416 480 423.2 480 432L480 464C480 472.8 487.2 480 496 480L528 480zM544 336L544 304C544 295.2 536.8 288 528 288L496 288C487.2 288 480 295.2 480 304L480 336C480 344.8 487.2 352 496 352L528 352C536.8 352 544 344.8 544 336zM320 336C346.5 336 368 314.5 368 288C368 261.5 346.5 240 320 240C293.5 240 272 261.5 272 288C272 314.5 293.5 336 320 336z"/></svg>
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

        <?php
            $roleLower    = strtolower((string)$ROLE);
            $jabatanLower = strtolower((string)$JABATAN);
            $isAdmin      = ($roleLower === 'admin');
            $isGuruBK     = ($roleLower === 'guru' && $jabatanLower === 'bk');
            $isWaliKelas  = ($roleLower === 'guru' && $jabatanLower === 'wali_kelas');
            $isSiswaOrOrtu = ($roleLower === 'siswa' || $roleLower === 'orang tua' || $roleLower === 'orang_tua');

            if($isAdmin):
        ?>
        <!-- Tahun Ajaran -->
        <li>
            <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'tahun_ajaran') ?>" href="tahun_ajaran.php">
            <i class="fa-solid fa-calendar-days"></i>
            <span class="erp-nav-label" data-collapse-hide>Tahun Ajaran</span>
          </a>
        </li>
        <!--Jurusan-->
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'jurusan') ?>" href="jurusan.php">
            <i class="fa-solid fa-layer-group"></i>
            <span class="erp-nav-label" data-collapse-hide>Jurusan</span>
          </a>
        </li>
        <!--Kelas-->
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'kelas') ?>" href="kelas.php">
            <i class="fa-solid fa-school-flag"></i>
            <span class="erp-nav-label" data-collapse-hide>Kelas</span>
          </a>
        </li>
        <?php endif ?>

        <?php
            if ($isAdmin || $isGuruBK || $isWaliKelas):
        ?>
        <!--Siswa-->       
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
        <?php endif ?>
        <!--Prestasi-->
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
            <?php if(!$isSiswaOrOrtu): ?>
            <a class="erp-subnav-link" href="jenis_prestasi.php">Jenis Prestasi</a>
            <?php endif ?>
          </div>
        </li>
        <!--Pelanggaran-->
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
            <?php if(!$isSiswaOrOrtu): ?>
            <a class="erp-subnav-link" href="jenis_pelanggaran.php">Jenis Pelanggaran</a>
            <a class="erp-subnav-link" href="kategori_pelanggaran.php">Kategori Pelanggaran</a>
            <?php endif ?>
          </div>
        </li>

        <?php
            if($isGuruBK || $isAdmin):
        ?>
        <!--Tindak Lanjut-->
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
        <?php endif ?>

        <?php
            if($isAdmin):
        ?>
        <li>
            <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'user') ?>" href="user.php">
            <i class="fa fa-user"></i>
            <span class="erp-nav-label" data-collapse-hide>User</span>
         
          </a>
        </li>
        <?php endif ?>
        <?php
            if($isGuruBK || $isWaliKelas || ($roleLower === 'guru') || $isSiswaOrOrtu):
        ?>
        <li>
          <a class="erp-nav-link <?= SET_ACTIVE_SIDEBAR($req_url,'ganti_password') ?>" href="ganti_password.php">
            <i class="fa fa-key"></i>
            <span class="erp-nav-label" data-collapse-hide>Ganti Password</span>
          </a>
        </li>
        <?php endif ?>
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
        <span class='text-[12px] text-slate-500'><?= $JABATAN ?></span>
      </span>
      <span class="erp-icon-button" data-collapse-hide>
        <svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-chevron-down"></use></svg>
      </span>
    </button>
    <div class="erp-dropdown-menu erp-dropdown-menu--up" role="menu">
      <a class="erp-dropdown-item" href="ganti_password.php" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-settings"></use></svg><span>Ganti Password</span></a>
      <a class="erp-dropdown-item" href="/../controller/logout.php" role="menuitem"><svg class="erp-icon h-3.5 w-3.5" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><use href="#i-arrow-up-right"></use></svg><span>Sign out</span></a>
    </div>
  </div>
</aside>

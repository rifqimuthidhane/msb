<ul class="navbar-nav bg-dark sidebar sidebar-dark accordion" id="accordionSidebar">

    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= $base_url ?>admin/index.php">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-laugh-wink"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Dashboard Admin</div>
    </a>

    <hr class="sidebar-divider my-0">

    <li class="nav-item <?= isActive('index.php'); ?>">
        <a class="nav-link" href="<?= $base_url ?>admin/index.php">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Manajemen Konten
    </div>

    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProjects" aria-expanded="true" aria-controls="collapseProjects">
            <i class="fas fa-fw fa-folder-open"></i>
            <span>Proyek</span>
        </a>
        <div id="collapseProjects" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= $base_url ?>admin/pages/projects/list.php">Daftar Proyek</a>
            </div>
        </div>
    </li>

    <li class="nav-item <?= isActive('company'); ?>">
        <a class="nav-link" href="<?= $base_url ?>admin/pages/company/company.php">
            <i class="fas fa-fw fa-building"></i>
            <span>Profil Perusahaan</span>
        </a>
    </li>
    
    <li class="nav-item">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseGalleries" aria-expanded="true" aria-controls="collapseGalleries">
            <i class="fas fa-fw fa-images"></i>
            <span>Galeri Umum</span>
        </a>
        <div id="collapseGalleries" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="<?= $base_url ?>admin/pages/galleries/list.php?category=testimonial">Testimoni & Akad</a>
                <a class="collapse-item" href="<?= $base_url ?>admin/pages/galleries/list.php?category=brosur">Brosur Umum</a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">
        Administrasi
    </div>

    <li class="nav-item <?= isActive('users'); ?>">
        <a class="nav-link" href="<?= $base_url ?>admin/pages/users/list.php">
            <i class="fas fa-fw fa-users-cog"></i>
            <span>Kelola Admin</span>
        </a>
    </li>

    <div class="sidebar-heading">
        Akun
    </div>

    <li class="nav-item <?= isActive('profile.php'); ?>">
        <a class="nav-link" href="<?= $base_url ?>admin/profile.php">
            <i class="fas fa-fw fa-user-cog"></i>
            <span>Profil Saya</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="#" data-toggle="modal" data-target="#logoutModal">
            <i class="fas fa-fw fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

    <hr class="sidebar-divider d-none d-md-block">

    <div class="text-center d-none d-md-inline">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>

</ul>
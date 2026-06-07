<!doctype html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>ROMS-DASH - Admin Dashboard</title>
    <link rel="icon" href="img/favicon.ico" />
    <link rel="stylesheet" href="css/bootstrap.min.css" />
    <link rel="stylesheet" href="css/all.min.css" />
    <link rel="stylesheet" href="css/style.min.css" />
    
    <script>
      if (localStorage.getItem('roms-theme') === 'light') {
          document.documentElement.classList.add('light-theme-preload');
      }
    </script>
  </head>

  <body class="dark-mode">
    <div id="roms-scroll-progress"></div>
    <div id="roms-top-block-container">
      <div class="roms-mini-topbar">
        <div class="mini-left-socials">
          <a href="#"><i class="fa-brands fa-dribbble"></i></a>
          <a href="#"><i class="fa-brands fa-twitter"></i></a>
          <a href="#"><i class="fa-brands fa-github"></i></a>
        </div>
        <div class="mini-right-date">
          <i class="fa-regular fa-calendar-days"></i> 
          <span id="realtime-date">Memuat tanggal...</span>
        </div>
      </div>

      <header id="roms-main-header" class="capsule-curved">
        <div class="header-left-side">
          <a href="index.php" style="text-decoration: none; color: inherit;">
            <div class="dashboard-logo-brand">
                <img src="img/dash.png" style="max-height: 40px" />
                <div class="brand-text-titles">
                    <h1 style="margin-top: 6px; margin-bottom: 0; line-height: 1">ROMS-DASH</h1>
                    <p style="margin: 3px 0 0 0; line-height: 1">Dashboard Admin</p>
                </div>
            </div>
        </a>

          <button id="sidebar-hamburger-trigger" class="header-action-btn">
            <i class="fa-solid fa-bars fs-5"></i>
          </button>

          <div class="header-search-box">
            <input type="text" placeholder="Search..." />
            <i class="fa-solid fa-magnifying-glass"></i>
          </div>
        </div>

        <div class="header-right-side">
          <div class="notification-bell-container">
            <i class="fa-regular fa-bell fs-5"></i>
            <span class="active-green-dot"></span>
          </div>
          <div class="dropdown">
            <div class="user-profile-avatar-circle" role="button" data-bs-toggle="dropdown" aria-expanded="false" style="overflow: hidden; cursor: pointer; padding: 0;">
              <img src="img/user.png" alt="User" style="width: 100%; height: 100%; object-fit: cover;">
            </div>
            
            <ul class="dropdown-menu dropdown-menu-end shadow mt-3 roms-theme-dropdown">
              <li>
                <a class="dropdown-item d-flex align-items-center gap-2 py-2" href="#">
                  <i class="fa-regular fa-user"></i> Profil
                </a>
              </li>
              <li><hr class="dropdown-divider"></li>
              <li>
                <a class="dropdown-item text-danger d-flex align-items-center gap-2 py-2" href="#">
                  <i class="fa-solid fa-right-from-bracket"></i> Logout
                </a>
              </li>
            </ul>
          </div>
        </div>
      </header>
    </div>

    <div id="roms-page-layout">
<!DOCTYPE html>
<html lang="en">
  <head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>{{ $systemSetting->app_name ?? config('app.name', 'E-Postore') }}</title>
    <!-- base:css -->
    <link rel="stylesheet" href="{{ asset('vendors/typicons.font/font/typicons.css') }}">
    <link rel="stylesheet" href="{{ asset('vendors/css/vendor.bundle.base.css') }}">
    <!-- endinject --> 
    <!-- plugin css for this page -->
    <!-- End plugin css for this page -->
    <!-- inject:css -->
    <link rel="stylesheet" href="{{ asset('css/vertical-layout-light/style.css') }}">
    <!-- endinject -->
    <link rel="shortcut icon" href="{{ asset('images/e-smart.png') }}" />
    <script src="{{ asset('vendors/js/vendor.bundle.base.js') }}"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/2.0.0/css/dataTables.dataTables.min.css">
    <script src="https://cdn.datatables.net/2.0.0/js/dataTables.min.js"></script>
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/notify/0.4.2/notify.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>
  </head>
  <body>
    <div class="container-scroller">
      <!-- partial:partials/_navbar.html -->
      <nav class="navbar col-lg-12 col-12 p-0 fixed-top d-flex flex-row">
        <div class="text-center navbar-brand-wrapper d-flex align-items-center justify-content-center">
          <a class="navbar-brand brand-logo" href="{{ route('dashboard') }}">{{ $systemSetting->store_name ?? 'Point of Sales' }}</a>
          <a class="navbar-brand brand-logo-mini" href="index.html"><img src="{{ asset('images/e-smart.png') }}" alt="logo"/></a>
          <button class="navbar-toggler navbar-toggler align-self-center d-none d-lg-flex" type="button" data-toggle="minimize">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
        <div class="navbar-menu-wrapper d-flex align-items-center justify-content-end">
          <ul class="navbar-nav navbar-nav-right">
            @if(($systemSetting->notification_enabled ?? true))
            <li class="nav-item dropdown  d-flex">
              <a class="nav-link count-indicator dropdown-toggle d-flex align-items-center justify-content-center" id="notificationDropdown" href="#" data-toggle="dropdown">
                <i class="typcn typcn-bell mr-0"></i>
                @if(($headerNotificationCount ?? 0) > 0)
                  <span class="count bg-danger">{{ $headerNotificationCount }}</span>
                @endif
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown preview-list" aria-labelledby="notificationDropdown">
                <p class="mb-0 font-weight-normal float-left dropdown-header">Notifications</p>
                @forelse(($headerNotifications ?? collect()) as $notif)
                  <a class="dropdown-item preview-item" href="{{ $notif['url'] ?? '#' }}">
                    <div class="preview-thumbnail">
                      <div class="preview-icon {{ $notif['icon_bg'] }}">
                        <i class="{{ $notif['icon'] }} mx-0"></i>
                      </div>
                    </div>
                    <div class="preview-item-content">
                      <h6 class="preview-subject font-weight-normal">{{ $notif['title'] }}</h6>
                      <p class="font-weight-light small-text mb-0">{{ $notif['message'] }}</p>
                    </div>
                  </a>
                @empty
                  <div class="dropdown-item preview-item">
                    <div class="preview-item-content">
                      <p class="font-weight-light small-text mb-0">Tidak ada notifikasi.</p>
                    </div>
                  </div>
                @endforelse
              </div>
            </li>
            @endif
            <li class="nav-item nav-profile dropdown">
              <a class="nav-link dropdown-toggle  pl-0 pr-0" href="#" data-toggle="dropdown" id="profileDropdown">
                @if(Auth::user()->profile_photo_path)
                  <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="profile" class="rounded-circle mr-2" style="width: 28px; height: 28px; object-fit: cover;">
                @else
                  <i class="typcn typcn-user-outline mr-0"></i>
                @endif
                <span class="nav-profile-name">{{ Auth::user()->name }}</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right navbar-dropdown" aria-labelledby="profileDropdown">
                <a class="dropdown-item" href="{{ route('profile.edit') }}">
                <i class="typcn typcn-cog text-primary"></i>
                Settings
                </a>
                <form method="POST" action="{{ route('logout') }}" id="logoutForm">
                  @csrf
                  <button type="submit" class="dropdown-item">
                    <i class="typcn typcn-power text-primary"></i>
                    Logout
                  </button>
                </form>
              </div>
            </li>
          </ul>
          <button class="navbar-toggler navbar-toggler-right d-lg-none align-self-center" type="button" data-toggle="offcanvas">
            <span class="typcn typcn-th-menu"></span>
          </button>
        </div>
      </nav>
      <!-- partial -->
      <div class="container-fluid page-body-wrapper">
        <!-- partial:partials/_settings-panel.html -->
        <div class="theme-setting-wrapper">
          <div id="settings-trigger"><i class="typcn typcn-cog-outline"></i></div>
          <div id="theme-settings" class="settings-panel">
            <i class="settings-close typcn typcn-delete-outline"></i>
            <p class="settings-heading">SIDEBAR SKINS</p>
            <div class="sidebar-bg-options" id="sidebar-light-theme">
              <div class="img-ss rounded-circle bg-light border mr-3"></div>
              Light
            </div>
            <div class="sidebar-bg-options selected" id="sidebar-dark-theme">
              <div class="img-ss rounded-circle bg-dark border mr-3"></div>
              Dark
            </div>
            <p class="settings-heading mt-2">HEADER SKINS</p>
            <div class="color-tiles mx-0 px-4">
              <div class="tiles success"></div>
              <div class="tiles warning"></div>
              <div class="tiles danger"></div>
              <div class="tiles primary"></div>
              <div class="tiles info"></div>
              <div class="tiles dark"></div>
              <div class="tiles default border"></div>
            </div>
          </div>
        </div>
        <!-- partial -->
        <!-- partial:partials/_sidebar.html -->
        <nav class="sidebar sidebar-offcanvas" id="sidebar">
        <ul class="nav">
          <li class="nav-item">
            <div class="d-flex sidebar-profile">
              <div class="sidebar-profile-image">
                @if(Auth::user()->profile_photo_path)
                  <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}" alt="profile">
                @else
                  <img src="{{ asset('images/faces/face29.png') }}" alt="profile">
                @endif
                <span class="sidebar-status-indicator"></span>
              </div>
              <div class="sidebar-profile-name">
                <p class="sidebar-name">
                  {{ Auth::user()->name }}
                </p>
                <p class="sidebar-designation">
                  Welcome
                </p>
              </div>
            </div>
            <div class="nav-search">
              <div class="input-group">
                <input type="text" class="form-control" id="sidebarMenuSearch" placeholder="Cari menu..." aria-label="search" aria-describedby="search-icon">
                <div class="input-group-append">
                  <span class="input-group-text" id="search-icon">
                    <i class="typcn typcn-zoom"></i>
                  </span>
                </div>
              </div>
            </div>
            <p class="sidebar-menu-title">Dash menu</p>
          </li>
          @foreach($sidebarMenus as $menu)
              <li class="nav-item">
                  <a href="{{ route($menu->route_name) }}" 
                    class="nav-link {{ request()->routeIs($menu->route_name) ? 'active' : '' }}">
                      <i class="{{ $menu->icon }} menu-icon"></i>
                      <span class="menu-title">{{ $menu->label }}</span>
                  </a>
              </li>
          @endforeach
        </ul>
      </nav>
        <!-- partial -->
        @yield('content')
      </div>
      <!-- page-body-wrapper ends -->
    </div>
    <!-- container-scroller -->
    <!-- base:js -->
    <!-- endinject -->
    <!-- Plugin js for this page-->
    <!-- End plugin js for this page-->
    <!-- inject:js -->
    <script src="{{ asset('js/off-canvas.js') }}"></script>
    <script src="{{ asset('js/hoverable-collapse.js') }}"></script>
    <script src="{{ asset('js/template.js') }}"></script>
    <script src="{{ asset('js/settings.js') }}"></script>
    <script src="{{ asset('js/todolist.js') }}"></script>
    <!-- endinject -->
    <!-- plugin js for this page -->
    <script src="{{ asset('vendors/progressbar.js/progressbar.min.js') }}"></script>
    <script src="{{ asset('vendors/chart.js/Chart.min.js') }}"></script>
    <!-- End plugin js for this page -->
    <!-- Custom js for this page-->
    {{-- <script src="{{ asset('js/dashboard.js') }}"></script> --}}
    <!-- End custom js for this page-->
    <script>
      $(function() {
        const $search = $('#sidebarMenuSearch');
        const $menuItems = $('#sidebar .nav-item').has('a.nav-link .menu-title');

        $search.on('input', function() {
          const keyword = ($(this).val() || '').toLowerCase().trim();

          if (!keyword) {
            $menuItems.show();
            return;
          }

          $menuItems.each(function() {
            const title = $(this).find('.menu-title').text().toLowerCase().trim();
            $(this).toggle(title.includes(keyword));
          });
        });
      });
    </script>
  </body>
</html>

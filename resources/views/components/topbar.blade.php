<header class="pc-header">
  <div class="header-wrapper flex max-sm:px-[15px] px-[25px] grow">
    <div class="header-location">
      <button type="button" id="clinic-toggle" class="shell-icon" aria-label="Ubah tampilan sidebar" title="Ubah tampilan sidebar" aria-controls="clinic-sidebar"><i class="ti ti-menu-2"></i></button>
    @hasSection('breadcrumb')
      @include('components.header-breadcrumb')
    @endif
    </div>
    <div class="ms-auto">
      <ul class="inline-flex *:min-h-header-height *:inline-flex *:items-center">
        <li class="dropdown pc-h-item">
          <button type="button" class="pc-head-link shell-icon" data-pc-toggle="dropdown" aria-label="Ganti tema" title="Ganti tema" aria-expanded="false"><i class="ti ti-sun"></i></button>
          <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
            <a href="#!" class="dropdown-item" onclick="layout_change('dark')">
              <svg class="pc-icon w-[18px] h-[18px]">
                <use xlink:href="#custom-moon"></use>
              </svg>
              <span>Dark</span>
            </a>
            <a href="#!" class="dropdown-item" onclick="layout_change('light')">
              <svg class="pc-icon w-[18px] h-[18px]">
                <use xlink:href="#custom-sun-1"></use>
              </svg>
              <span>Light</span>
            </a>
            <a href="#!" class="dropdown-item" onclick="layout_change_default()">
              <svg class="pc-icon w-[18px] h-[18px]">
                <use xlink:href="#custom-setting-2"></use>
              </svg>
              <span>Default</span>
            </a>
          </div>
        </li>
        <li class="dropdown pc-h-item">
          <button type="button" class="pc-head-link shell-icon" data-pc-toggle="dropdown" aria-label="Pengaturan" title="Pengaturan" aria-expanded="false"><i class="ti ti-settings"></i></button>
          <div class="dropdown-menu dropdown-menu-end pc-h-dropdown">
            <a href="#!" class="dropdown-item">
              <i class="ti ti-user"></i>
              <span>My Account</span>
            </a>
            <a href="#!" class="dropdown-item">
              <i class="ti ti-settings"></i>
              <span>Settings</span>
            </a>
            <a href="{{ route('logout') }}" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form-top').submit();">
              <i class="ti ti-power"></i>
              <span>Logout</span>
            </a>
            <form id="logout-form-top" action="{{ route('logout') }}" method="POST" class="hidden">
              @csrf
            </form>
          </div>
        </li>
        <li class="dropdown pc-h-item">
          <button type="button" class="pc-head-link shell-icon" data-pc-toggle="dropdown" aria-label="Notifikasi" title="Notifikasi" aria-expanded="false"><i class="ti ti-bell"></i></button>
          <div class="dropdown-menu dropdown-notification dropdown-menu-end pc-h-dropdown p-2">
            <div class="dropdown-header flex items-center justify-between py-4 px-5">
              <h5 class="m-0">Notifications</h5>
              <a href="#!" class="btn btn-link btn-sm">Mark all read</a>
            </div>
            <div class="dropdown-body header-notification-scroll relative py-4 px-5" style="max-height: calc(100vh - 215px)">
              <p class="text-muted">Belum ada notifikasi.</p>
            </div>
            <div class="text-center py-2">
              <a href="#!" class="link-primary">View all Notifications</a>
            </div>
          </div>
        </li>
      </ul>
    </div>
  </div>
</header>

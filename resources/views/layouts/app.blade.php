<!doctype html>
<html lang="en" class="preset-1" data-pc-sidebar-caption="true" data-pc-layout="vertical" data-pc-direction="ltr" dir="ltr" data-pc-theme_contrast="" data-pc-theme="light">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0, minimal-ui" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard') - Rekam Medis</title>
  <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/x-icon" />
  <link rel="stylesheet" href="{{ asset('assets/fonts/inter/inter.css') }}" id="main-font-link" />
  <link rel="stylesheet" href="{{ asset('assets/fonts/phosphor/duotone/style.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/fonts/tabler-icons.min.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/fonts/feather.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/fonts/fontawesome.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/fonts/material.css') }}" />
  <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}" id="main-style-link" />
  @include('components.searchable-select-assets')
  <style>
    .header-location { display:flex; align-items:center; gap:16px; min-width:0 }
    .header-location .pc-mob-drp { display:flex; flex:none }
    .header-location .pc-head-link { margin-inline:0 }
    .header-trail { min-width:0; overflow-x:auto; scrollbar-width:thin; font-size:14px; line-height:20px }
    .header-trail ol, .header-trail li { display:flex; align-items:center; gap:8px; padding:0; margin:0; list-style:none }
    .header-trail ol { width:max-content; white-space:nowrap }
    .header-trail li { color:#626f81 }
    [data-pc-theme="dark"] .header-trail li { color:#adb9ca }
    .header-trail li[aria-current="page"] { color:inherit; font-weight:600 }
    .header-trail a:hover { text-decoration:underline }
    .header-trail li + li::before { content:"\ea61"; font:12px/1 tabler-icons; color:#98a3b3 }
    [dir="rtl"] .header-trail li + li::before { transform:rotate(180deg) }
  </style>
  <style>
    .pc-container .pc-content:has(.page-overview) {padding-top:16px}
    .page-overview.card {margin:0 0 16px;padding:16px 20px;border:1px solid #8893aa40;border-radius:14px;box-shadow:none}
    .page-overview h2 {font-size:23px;font-weight:650;line-height:1.2;margin:0}
    .page-overview p {font-size:13px;margin:4px 0 0}
    .page-overview dl {display:grid;grid-auto-columns:minmax(0,1fr);grid-auto-flow:column;gap:16px 20px;border-top:1px solid #8893aa40;padding-top:12px;margin:12px 0 0}
    .page-overview dt {font-size:12px;font-weight:500}
    .page-overview dd {margin:2px 0 0;font-size:clamp(20px,2vw,24px);font-weight:600;line-height:1.2;overflow-wrap:anywhere;font-variant-numeric:tabular-nums}
    @media(max-width:850px){.page-overview dl{grid-auto-flow:row;grid-template-columns:repeat(2,minmax(0,1fr))}.page-overview.card{padding:16px}}
  </style>
  <link rel="stylesheet" href="{{ asset('assets/css/clinic-shell.css') }}">
  @stack('styles')
</head>
<body class="clinic-shell">
  <div class="loader-bg fixed inset-0 bg-white dark:bg-themedark-cardbg z-[1034]">
    <div class="loader-track h-[5px] w-full inline-block absolute overflow-hidden top-0">
      <div class="loader-fill w-[300px] h-[5px] bg-primary-500 absolute top-0 left-0 transition-[transform_0.2s_linear] origin-left animate-[2.1s_cubic-bezier(0.65,0.815,0.735,0.395)_0s_infinite_normal_none_running_loader-animate]"></div>
    </div>
  </div>
  
  <div class="clinic-frame">
  @include('components.sidebar')
  @include('components.topbar')
  
  <div class="pc-container">
    <div class="pc-content">
      @yield('content')
    </div>
  </div>
  
  </div>
  <footer class="pc-footer">
    <div class="footer-wrapper container-fluid mx-10">
      <div class="grid grid-cols-12 gap-1.5">
        <div class="col-span-12 sm:col-span-6 my-1">
          <p class="m-0">Rekam Medis &#9829; Sistem Informasi Kesehatan</p>
        </div>
        <div class="col-span-12 sm:col-span-6 my-1">
          <ul class="mb-0 ltr:sm:text-right rtl:sm:text-left">
            <li class="inline-block max-sm:mr-2 sm:ml-2"><a href="{{ route('dashboard') }}">Home</a></li>
          </ul>
        </div>
      </div>
    </div>
  </footer>
  
  <script src="{{ asset('assets/js/plugins/choices.min.js') }}"></script>
  <script>
    window.initSearchableSelects = function (root = document) {
      if (!root || !root.querySelectorAll) return;
      root.querySelectorAll('select:not([data-no-search])').forEach(function (el) {
        if (el.dataset.choicesInit === '1' || el.closest('.choices')) return;
        el.dataset.choicesInit = '1';

        const isSmall = el.classList.contains('form-select-sm');
        const optionCount = el.options ? el.options.length : 0;
        const explicitSearch = el.dataset.search;
        const isStatusField = el.name === 'status' || el.name === 'search_status' || el.name === 'search_jenis_kelamin';
        const searchEnabled = explicitSearch === 'true'
          ? true
          : (explicitSearch === 'false' || isStatusField ? false : optionCount > 4);

        const searchPlaceholder = el.dataset.searchPlaceholder || 'Cari...';
        const instance = new Choices(el, {
          searchEnabled: searchEnabled,
          placeholder: true,
          itemSelectText: '',
          shouldSort: false,
          searchResultLimit: 100,
          searchPlaceholderValue: searchPlaceholder,
          noResultsText: 'Data tidak ditemukan',
          noChoicesText: 'Tidak ada pilihan',
          classNames: {
            containerOuter: isSmall ? 'choices choices--sm' : 'choices'
          }
        });
        el._choices = instance;

        const outerEl = instance.containerOuter.element;
        const dropdownEl = instance.dropdown.element;
        const listEl = dropdownEl.querySelector('.choices__list');

        function positionDropdown() {
          if (!outerEl.isConnected) return;
          const rect = outerEl.getBoundingClientRect();
          const gap = 6;
          const margin = 12;
          const spaceBelow = window.innerHeight - rect.bottom - margin;
          const spaceAbove = rect.top - margin;
          const searchHeight = searchEnabled ? 58 : 0;
          const neededSpace = searchEnabled ? 280 : 210;
          const openUpward = spaceBelow < neededSpace && spaceAbove > spaceBelow;
          const availableSpace = openUpward ? spaceAbove : spaceBelow;
          const maxListHeight = Math.min(240, Math.max(100, availableSpace - searchHeight - 16));

          const minWidth = outerEl.closest('.table-responsive') ? Math.max(rect.width, 180) : rect.width;
          let left = rect.left;
          if (left + minWidth > window.innerWidth - margin) {
            left = Math.max(margin, window.innerWidth - minWidth - margin);
          }

          dropdownEl.style.position = 'fixed';
          dropdownEl.style.left = left + 'px';
          dropdownEl.style.width = minWidth + 'px';
          dropdownEl.style.zIndex = '1065';

          if (openUpward) {
            dropdownEl.style.top = 'auto';
            dropdownEl.style.bottom = (window.innerHeight - rect.top + gap) + 'px';
          } else {
            dropdownEl.style.bottom = 'auto';
            dropdownEl.style.top = (rect.bottom + gap) + 'px';
          }

          if (listEl) {
            listEl.style.maxHeight = maxListHeight + 'px';
          }
        }

        function onScrollOrResize() {
          positionDropdown();
        }

        el.addEventListener('showDropdown', function () {
          dropdownEl.classList.add('choices-portal-open');
          positionDropdown();
          window.addEventListener('scroll', onScrollOrResize, true);
          window.addEventListener('resize', onScrollOrResize);
        });

        el.addEventListener('hideDropdown', function () {
          window.removeEventListener('scroll', onScrollOrResize, true);
          window.removeEventListener('resize', onScrollOrResize);
          dropdownEl.classList.remove('choices-portal-open');
          dropdownEl.style.position = '';
          dropdownEl.style.top = '';
          dropdownEl.style.bottom = '';
          dropdownEl.style.left = '';
          dropdownEl.style.width = '';
          dropdownEl.style.zIndex = '';
          if (listEl) {
            listEl.style.maxHeight = '';
          }
        });
      });
    };

    window.refreshSearchableSelect = function (el) {
      if (!el) return;
      if (el._choices) {
        el._choices.destroy();
        el._choices = null;
      }
      delete el.dataset.choicesInit;
      if (el.parentElement) {
        window.initSearchableSelects(el.parentElement);
      }
    };

    document.addEventListener('DOMContentLoaded', function () {
      window.initSearchableSelects();

      let pendingInit = false;
      const observer = new MutationObserver(function (mutations) {
        for (const mutation of mutations) {
          if (mutation.addedNodes.length > 0) {
            if (!pendingInit) {
              pendingInit = true;
              requestAnimationFrame(function () {
                pendingInit = false;
                window.initSearchableSelects();
              });
            }
            break;
          }
        }
      });
      observer.observe(document.body, { childList: true, subtree: true });
    });
  </script>
  @stack('scripts')
  
  <script src="{{ asset('assets/js/plugins/simplebar.min.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/popper.min.js') }}"></script>
  <script src="{{ asset('assets/js/icon/custom-icon.js') }}"></script>
  <script src="{{ asset('assets/js/plugins/feather.min.js') }}"></script>
  <script src="{{ asset('assets/js/component.js') }}"></script>
  <script src="{{ asset('assets/js/theme.js') }}"></script>
  <script src="{{ asset('assets/js/script.js') }}"></script>
  <script src="{{ asset('assets/js/clinic-shell.js') }}"></script>
</body>
</html>

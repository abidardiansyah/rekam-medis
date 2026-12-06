(() => {
  const body = document.body;
  const sidebar = document.querySelector('.clinic-sidebar');
  const toggle = document.querySelector('#clinic-toggle');
  const close = sidebar.querySelector('.drawer-close');
  const account = sidebar.querySelector('.clinic-account');
  const desktop = matchMedia('(min-width:1024px)');
  const key = 'clinic.sidebar.collapsed';
  function rail(value) {
    body.classList.toggle('shell-rail', value);
    toggle.setAttribute('aria-expanded', String(!value));
    try { localStorage.setItem(key, String(value)); } catch {}
  }
  function drawer(open) {
    body.classList.toggle('drawer-open', open);
    for (const el of document.querySelectorAll('.pc-header,.pc-container,.pc-footer')) el.inert = open;
    toggle.setAttribute('aria-expanded', String(open));
    if (open) close.focus();
  }
  function dismiss() { drawer(false); toggle.focus(); }
  function sync() {
    drawer(false);
    if (desktop.matches) {
      let collapsed = false;
      try { collapsed = localStorage.getItem(key) === 'true'; } catch {}
      rail(collapsed);
    }
  }
  sync();
  desktop.addEventListener('change', sync);
  toggle.addEventListener('click', () => desktop.matches ? rail(!body.classList.contains('shell-rail')) : drawer(true));
  sidebar.querySelector('.brand-toggle').addEventListener('click', () => {
    rail(true);
    toggle.focus();
  });
  close.addEventListener('click', dismiss);
  document.querySelector('.drawer-overlay').addEventListener('click', dismiss);
  sidebar.querySelectorAll('.nav-group > summary').forEach(summary => summary.addEventListener('click', event => {
    if (desktop.matches && body.classList.contains('shell-rail')) {
      event.preventDefault();
      rail(false);
      summary.parentElement.open = true;
    }
  }));
  document.addEventListener('click', event => { if (!account.contains(event.target)) account.open = false; });
  document.addEventListener('keydown', event => {
    if (event.key !== 'Escape') return;
    const active = document.querySelector('.pc-header .drp-show button[data-pc-toggle]');
    if (active) { active.click(); active.focus(); }
    else if (account.open) { account.open = false; account.querySelector('summary').focus(); }
    else if (body.classList.contains('drawer-open')) dismiss();
  });
  document.querySelectorAll('.pc-header button[data-pc-toggle]').forEach(button => {
    new MutationObserver(() => button.setAttribute('aria-expanded', String(button.parentElement.classList.contains('drp-show'))))
      .observe(button.parentElement, {attributes:true, attributeFilter:['class']});
  });
})();

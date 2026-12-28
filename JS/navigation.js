(() => {
  const links = document.querySelector('header nav .links');
  if (!links) return;
  const nav = links.parentElement;
  const menu = document.createElement('div');
  menu.id = 'site-menu';
  const toggle = document.createElement('button');
  toggle.type = 'button';
  toggle.className = 'menu-toggle';
  toggle.setAttribute('aria-controls', menu.id);
  function setOpen(open) {
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Close menu' : 'Open menu');
  }
  setOpen(false);
  menu.append(links, nav.querySelector('.btn'));
  nav.append(toggle, menu);
  toggle.addEventListener('click', () => setOpen(toggle.getAttribute('aria-expanded') !== 'true'));
  document.addEventListener('click', event => {
    if (!toggle.contains(event.target)) setOpen(false);
  });
  nav.addEventListener('keydown', event => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false);
      toggle.focus();
    }
  });
  matchMedia('(max-width: 900px)').addEventListener('change', () => setOpen(false));
})();

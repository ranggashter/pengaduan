  </div><!-- /.app-container -->
</div><!-- /.app-shell -->
<div class="sidebar-overlay" id="sidebarOverlay" aria-hidden="true"></div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(() => {
  const body = document.body;
  const toggle = document.getElementById('sidebarToggle');
  const overlay = document.getElementById('sidebarOverlay');
  const sidebarCol = document.querySelector('.row > [class*="col-"] > .app-sidebar')?.parentElement;
  if (sidebarCol) {
    sidebarCol.classList.add('app-sidebar-col');
    if (!sidebarCol.id) sidebarCol.id = 'appSidebarCol';
  }

  const close = () => {
    body.classList.remove('sidebar-open');
    if (toggle) toggle.setAttribute('aria-expanded', 'false');
  };
  const open = () => {
    body.classList.add('sidebar-open');
    if (toggle) toggle.setAttribute('aria-expanded', 'true');
  };

  if (toggle) {
    toggle.addEventListener('click', () => body.classList.contains('sidebar-open') ? close() : open());
  }
  if (overlay) overlay.addEventListener('click', close);
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') close(); });
  window.addEventListener('resize', () => { if (window.innerWidth >= 992) close(); });

  document.querySelectorAll('.app-sidebar a').forEach((a) => {
    a.addEventListener('click', () => { if (window.innerWidth < 992) close(); });
  });
})();
</script>
</body>
</html>
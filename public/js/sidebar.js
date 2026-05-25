// Script tambahan khusus untuk komponen sidenav agar responsif ketika layar resize. --}}
// [2] Script diedit di mode LARAVEL karena load mdb.pro.umd.bundle.js gagal mendeteksi komponen sidenav --}}

// Menunggu `mdb` siap (event `mdb:loaded`) sebelum inisialisasi.
(function () {
  function initSidebar() {
    try {
      const el = document.querySelector('#mdb-sidenav');
      if (!el || typeof mdb === 'undefined') return;

      const sidenav = mdb.Sidenav.getInstance(el) || new mdb.Sidenav(el);

      // const breakpoint = 992; // change to preferred breakpoint
      const breakpoint = 1440; // change to preferred breakpoint

      function handleResize() {
        if (window.innerWidth < breakpoint) {
          sidenav.changeMode('over');
          if (sidenav.isVisible) sidenav.hide();
        } else {
          sidenav.changeMode('side');
          if (!sidenav.isVisible) sidenav.show();
        }
      }

      handleResize();
      window.addEventListener('resize', handleResize);

      // Fallback: pastikan tombol toggler memanggil show/hide ketika diklik
      const toggler = document.getElementById('sidenav-toggler');
      if (toggler) {
        toggler.addEventListener('click', function () {
          try {
            if (sidenav.isVisible) sidenav.hide();
            else sidenav.show();
          } catch (e) {
            // noop
          }
        });
      }
    } catch (e) {
      // noop
    }
  }

  function onMdbReady() {
    if (document.readyState === 'loading') {
      document.addEventListener('DOMContentLoaded', initSidebar, { once: true });
    } else {
      initSidebar();
    }
  }

  if (typeof mdb !== 'undefined') onMdbReady();
  else document.addEventListener('mdb:loaded', onMdbReady, { once: true });
})();

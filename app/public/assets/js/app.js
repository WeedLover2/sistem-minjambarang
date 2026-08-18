document.addEventListener('DOMContentLoaded', function () {
  // Confirm before destructive actions (tolak, hapus, set out-of-stock, dll)
  document.querySelectorAll('[data-confirm]').forEach(function (el) {
    el.addEventListener('submit', function (e) {
      var msg = el.getAttribute('data-confirm') || 'Yakin ingin melanjutkan?';
      if (!window.confirm(msg)) {
        e.preventDefault();
      }
    });
  });
});

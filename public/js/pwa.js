(function () {
  'use strict';

  if ('serviceWorker' in navigator) {
    window.addEventListener('load', function () {
      navigator.serviceWorker.register('/sw.js').catch(function () { /* needs HTTPS or localhost */ });
    });
  }

  // "Install app" button (Chrome / Edge / Android). iPhone: Share > Add to Home Screen.
  var deferred = null;
  window.addEventListener('beforeinstallprompt', function (e) {
    e.preventDefault();
    deferred = e;
    document.querySelectorAll('[data-install]').forEach(function (b) { b.classList.remove('d-none'); });
  });
  document.addEventListener('click', function (e) {
    if (!e.target.closest('[data-install]') || !deferred) return;
    deferred.prompt();
    deferred.userChoice.finally(function () {
      deferred = null;
      document.querySelectorAll('[data-install]').forEach(function (b) { b.classList.add('d-none'); });
    });
  });
  window.addEventListener('appinstalled', function () {
    document.querySelectorAll('[data-install]').forEach(function (b) { b.classList.add('d-none'); });
  });
})();

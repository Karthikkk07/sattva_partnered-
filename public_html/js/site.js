(function () {
  var modal = document.getElementById('enquiry');
  var projectSelect = modal.querySelector('[data-project-select]');
  function toggle(open) { modal.hidden = !open; }
  document.querySelectorAll('[data-open-enquiry]').forEach(function (b) {
    b.addEventListener('click', function () {
      var project = b.getAttribute('data-project');
      if (project && projectSelect) {
        var hasOption = Array.prototype.some.call(projectSelect.options, function (o) { return o.value === project; });
        if (hasOption) projectSelect.value = project;
      }
      toggle(true);
    });
  });
  document.querySelectorAll('[data-close-enquiry]').forEach(function (b) { b.addEventListener('click', function () { toggle(false); }); });
  modal.addEventListener('click', function (e) { if (e.target === modal) toggle(false); });
  document.addEventListener('keydown', function (e) { if (e.key === 'Escape') toggle(false); });
  document.querySelectorAll('#nav a').forEach(function (a) { a.addEventListener('click', function () { document.getElementById('nav').classList.remove('open'); }); });

  document.querySelectorAll('form[data-lead]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
      ev.preventDefault();
      var msg = f.querySelector('.msg'), btn = f.querySelector('button');
      btn.disabled = true; msg.textContent = 'Sending...'; msg.className = 'msg';
      fetch(f.action, { method: 'POST', body: new FormData(f) })
        .then(function (r) { return r.json(); })
        .then(function (d) {
          msg.textContent = d.message;
          msg.className = 'msg ' + (d.ok ? 'ok' : 'err');
          if (d.ok) f.reset();
        })
        .catch(function () { msg.textContent = 'Network error. Please call us.'; msg.className = 'msg err'; })
        .then(function () { btn.disabled = false; });
    });
  });
})();

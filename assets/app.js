function setStatus(id, ok, text) {
  var el = document.getElementById(id);
  el.className = 'status ' + (ok ? 'ok' : 'fail');
  el.textContent = (ok ? '✔ ' : '✘ ') + text;
}

// Cache-busting query so a stale browser/CDN cache doesn't hide a new deploy.
fetch('version.json?t=' + Date.now())
  .then(function (r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
  .then(function (v) { setStatus('version', true, 'Version ' + v.version + ': ' + v.message); })
  .catch(function (e) { setStatus('version', false, 'Could not load version.json (' + e.message + ')'); });

fetch('status.php?t=' + Date.now())
  .then(function (r) {
    if (!r.ok) throw new Error('HTTP ' + r.status);
    return r.text();
  })
  .then(function (body) {
    var data;
    try { data = JSON.parse(body); } catch (e) {
      // Server returned the raw PHP source: PHP isn't running for this site.
      throw new Error('PHP is not being executed');
    }
    setStatus('php', true, 'PHP ' + data.php_version + ' is running');
    var dl = document.getElementById('php-details');
    Object.keys(data).forEach(function (k) {
      var dt = document.createElement('dt'); dt.textContent = k;
      var dd = document.createElement('dd'); dd.textContent = data[k];
      dl.appendChild(dt); dl.appendChild(dd);
    });
  })
  .catch(function (e) { setStatus('php', false, e.message); });

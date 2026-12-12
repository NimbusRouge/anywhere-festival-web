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

// Database check: list notes, and add new ones.
function showNotes(data) {
  setStatus('db', true, 'Connected to database "' + data.database + '": ' + data.total + ' note(s) stored');
  var list = document.getElementById('notes');
  list.innerHTML = '';
  data.notes.forEach(function (n) {
    var li = document.createElement('li');
    var meta = document.createElement('span');
    meta.className = 'meta';
    meta.textContent = 'v' + n.site_version + ' · ' + n.created_at;
    li.textContent = n.message + ' ';
    li.appendChild(meta);
    list.appendChild(li);
  });
  document.getElementById('note-form').hidden = false;
}

function handleNotes(r) {
  return r.text().then(function (body) {
    var data;
    try { data = JSON.parse(body); } catch (e) { throw new Error('notes.php did not return JSON (is PHP running?)'); }
    if (!data.ok) {
      var msg = data.error + (data.searched ? ' Looked in: ' + data.searched.join(', ') : '');
      throw new Error(msg);
    }
    showNotes(data);
  });
}

function dbError(e) { setStatus('db', false, e.message); }

fetch('notes.php?t=' + Date.now()).then(handleNotes).catch(dbError);

document.getElementById('note-form').addEventListener('submit', function (ev) {
  ev.preventDefault();
  var input = document.getElementById('note-input');
  var body = new URLSearchParams({ message: input.value });
  fetch('notes.php', { method: 'POST', body: body })
    .then(handleNotes)
    .then(function () { input.value = ''; })
    .catch(dbError);
});

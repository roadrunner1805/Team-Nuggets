// Database client: posts role-authorized changes to api/save.php and escapes database text for HTML.

// Saving changes to the SQL database (api/save.php).

// Sends one change, for example saveToServer('move_task', { task_id: 4, status: 'WIP' }).
// Resolves with the server's answer ({ ok: true, ... }), or with null after showing why it wasn't saved,
// so callers only change the page when the save worked:
//   saveToServer(...).then(function (result) { if (result === null) { return; } ... });
function saveToServer(action, data) {
  var body = Object.assign({ action: action }, data || {});

  return fetch('api/save.php', {
    method: 'POST',
    credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', 'X-Requested-With': 'saveToServer' },
    body: JSON.stringify(body)
  }).then(function (response) {
    return response.json().catch(function () {
      return { ok: false, error: 'The server sent back an unexpected answer (' + response.status + ').' };
    });
  }, function () {
    return { ok: false, error: 'Couldn\'t reach the server. Check your connection and try again.' };
  }).then(function (result) {
    if (result.ok !== true) {
      alert('Not saved: ' + (result.error || 'Something went wrong.'));
      return null;
    }
    return result;
  });
}

// Text from the database can contain < > & " ', so escape it before putting it into HTML
function esc(text) {
  return String(text === null || text === undefined ? '' : text)
    .replaceAll('&', '&amp;')
    .replaceAll('<', '&lt;')
    .replaceAll('>', '&gt;')
    .replaceAll('"', '&quot;')
    .replaceAll("'", '&#39;');
}

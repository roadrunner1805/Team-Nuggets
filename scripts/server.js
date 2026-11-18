// Saving changes to the database (api/save.php).
// The page includes this file with data-database="1" when ex_database/data.js has useExampleData = false.
// With the example data on, nothing is sent and every save "works" right away, like before.

var savesToDatabase = document.currentScript.dataset.database === '1';

// Sends one change, for example saveToServer('move_task', { task_id: 4, status: 'WIP' }).
// Resolves with the server's answer ({ ok: true, ... }), or with null after showing why it wasn't saved,
// so callers only change the page when the save worked:
//   saveToServer(...).then(function (result) { if (result === null) { return; } ... });
function saveToServer(action, data) {
  if (!savesToDatabase) {
    return Promise.resolve({ ok: true });
  }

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

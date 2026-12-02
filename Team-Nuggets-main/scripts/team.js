// Manager team UI: renders team members and summarizes their open, overdue, completed, and logged work.

// The manager's "My team" page. The team and tasks come from api/data.php.

function isClosed(task) {
  return task.status === 'Completed' || task.status === 'Archive' || task.status === 'Suspended';
}

function formatHours(totalMinutes) {
  var minutes = totalMinutes % 60;
  return Math.floor(totalMinutes / 60) + ':' + (minutes < 10 ? '0' : '') + minutes;
}

function showTeam() {
  var searchText = document.getElementById('teamSearch').value.trim().toLowerCase();
  var todayText = dateFromToday(0);
  var html = '';

  for (var p = 0; p < team.length; p++) {
    var person = team[p];
    if (person.toLowerCase().indexOf(searchText) === -1) {
      continue;
    }

    var row = { open: 0, overdue: 0, completed: 0, planned: 0, actual: 0 };

    for (var i = 0; i < tasks.length; i++) {
      var task = tasks[i];
      if (task.user !== person || task.status === 'Archive') {
        continue;
      }
      row.planned = row.planned + task.planned;
      row.actual = row.actual + task.actual;
      if (task.status === 'Completed') {
        row.completed = row.completed + 1;
      }
      if (isClosed(task) === false) {
        row.open = row.open + 1;
        if (task.due !== '' && task.due < todayText) {
          row.overdue = row.overdue + 1;
        }
      }
    }

    html += `
      <tr>
        <td>${esc(person)} <span class="role">(User)</span></td>
        <td>${row.open}</td>
        <td class="${row.overdue > 0 ? 'late' : ''}">${row.overdue}</td>
        <td>${row.completed}</td>
        <td>${formatHours(row.planned)}</td>
        <td>${formatHours(row.actual)}</td>
      </tr>`;
  }

  document.getElementById('team').innerHTML = html;
  document.getElementById('teamNone').hidden = html !== '';
  showPage('teamTable', 1);
}

showTeam();

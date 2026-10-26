// ----- Today's date -----

var today = new Date();
today.setHours(0, 0, 0, 0);

function dateFromToday(days) {
  var date = new Date(today);
  date.setDate(date.getDate() + days);

  var year = date.getFullYear();
  var month = date.getMonth() + 1;
  var day = date.getDate();

  if (month < 10) {
    month = '0' + month;
  }
  if (day < 10) {
    day = '0' + day;
  }

  return year + '-' + month + '-' + day;
}


// ----- The sample data -----

var tasks = [
  {
    name: 'Task 1',
    description: 'Set up the project database and seed it with test data.',
    project: 'Project 1',
    user: 'Joshua Branch',
    planned: 240,
    actual: 0,
    due: dateFromToday(-1),
    status: 'Not Started',
    requested: ''
  },
  {
    name: 'Task 2',
    description: 'Build the project board page.',
    project: 'Project 1',
    user: 'Joshua Branch',
    planned: 360,
    actual: 210,
    due: dateFromToday(2),
    status: 'WIP',
    requested: 'Completed'
  },
  {
    name: 'Task 3',
    description: 'Design the login page.',
    project: 'Project 1',
    user: 'Ethan Nordman',
    planned: 180,
    actual: 195,
    due: dateFromToday(-2),
    status: 'Completed',
    requested: ''
  }
];

var team = ['Joshua Branch', 'Ethan Nordman'];

var statuses = ['Not Started', 'WIP', 'Completed', 'Archive', 'Suspended'];

// ----- Small helper functions -----

function formatHours(totalMinutes) {
  var hours = Math.floor(totalMinutes / 60);
  var minutes = totalMinutes % 60;

  if (minutes < 10) {
    return hours + ':0' + minutes;
  } else {
    return hours + ':' + minutes;
  }
}

function formatDate(date) {
  if (date === '') {
    return '—';
  }

  var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var parts = date.split('-');
  var monthNumber = Number(parts[1]);
  var day = Number(parts[2]);

  return monthNames[monthNumber - 1] + ' ' + day;
}

function daysUntilDue(task) {
  if (task.due === '') {
    return null;
  }

  var dueDate = new Date(task.due + 'T00:00');
  var oneDay = 1000 * 60 * 60 * 24;

  return Math.round((dueDate - today) / oneDay);
}

function isClosed(task) {
  if (task.status === 'Completed' || task.status === 'Archive' || task.status === 'Suspended') {
    return true;
  } else {
    return false;
  }
}

function safeText(text) {
  text = text.replaceAll('&', '&amp;');
  text = text.replaceAll('<', '&lt;');
  text = text.replaceAll('>', '&gt;');
  text = text.replaceAll('"', '&quot;');
  return text;
}


// ----- Drawing the page -----

function showEverything() {
  showRate();
  showDelays();
  showApprovals();
  showTeam();
  showBoard();
}

function showRate() {
  var onTime = 0;

  for (var i = 0; i < tasks.length; i++) {
    var task = tasks[i];
    var days = daysUntilDue(task);

    if (isClosed(task)) {
      onTime = onTime + 1;
    } else if (days === null || days >= 0) {
      onTime = onTime + 1;
    }
  }

  var percent = 0;
  if (tasks.length > 0) {
    percent = Math.round(onTime / tasks.length * 100);
  }

  var rate = document.getElementById('rate');
  rate.innerHTML = `${percent}% <span class="sub">${onTime} of ${tasks.length} tasks on time or on track</span>`;
}

function showDelays() {
  var html = '';

  for (var i = 0; i < tasks.length; i++) {
    var task = tasks[i];

    if (isClosed(task)) {
      continue;
    }

    var days = daysUntilDue(task);
    var issue = '';
    var color = 'soon';

    if (days !== null && days < 0) {
      issue = (days * -1) + ' day(s) overdue';
      color = 'late';
    } else if (days === 0) {
      issue = 'Due today';
    } else if (days !== null && days <= 3) {
      issue = 'Due in ' + days + ' day(s)';
    }

    if (task.requested !== '') {
      if (issue === '') {
        issue = 'Waiting on approval';
      } else {
        issue = issue + ', waiting on approval';
      }
    }

    if (issue === '') {
      continue;
    }

    html += `
      <tr>
        <td>${safeText(task.name)}</td>
        <td>${task.user} <span class="role">(User)</span></td>
        <td>${formatDate(task.due)}</td>
        <td>${task.status}</td>
        <td class="${color}">${issue}</td>
      </tr>`;
  }

  if (html === '') {
    html = '<tr><td colspan="5" class="sub">No delays right now.</td></tr>';
  }

  document.getElementById('delays').innerHTML = html;
}

function showApprovals() {
  var html = '';

  for (var i = 0; i < tasks.length; i++) {
    var task = tasks[i];

    if (task.requested === '') {
      continue;
    }

    html += `
      <tr>
        <td>${safeText(task.name)}</td>
        <td>${task.user} <span class="role">(User)</span></td>
        <td>${task.status}</td>
        <td>${task.requested}</td>
        <td>
          <button onclick="approve(${i})">Approve</button>
          <button class="gray" onclick="sendBack(${i})">Send back</button>
        </td>
      </tr>`;
  }

  if (html === '') {
    html = '<tr><td colspan="5" class="sub">No requests waiting.</td></tr>';
  }

  document.getElementById('approvals').innerHTML = html;
}

function showTeam() {
  var html = '';

  for (var p = 0; p < team.length; p++) {
    var person = team[p];
    var openTasks = 0;

    for (var i = 0; i < tasks.length; i++) {
      if (tasks[i].user === person && isClosed(tasks[i]) === false) {
        openTasks = openTasks + 1;
      }
    }

    html += `
      <tr>
        <td>${person} <span class="role">(User)</span></td>
        <td>${openTasks}</td>
      </tr>`;
  }

  document.getElementById('team').innerHTML = html;
}

function showBoard() {
  var html = '';

  for (var s = 0; s < statuses.length; s++) {
    var status = statuses[s];

    var columnClass = 'col';
    if (status === 'WIP') {
      columnClass = 'col wip';
    } else if (status === 'Completed') {
      columnClass = 'col done';
    } else if (status === 'Suspended') {
      columnClass = 'col suspended';
    }

    var cardsHtml = '';
    var count = 0;
    for (var i = 0; i < tasks.length; i++) {
      if (tasks[i].status === status) {
        cardsHtml += makeCard(i);
        count = count + 1;
      }
    }

    html += `
      <div class="${columnClass}">
        <h3>${status} (${count})</h3>
        ${cardsHtml}
      </div>`;
  }

  document.getElementById('board').innerHTML = html;
}

function makeCard(n) {
  var task = tasks[n];

  var label = '';
  var days = daysUntilDue(task);
  if (isClosed(task) === false && days !== null) {
    if (days < 0) {
      label = ' <small class="late">Overdue</small>';
    } else if (days <= 3) {
      label = ' <small class="soon">Due soon</small>';
    }
  }

  var cardClass = 'card';
  if (task.requested !== '') {
    cardClass = 'card pending';
  }

  var pendingNote = '';
  if (task.requested !== '') {
    pendingNote = '<small class="pending-note">Waiting for your approval</small>';
  }

  // Options for the "Assign to" dropdown
  var userOptions = '';
  for (var p = 0; p < team.length; p++) {
    var userSelected = team[p] === task.user ? ' selected' : '';
    userOptions += `<option${userSelected}>${team[p]}</option>`;
  }

  // Options for the planned minutes dropdown
  var plannedHours = Math.floor(task.planned / 60);
  var plannedMinutes = task.planned % 60;
  var minuteChoices = [0, 15, 30, 45];

  var minuteOptions = '';
  for (var m = 0; m < minuteChoices.length; m++) {
    var text = String(minuteChoices[m]);
    if (text === '0') {
      text = '00';
    }
    var minuteSelected = minuteChoices[m] === plannedMinutes ? ' selected' : '';
    minuteOptions += `<option value="${minuteChoices[m]}"${minuteSelected}>${text}</option>`;
  }

  // Options for the "Status" dropdown
  var statusOptions = '';
  for (var s = 0; s < statuses.length; s++) {
    var statusSelected = statuses[s] === task.status ? ' selected' : '';
    statusOptions += `<option${statusSelected}>${statuses[s]}</option>`;
  }

  return `
    <div class="${cardClass}">
      <div class="card-title">${safeText(task.name)}</div>
      <div class="card-desc">${safeText(task.description)}</div>
      <div class="card-meta">
        <span>${task.user}</span>
        <span>${formatHours(task.planned)} planned, ${formatHours(task.actual)} actual</span>
        <span>Due ${formatDate(task.due)}${label}</span>
      </div>
      ${pendingNote}

      <details>
        <summary class="btn gray small">Edit</summary>
        <form class="card-edit" onsubmit="saveTask(event, ${n})">
          <label>Task name *</label>
          <input id="editName${n}" value="${safeText(task.name)}" required>

          <label>Description *</label>
          <textarea id="editDesc${n}" required>${safeText(task.description)}</textarea>

          <label>Assign to *</label>
          <select id="editUser${n}">${userOptions}</select>

          <label>Planned hours *</label>
          <div class="hours">
            <input type="number" id="editHrs${n}" min="0" value="${plannedHours}" required> :
            <select id="editMins${n}">${minuteOptions}</select>
          </div>

          <label>Deadline *</label>
          <input type="date" id="editDue${n}" value="${task.due}" required>

          <label>Status</label>
          <select id="editStatus${n}">${statusOptions}</select>

          <br><br>
          <button type="submit" class="small">Save</button>
          <button type="button" class="gray small" onclick="deleteTask(${n})">Delete</button>
        </form>
      </details>
    </div>`;
}


// ----- Buttons -----

function toggleNewTask() {
  var form = document.getElementById('ntForm');
  var button = document.getElementById('ntToggle');

  if (form.hidden === true) {
    form.hidden = false;
    button.textContent = 'Close';
  } else {
    form.hidden = true;
    button.textContent = '+ New task';
  }
}

function createTask(event) {
  event.preventDefault();

  var hours = Number(document.getElementById('ntHrs').value);
  var minutes = Number(document.getElementById('ntMins').value);

  var newTask = {
    name: document.getElementById('ntName').value,
    description: document.getElementById('ntDesc').value,
    project: document.getElementById('ntProject').value,
    user: document.getElementById('ntUser').value,
    planned: hours * 60 + minutes,
    actual: 0,
    due: document.getElementById('ntDue').value,
    status: 'Not Started',
    requested: ''
  };

  tasks.push(newTask);

  document.getElementById('ntForm').reset();
  toggleNewTask();

  showEverything();
}

function saveTask(event, n) {
  event.preventDefault();

  var task = tasks[n];

  var hours = Number(document.getElementById('editHrs' + n).value);
  var minutes = Number(document.getElementById('editMins' + n).value);

  task.name = document.getElementById('editName' + n).value;
  task.description = document.getElementById('editDesc' + n).value;
  task.user = document.getElementById('editUser' + n).value;
  task.planned = hours * 60 + minutes;
  task.due = document.getElementById('editDue' + n).value;
  task.status = document.getElementById('editStatus' + n).value;

  showEverything();
}

function deleteTask(n) {
  tasks.splice(n, 1);
  showEverything();
}

function approve(n) {
  var task = tasks[n];
  task.status = task.requested;
  task.requested = '';
  showEverything();
}

function sendBack(n) {
  var task = tasks[n];
  task.requested = '';
  showEverything();
}


showEverything();

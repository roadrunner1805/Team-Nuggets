// The example tasks, projects and team come from ex_database/data.js, which loads first.

// The board starts on "All projects" (every task). < > and the dropdown move through
// All projects first, then each project one at a time.
// shownProject is -1 for All projects, or the project's place in the projects list.
var shownProject = -1;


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

// "Oct 10, 2026". Pass false to leave the year off, as in the week heading.
function formatDate(date, showYear) {
  if (date === '') {
    return '—';
  }

  var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var parts = date.split('-');
  var monthNumber = Number(parts[1]);
  var day = Number(parts[2]);

  if (showYear === false) {
    return monthNames[monthNumber - 1] + ' ' + day;
  }
  return monthNames[monthNumber - 1] + ' ' + day + ', ' + parts[0];
}

function daysUntil(date) {
  if (date === '') {
    return null;
  }

  var dueDate = new Date(date + 'T00:00');
  var oneDay = 1000 * 60 * 60 * 24;

  return Math.round((dueDate - today) / oneDay);
}

function daysUntilDue(task) {
  return daysUntil(task.due);
}

function isClosed(task) {
  if (task.status === 'Completed' || task.status === 'Archive' || task.status === 'Suspended') {
    return true;
  } else {
    return false;
  }
}

function safeText(text) {
  text = String(text === null || text === undefined ? '' : text).replaceAll('&', '&amp;');
  text = text.replaceAll('<', '&lt;');
  text = text.replaceAll('>', '&gt;');
  text = text.replaceAll('"', '&quot;');
  return text;
}

// A progress bar filled to percent (0 to 100)
function makeBar(percent) {
  return `<div class="bar"><div style="width: ${percent}%"></div></div>`;
}

// ----- Drawing the page -----

// The kinds of task the "Type" dropdowns offer
var taskTypes = ['Feature', 'Bug fix', 'Improvement', 'Research', 'Documentation', 'Testing', 'Meeting', 'Other'];

function typeOptions(picked) {
  var html = '';
  for (var t = 0; t < taskTypes.length; t++) {
    html += `<option${taskTypes[t] === picked ? ' selected' : ''}>${taskTypes[t]}</option>`;
  }
  return html;
}

function showEverything() {
  showApprovals();
  showProjects();
  showBoard();

  // These tables are redrawn above, so show 5 rows a page again (staying on the same page)
  refreshPage('projectTable');
}

function showApprovals() {
  var html = '';

  for (var i = 0; i < tasks.length; i++) {
    var task = tasks[i];

    if (task.requested === '') {
      continue;
    }

    // The request, then a row under it with what the user wrote and the Approve / Deny buttons
    var note = task.requestNote === '' ? '<span class="sub">No note left.</span>' : '“' + safeText(task.requestNote) + '”';

    html += `
      <tr>
        <td>${safeText(task.name)}</td>
        <td>${safeText(task.user)} <span class="role">(User)</span></td>
        <td>${task.status}</td>
        <td>${task.requested}</td>
      </tr>
      <tr class="sub-row">
        <td colspan="4">
          <div class="request-note">
            <div><span class="sub">Note from ${safeText(task.user)}</span><p>${note}</p></div>
            <div class="request-actions">
              <button class="small" onclick="approve(${i})">Approve</button>
              <button class="gray small" onclick="askReason(this, ${i})">Deny</button>
            </div>
          </div>
        </td>
      </tr>`;
  }

  if (html === '') {
    html = '<tr><td colspan="4" class="sub">No requests waiting.</td></tr>';
  }

  document.getElementById('approvals').innerHTML = html;
  refreshPage('approvalTable');
}

function showProjects() {
  var html = '';

  for (var p = 0; p < projects.length; p++) {
    var project = projects[p];

    var total = 0;
    var completed = 0;
    for (var i = 0; i < tasks.length; i++) {
      if (tasks[i].project === project.name && tasks[i].status !== 'Archive') {
        total = total + 1;
        if (tasks[i].status === 'Completed') {
          completed = completed + 1;
        }
      }
    }
    var percent = total > 0 ? Math.round(completed / total * 100) : 0;

    var label = '';
    var days = daysUntil(project.due);
    if (project.status !== 'Completed' && days !== null && days < 0) {
      label = ' <small class="late">Overdue</small>';
    }

    var note = '';
    if (project.note !== '') {
      note = `<br><small class="soon">${safeText(project.note)}</small>`;
    }

    html += `
      <tr>
        <td>${safeText(project.name)}${note}</td>
        <td>${safeText(project.manager)}</td>
        <td>${makeBar(percent)}<small class="sub">${completed} of ${total} (${percent}%)</small></td>
        <td>${formatDate(project.due)}${label}</td>
        <td>${project.status}</td>
        <td>
          <details>
            <summary class="btn gray small">Send back</summary>
            <form class="card-edit" onsubmit="sendBackProject(event, ${p})">
              <label>New due date *</label>
              <input type="date" id="projDue${p}" min="${dateFromToday(0)}" required>
              <label>Reason</label>
              <textarea id="projWhy${p}"></textarea>
              <button type="submit" class="small">Send back</button>
            </form>
          </details>
        </td>
      </tr>`;
  }

  document.getElementById('projects').innerHTML = html;
}

function makeColumns(projectName) {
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
      if (tasks[i].status === status && (projectName === null || tasks[i].project === projectName)) {
        cardsHtml += makeCard(i);
        count = count + 1;
      }
    }

    html += `
      <div class="${columnClass}" data-status="${status}">
        <h3>${status} (${count})</h3>
        ${cardsHtml}
      </div>`;
  }

  return '<div class="board">' + html + '</div>';
}

function showBoard() {
  var options = `<option value="-1"${shownProject === -1 ? ' selected' : ''}>All projects</option>`;
  for (var p = 0; p < projects.length; p++) {
    options += `<option value="${p}"${p === shownProject ? ' selected' : ''}>${safeText(projects[p].name)}</option>`;
  }

  var nav = `
    <div class="project-nav">
      <button type="button" class="gray small" onclick="showProject(${shownProject - 1})"${shownProject === -1 ? ' disabled' : ''} aria-label="Previous">&lt;</button>
      <select aria-label="Project" onchange="showProject(Number(this.value))">${options}</select>
      <button type="button" class="gray small" onclick="showProject(${shownProject + 1})"${shownProject === projects.length - 1 ? ' disabled' : ''} aria-label="Next">&gt;</button>
    </div>`;

  var title = document.getElementById('boardTitle');

  if (shownProject === -1) {
    title.textContent = 'Project board — all projects';
    document.getElementById('board').innerHTML = nav + makeColumns(null);
    return;
  }

  var project = projects[shownProject];
  title.textContent = 'Project board — ' + project.name;

  var total = 0;
  var completed = 0;
  for (var i = 0; i < tasks.length; i++) {
    if (tasks[i].project === project.name && tasks[i].status !== 'Archive') {
      total = total + 1;
      if (tasks[i].status === 'Completed') {
        completed = completed + 1;
      }
    }
  }
  var percent = total > 0 ? Math.round(completed / total * 100) : 0;

  document.getElementById('board').innerHTML = nav + `
    <div class="project-board">
      <div class="project-info">
        <div><span class="sub">Project</span><b>${safeText(project.name)}</b></div>
        <div><span class="sub">Manager</span><b>${safeText(project.manager)}</b></div>
        <div><span class="sub">Due date</span><b>${formatDate(project.due)}</b></div>
        <div><span class="sub">Status</span><b>${project.status}</b></div>
      </div>
      ${makeBar(percent)}
      <small class="sub">${completed} of ${total} tasks completed (${percent}%)</small>
      ${makeColumns(project.name)}
    </div>`;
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
  } else if (task.note !== '') {
    pendingNote = `<small class="pending-note">${safeText(task.note)}</small>`;
  }

  // Options for the "Assign to" dropdown
  var userOptions = '';
  for (var p = 0; p < team.length; p++) {
    var userSelected = team[p] === task.user ? ' selected' : '';
    userOptions += `<option value="${safeText(team[p])}"${userSelected}>${safeText(team[p])}</option>`;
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
    <div class="${cardClass}" draggable="true" data-index="${n}">
      <div class="card-title">${safeText(task.name)}</div>
      <div class="card-desc">${safeText(task.description)}</div>
      <div class="card-meta">
        ${task.type ? `<span class="type-tag">${safeText(task.type)}</span>` : ''}
        <span>${safeText(task.project)}</span>
        <span>${safeText(task.user)}</span>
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

          <label>Type *</label>
          <select id="editType${n}" required>${task.type ? '' : '<option value="">Select a type</option>'}${typeOptions(task.type)}</select>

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

      <details>
        <summary class="btn gray small">Send back</summary>
        <form class="card-edit" onsubmit="sendBackTask(event, ${n})">
          <p class="sub">Stays assigned to ${safeText(task.user)}.</p>
          <label>New due date *</label>
          <input type="date" id="backDue${n}" min="${dateFromToday(0)}" required>
          <label>Reason</label>
          <textarea id="backWhy${n}"></textarea>
          <button type="submit" class="small">Send back</button>
        </form>
      </details>
    </div>`;
}


// ----- Dragging cards on the board -----

var draggedCard = null;
var board = document.getElementById('board');

board.addEventListener('dragstart', function (event) {
  var tag = event.target.tagName;
  if (tag === 'INPUT' || tag === 'SELECT' || tag === 'TEXTAREA') {
    event.preventDefault();
    return;
  }
  draggedCard = event.target.closest('.card');
  if (draggedCard !== null) {
    draggedCard.classList.add('dragging');
  }
});

board.addEventListener('dragend', function () {
  if (draggedCard !== null) {
    draggedCard.classList.remove('dragging');
  }
  draggedCard = null;
});

board.addEventListener('dragover', function (event) {
  var column = event.target.closest('.col');
  if (draggedCard === null || column === null) {
    return;
  }
  event.preventDefault();
  column.classList.add('drag-over');
});

board.addEventListener('dragleave', function (event) {
  var column = event.target.closest('.col');
  if (column !== null && column.contains(event.relatedTarget) === false) {
    column.classList.remove('drag-over');
  }
});

board.addEventListener('drop', function (event) {
  var column = event.target.closest('.col');
  if (draggedCard === null || column === null) {
    return;
  }
  event.preventDefault();
  moveTask(Number(draggedCard.dataset.index), column.dataset.status);
});

// Managers can move a task to any column without approval
function moveTask(n, status) {
  var task = tasks[n];
  if (task.status === status) {
    return;
  }

  saveToServer('move_task', { task_id: task.id, status: status }).then(function (result) {
    if (result === null) {
      return;
    }
    task.status = status;
    task.requested = '';
    task.requestNote = '';
    task.note = '';
    if (status === 'Completed') {
      task.done = task.done || dateFromToday(0);
    } else if (status !== 'Archive') {
      task.done = '';
    }

    showEverything();
  });
}


// ----- Buttons -----

function fillNewTaskForm() {
  document.getElementById('ntType').insertAdjacentHTML('beforeend', typeOptions(''));

  var projectSelect = document.getElementById('ntProject');
  for (var p = 0; p < projects.length; p++) {
    projectSelect.insertAdjacentHTML('beforeend', '<option value="' + p + '">' + safeText(projects[p].name) + '</option>');
  }

  var userSelect = document.getElementById('ntUser');
  for (var u = 0; u < team.length; u++) {
    userSelect.insertAdjacentHTML('beforeend', '<option value="' + safeText(team[u]) + '">' + safeText(team[u]) + '</option>');
  }
}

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
  var project = projects[Number(document.getElementById('ntProject').value)];
  var userName = document.getElementById('ntUser').value;

  if (project === undefined) {
    alert('There are no projects yet. A director needs to create one first.');
    return;
  }

  var newTask = {
    id: null,
    name: document.getElementById('ntName').value,
    description: document.getElementById('ntDesc').value,
    type: document.getElementById('ntType').value,
    project: project.name,
    projectId: project.id,
    user: userName,
    userId: userIdByName[userName],
    planned: hours * 60 + minutes,
    actual: 0,
    due: document.getElementById('ntDue').value,
    done: '',
    status: 'Not Started',
    requested: '',
    requestNote: '',
    note: ''
  };

  saveToServer('create_task', {
    project_id: newTask.projectId,
    user_id: newTask.userId,
    name: newTask.name,
    description: newTask.description,
    type: newTask.type,
    planned: newTask.planned,
    due: newTask.due
  }).then(function (result) {
    if (result === null) {
      return;
    }
    newTask.id = result.task_id || null;
    tasks.push(newTask);

    document.getElementById('ntForm').reset();
    toggleNewTask();

    showEverything();
  });
}

function saveTask(event, n) {
  event.preventDefault();

  var task = tasks[n];

  var hours = Number(document.getElementById('editHrs' + n).value);
  var minutes = Number(document.getElementById('editMins' + n).value);
  var changes = {
    name: document.getElementById('editName' + n).value,
    description: document.getElementById('editDesc' + n).value,
    type: document.getElementById('editType' + n).value,
    user: document.getElementById('editUser' + n).value,
    planned: hours * 60 + minutes,
    due: document.getElementById('editDue' + n).value,
    status: document.getElementById('editStatus' + n).value
  };

  saveToServer('edit_task', {
    task_id: task.id,
    name: changes.name,
    description: changes.description,
    type: changes.type,
    user_id: userIdByName[changes.user],
    planned: changes.planned,
    due: changes.due,
    status: changes.status
  }).then(function (result) {
    if (result === null) {
      return;
    }
    if (changes.status !== task.status) {
      task.requested = '';
      task.requestNote = '';
      if (changes.status === 'Completed') {
        task.done = task.done || dateFromToday(0);
      } else if (changes.status !== 'Archive') {
        task.done = '';
      }
    }
    task.name = changes.name;
    task.description = changes.description;
    task.type = changes.type;
    task.user = changes.user;
    task.userId = userIdByName[changes.user];
    task.planned = changes.planned;
    task.due = changes.due;
    task.status = changes.status;

    showEverything();
  });
}

function deleteTask(n) {
  if (!confirm('Delete "' + tasks[n].name + '"? This can\'t be undone.')) {
    return;
  }
  var task = tasks[n];
  saveToServer('delete_task', { task_id: task.id }).then(function (result) {
    if (result === null) {
      return;
    }
    tasks.splice(tasks.indexOf(task), 1);
    showEverything();
  });
}

function approve(n) {
  var task = tasks[n];
  saveToServer('approve', { task_id: task.id }).then(function (result) {
    if (result === null) {
      return;
    }
    task.status = task.requested;
    task.requested = '';
    task.requestNote = '';
    task.note = '';
    if (task.status === 'Completed') {
      task.done = dateFromToday(0);
    }
    showEverything();
  });
}

// "Deny" in the approval queue asks why before denying it
function askReason(button, n) {
  var cell = button.parentNode;
  cell.innerHTML = `
    <textarea id="reason${n}" class="reason" placeholder="Why is this being denied?"></textarea>
    <p class="late reason-error" id="reasonError${n}" hidden>Enter a reason.</p>
    <button class="small" onclick="sendBack(${n})">Deny</button>
    <button class="gray small" onclick="showApprovals()">Cancel</button>`;
  document.getElementById('reason' + n).focus();
}

function sendBack(n) {
  var reason = document.getElementById('reason' + n).value.trim();
  if (reason === '') {
    document.getElementById('reasonError' + n).hidden = false;
    return;
  }

  var task = tasks[n];
  saveToServer('deny', { task_id: task.id, reason: reason }).then(function (result) {
    if (result === null) {
      return;
    }
    task.requested = '';
    task.requestNote = '';
    task.note = 'Denied: ' + reason;
    showEverything();
  });
}

// Send a task back with a new due date. It stays with the same person.
function sendBackTask(event, n) {
  event.preventDefault();

  var task = tasks[n];
  var reason = document.getElementById('backWhy' + n).value.trim();
  var due = document.getElementById('backDue' + n).value;
  var note = 'Sent back, due ' + formatDate(due) + (reason === '' ? '' : ': ' + reason);

  saveToServer('send_back_task', { task_id: task.id, due: due, note: note.substring(0, 500) }).then(function (result) {
    if (result === null) {
      return;
    }
    task.due = due;
    task.status = 'WIP';
    task.requested = '';
    task.requestNote = '';
    task.done = '';
    task.note = note;

    showEverything();
  });
}

function sendBackProject(event, p) {
  event.preventDefault();

  var project = projects[p];
  var reason = document.getElementById('projWhy' + p).value.trim();
  var due = document.getElementById('projDue' + p).value;
  var note = 'Sent back, due ' + formatDate(due) + (reason === '' ? '' : ': ' + reason);

  saveToServer('send_back_project', { project_id: project.id, due: due, note: note.substring(0, 500) }).then(function (result) {
    if (result === null) {
      return;
    }
    project.due = due;
    project.status = 'WIP';
    project.note = note;

    showEverything();
  });
}


// ----- Picking which project the board shows -----

function showProject(p) {
  shownProject = Math.min(Math.max(p, -1), projects.length - 1);
  showBoard();
}


fillNewTaskForm();
showEverything();

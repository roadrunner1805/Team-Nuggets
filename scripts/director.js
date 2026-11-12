// ----- "+ New project" button -----

function toggleNewProject() {
  var form = document.getElementById('npForm');
  var button = document.getElementById('npToggle');

  if (form.hidden === true) {
    form.hidden = false;
    button.textContent = 'Close';

    document.getElementById('npDone').hidden = true;
  } else {
    form.hidden = true;
    button.textContent = '+ New project';
  }
}


// ----- "Create project" button -----

// "All projects" is the name of the board's overall view, so no project can use it
function isReservedName(name) {
  return name.trim().toLowerCase() === 'all projects';
}

function createProject(event) {
  event.preventDefault();

  var projectName = document.getElementById('npName').value;
  var error = document.getElementById('npError');
  if (isReservedName(projectName)) {
    error.textContent = 'A project can\'t be named "All Projects". Choose another name.';
    error.hidden = false;
    return;
  }
  error.hidden = true;
  var manager = document.getElementById('npManager').value;
  var deadline = document.getElementById('npDue').value;

  var bracketSpot = manager.indexOf(' (');
  var managerName = manager.substring(0, bracketSpot);
  var managerRole = manager.substring(bracketSpot + 1);

  var table = document.getElementById('projTable');
  var row = table.insertRow();

  var projectCell = row.insertCell();
  projectCell.textContent = projectName;

  var managerCell = row.insertCell();
  managerCell.innerHTML = managerName + ' <span class="role">' + managerRole + '</span>';

  var behindCell = row.insertCell();
  behindCell.textContent = '0';

  var completedCell = row.insertCell();
  completedCell.innerHTML = '<div class="bar"><div style="width: 0%"></div></div><small class="sub">0 of 0 (0%)</small>';

  setDeadline(row.insertCell(), deadline);

  var statusCell = row.insertCell();
  statusCell.textContent = 'Not Started';

  row.insertCell().innerHTML = '<button type="button" class="gray small" onclick="editProject(this)">Edit</button>';

  document.getElementById('npForm').reset();
  toggleNewProject();

  var message = document.getElementById('npDone');
  message.textContent = projectName + ' created.';
  message.hidden = false;

  showOverdue();
  fillProjectFilters();
  searchProjects();
  showPage('projTable', 999);
}


// ----- "Edit" button on a project -----
// Opens a row under the project to change its name, manager, deadline and status.
// "Save" only changes what's shown. Nothing is saved.

var projectStatuses = ['Not Started', 'WIP', 'Completed', 'Suspended', 'On Hold'];

// The Deadline column shows "Nov 30, 2026" and keeps the date itself in data-due
function setDeadline(cell, date) {
  var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var parts = date.split('-');

  cell.dataset.due = date;
  cell.textContent = date === '' ? '—' : monthNames[Number(parts[1]) - 1] + ' ' + Number(parts[2]) + ', ' + parts[0];
}

function editProject(button) {
  var row = button.closest('tr');
  var table = row.closest('table');

  // Clicking again closes it. Only one project is open at a time.
  var isOpen = row.nextElementSibling !== null && row.nextElementSibling.classList.contains('detail-row');
  var openRows = table.querySelectorAll('tr.detail-row');
  for (var d = 0; d < openRows.length; d++) {
    openRows[d].remove();
  }
  if (isOpen) {
    return;
  }

  var name = row.cells[0].textContent;
  var manager = row.cells[1].textContent.replace(/ \(.*\)$/, '').trim();
  var deadline = row.cells[4].dataset.due;
  var status = row.cells[5].textContent;

  var managerOptions = '';
  var managerFound = false;
  for (var m = 0; m < managers.length; m++) {
    var managerName = managers[m].substring(0, managers[m].indexOf(' ('));
    var selected = managerName === manager ? ' selected' : '';
    if (selected !== '') {
      managerFound = true;
    }
    managerOptions += `<option value="${managers[m]}"${selected}>${managers[m]}</option>`;
  }
  // A project owned by someone not in the list (like a director) keeps them as an option
  if (managerFound === false) {
    managerOptions = `<option value="${manager}" selected>${manager}</option>` + managerOptions;
  }

  var statusOptions = '';
  for (var s = 0; s < projectStatuses.length; s++) {
    statusOptions += `<option${projectStatuses[s] === status ? ' selected' : ''}>${projectStatuses[s]}</option>`;
  }

  var detail = document.createElement('tr');
  detail.className = 'detail-row';
  detail.innerHTML = `
    <td colspan="${row.cells.length}">
      <form class="edit-project" onsubmit="saveProject(event)">
        <div class="row">
          <div>
            <label>Project name <span class="req">*</span></label>
            <input type="text" class="edit-name" required>
            <p class="late edit-error" hidden>A project can't be named "All Projects".</p>
          </div>
          <div>
            <label>Manager <span class="req">*</span></label>
            <select class="edit-manager" required>${managerOptions}</select>
          </div>
          <div>
            <label>Deadline <span class="req">*</span></label>
            <input type="date" class="edit-due" value="${deadline}" required>
          </div>
          <div>
            <label>Status</label>
            <select class="edit-status">${statusOptions}</select>
          </div>
        </div>
        <button type="submit" class="small">Save</button>
        <button type="button" class="gray small" onclick="closeEditProject(this)">Cancel</button>
      </form>
    </td>`;
  // Set the name this way so quotes and other characters in it stay exactly as they are
  detail.querySelector('.edit-name').value = name;
  row.after(detail);
}

function saveProject(event) {
  event.preventDefault();

  var detail = event.target.closest('tr');
  var row = detail.previousElementSibling;
  var manager = detail.querySelector('.edit-manager').value;

  if (isReservedName(detail.querySelector('.edit-name').value)) {
    detail.querySelector('.edit-error').hidden = false;
    return;
  }
  var bracketSpot = manager.indexOf(' (');

  row.cells[0].textContent = detail.querySelector('.edit-name').value;
  if (bracketSpot === -1) {
    row.cells[1].textContent = manager;
  } else {
    row.cells[1].innerHTML = manager.substring(0, bracketSpot) + ' <span class="role">' + manager.substring(bracketSpot + 1) + '</span>';
  }
  setDeadline(row.cells[4], detail.querySelector('.edit-due').value);
  row.cells[5].textContent = detail.querySelector('.edit-status').value;
  row.cells[6].innerHTML = '<button type="button" class="gray small" onclick="editProject(this)">Edit</button> <span class="done-msg">Saved</span>';

  detail.remove();
  showOverdue();
  fillProjectFilters();
}

function closeEditProject(button) {
  button.closest('tr').remove();
}


// ----- Search box -----

// The manager shown in a row, without "(Manager)" after it
function rowManager(row) {
  return row.cells[1].textContent.replace(/ \(.*\)$/, '').trim();
}

// Fill the Manager and Status dropdowns, keeping whatever is picked
function fillProjectFilters() {
  var managerSelect = document.getElementById('projManager');
  var statusSelect = document.getElementById('projStatus');
  var pickedManager = managerSelect.value;
  var pickedStatus = statusSelect.value;

  var names = [];
  var table = document.getElementById('projTable');
  for (var i = 1; i < table.rows.length; i++) {
    if (table.rows[i].classList.contains('detail-row') === false && names.indexOf(rowManager(table.rows[i])) === -1) {
      names.push(rowManager(table.rows[i]));
    }
  }
  names.sort();

  var managerOptions = '<option value="">All managers</option>';
  for (var m = 0; m < names.length; m++) {
    managerOptions += `<option${names[m] === pickedManager ? ' selected' : ''}>${names[m]}</option>`;
  }
  managerSelect.innerHTML = managerOptions;

  var statusOptions = '<option value="">All statuses</option>';
  for (var s = 0; s < projectStatuses.length; s++) {
    statusOptions += `<option${projectStatuses[s] === pickedStatus ? ' selected' : ''}>${projectStatuses[s]}</option>`;
  }
  statusSelect.innerHTML = statusOptions;
}

function searchProjects() {
  var searchText = document.getElementById('projSearch').value.toLowerCase();
  var manager = document.getElementById('projManager').value;
  var status = document.getElementById('projStatus').value;

  var table = document.getElementById('projTable');
  var rowsShown = 0;

  for (var i = 1; i < table.rows.length; i++) {
    var row = table.rows[i];
    if (row.classList.contains('detail-row')) {
      continue;
    }

    var rowText = row.cells[0].textContent + ' ' + row.cells[1].textContent;
    rowText = rowText.toLowerCase();

    var matches = rowText.indexOf(searchText) !== -1
      && (manager === '' || rowManager(row) === manager)
      && (status === '' || row.cells[5].textContent === status);

    if (matches === false) {
      row.dataset.match = 'no';
    } else {
      row.dataset.match = 'yes';
      rowsShown = rowsShown + 1;
    }
  }

  showPage('projTable', 1);

  if (rowsShown === 0) {
    document.getElementById('projNone').hidden = false;
  } else {
    document.getElementById('projNone').hidden = true;
  }
}


// ----- Overdue and suspended projects -----
// The completion rates are worked out from the database when the page loads.

function getToday() {
  var now = new Date();

  var year = now.getFullYear();
  var month = now.getMonth() + 1;
  var day = now.getDate();

  if (month < 10) {
    month = '0' + month;
  }
  if (day < 10) {
    day = '0' + day;
  }

  return year + '-' + month + '-' + day;
}

function showOverdue() {
  var table = document.getElementById('projTable');
  var today = getToday();

  for (var i = 1; i < table.rows.length; i++) {
    var row = table.rows[i];
    if (row.classList.contains('detail-row')) {
      continue;
    }
    var deadline = row.cells[4].dataset.due;
    var status = row.cells[5].textContent;

    // Suspended projects are greyed out, even when they're past their deadline
    var suspended = status === 'Suspended';

    var deadlinePassed = false;
    if (deadline !== '' && deadline < today && status !== 'Completed' && suspended === false) {
      deadlinePassed = true;
    }

    // Overdue projects get a light red row
    row.classList.toggle('overdue-row', deadlinePassed);
    row.classList.toggle('suspended-row', suspended);
  }
}


// ----- Example data on the page (from ex_database/data.js) -----

function fillManagers() {
  var select = document.getElementById('npManager');
  for (var i = 0; i < managers.length; i++) {
    select.insertAdjacentHTML('beforeend', '<option>' + managers[i] + '</option>');
  }
}

function formatDate(date) {
  var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var parts = date.split('-');
  return monthNames[Number(parts[1]) - 1] + ' ' + Number(parts[2]);
}

function formatHours(totalMinutes) {
  var minutes = totalMinutes % 60;
  return Math.floor(totalMinutes / 60) + ':' + (minutes < 10 ? '0' : '') + minutes;
}

// The board starts on "All projects" (every task, to see where the work stands overall).
// < > and the dropdown move through All projects first, then each project one at a time.
// shownProject is -1 for All projects, or the project's place in the projects list.
var shownProject = -1;

function showProject(p) {
  shownProject = Math.min(Math.max(p, -1), projects.length - 1);
  showBoard();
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
      var task = tasks[i];
      if (task.status !== status || (projectName !== null && task.project !== projectName)) {
        continue;
      }
      count = count + 1;
      cardsHtml += `
        <div class="card">
          <div class="card-title">${task.name}</div>
          <div class="card-desc">${task.description}</div>
          <div class="card-meta">
            <span>${task.project}</span>
            <span>${task.user}</span>
            <span>${formatHours(task.planned)} planned, ${formatHours(task.actual)} actual</span>
            <span>Due ${formatDate(task.due)}</span>
          </div>
        </div>`;
    }

    html += `
      <div class="${columnClass}">
        <h3>${status} (${count})</h3>
        ${cardsHtml}
      </div>`;
  }

  return '<div class="board">' + html + '</div>';
}

function showBoard() {
  var options = `<option value="-1"${shownProject === -1 ? ' selected' : ''}>All projects</option>`;
  for (var p = 0; p < projects.length; p++) {
    options += `<option value="${p}"${p === shownProject ? ' selected' : ''}>${projects[p].name}</option>`;
  }

  var nav = `
    <div class="project-nav">
      <button type="button" class="gray small" onclick="showProject(${shownProject - 1})"${shownProject === -1 ? ' disabled' : ''} aria-label="Previous">&lt;</button>
      <select aria-label="Project" onchange="showProject(Number(this.value))">${options}</select>
      <button type="button" class="gray small" onclick="showProject(${shownProject + 1})"${shownProject === projects.length - 1 ? ' disabled' : ''} aria-label="Next">&gt;</button>
    </div>`;

  var title = document.getElementById('boardTitle');

  if (shownProject === -1) {
    title.textContent = 'Active work — all projects';
    document.getElementById('board').innerHTML = nav + makeColumns(null);
    return;
  }

  var project = projects[shownProject];
  title.textContent = 'Active work — ' + project.name;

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
        <div><span class="sub">Project</span><b>${project.name}</b></div>
        <div><span class="sub">Manager</span><b>${project.manager}</b></div>
        <div><span class="sub">Due date</span><b>${formatDate(project.due)}</b></div>
        <div><span class="sub">Status</span><b>${project.status}</b></div>
      </div>
      <div class="bar"><div style="width: ${percent}%"></div></div>
      <small class="sub">${completed} of ${total} tasks completed (${percent}%)</small>
      ${makeColumns(project.name)}
    </div>`;
}


fillManagers();
fillProjectFilters();
showBoard();
showOverdue();

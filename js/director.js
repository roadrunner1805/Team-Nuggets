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

function createProject(event) {
  event.preventDefault();

  var projectName = document.getElementById('npName').value;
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
  completedCell.textContent = '0';

  var deadlineCell = row.insertCell();
  deadlineCell.innerHTML = '<input type="date" value="' + deadline + '" required onchange="updateRate()">';

  var statusCell = row.insertCell();
  statusCell.textContent = 'Not started';

  document.getElementById('npForm').reset();
  toggleNewProject();

  var message = document.getElementById('npDone');
  message.textContent = projectName + ' created.';
  message.hidden = false;

  updateRate();

  searchProjects();
}


// ----- Search box -----

function searchProjects() {
  var searchText = document.getElementById('projSearch').value.toLowerCase();

  var table = document.getElementById('projTable');
  var rowsShown = 0;

  for (var i = 1; i < table.rows.length; i++) {
    var row = table.rows[i];

    var rowText = row.cells[0].textContent + ' ' + row.cells[1].textContent;
    rowText = rowText.toLowerCase();

    if (rowText.indexOf(searchText) === -1) {
      row.hidden = true;
    } else {
      row.hidden = false;
      rowsShown = rowsShown + 1;
    }
  }

  if (rowsShown === 0) {
    document.getElementById('projNone').hidden = false;
  } else {
    document.getElementById('projNone').hidden = true;
  }
}


// ----- Project completion rate -----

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

function updateRate() {
  var table = document.getElementById('projTable');
  var today = getToday();

  var totalProjects = 0;
  var onTimeProjects = 0;

  for (var i = 1; i < table.rows.length; i++) {
    var row = table.rows[i];
    var behind = row.cells[2].textContent;
    var deadline = row.cells[4].querySelector('input').value;
    var status = row.cells[5].textContent;

    totalProjects = totalProjects + 1;

    var deadlinePassed = false;
    if (deadline !== '' && deadline < today && status !== 'Completed') {
      deadlinePassed = true;
    }

    var label = row.cells[4].querySelector('.overdue');
    if (deadlinePassed === true && label === null) {
      row.cells[4].insertAdjacentHTML('beforeend', ' <small class="late overdue">Overdue</small>');
    }
    if (deadlinePassed === false && label !== null) {
      label.remove();
    }

    if (behind === '0' && deadlinePassed === false) {
      onTimeProjects = onTimeProjects + 1;
    }
  }

  var percent = Math.round(onTimeProjects / totalProjects * 100);

  var rate = document.getElementById('projRate');
  rate.innerHTML = percent + '% <span class="sub">' + onTimeProjects + ' of ' + totalProjects + ' on time and in scope</span>';
}


updateRate();

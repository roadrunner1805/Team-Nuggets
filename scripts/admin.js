// Admin UI: account search, creation, status management, password resets, and archive restoration.

// ----- Reset password -----

function resetPassword(button) {
  var cell = button.parentNode;
  cell.dataset.buttonClass = button.className;

  var html = '';
  html = html + '<span class="confirm-reset">Reset?</span> ';
  html = html + '<button class="small" onclick="confirmReset(this)">Yes</button> ';
  html = html + '<button class="gray small" onclick="cancelReset(this)">No</button>';

  cell.innerHTML = html;
}

function cancelReset(button) {
  var cell = button.parentNode;
  cell.innerHTML = '<button type="button" class="' + (cell.dataset.buttonClass || 'gray') + '" onclick="resetPassword(this)">Reset password</button>';
}

function makeTempPassword() {
  var letters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

  var password = '';
  for (var i = 0; i < 10; i++) {
    var randomSpot = Math.floor(Math.random() * letters.length);
    password = password + letters[randomSpot];
  }

  return password;
}

function confirmReset(button) {
  var cell = button.parentNode;

  // The account's row has its email. In "Manage user" the buttons sit in the row under it.
  var row = button.closest('tr');
  if (row.classList.contains('detail-row')) {
    row = row.previousElementSibling;
  }

  var password = makeTempPassword();

  saveToServer('reset_password', { email: row.dataset.email, password: password }).then(function (result) {
    if (result === null) {
      return;
    }
    cell.innerHTML = tempPasswordBox(password);
  });
}

// "Temp Password: [abc123] Copy" with the password in a box that can be copied
function tempPasswordBox(password) {
  return '<span class="temp-password">Temp Password: '
    + '<input type="text" readonly value="' + password + '" aria-label="Temporary password" onclick="this.select()"> '
    + '<button type="button" class="gray small" onclick="copyPassword(this)">Copy</button></span>';
}

function copyPassword(button) {
  var box = button.parentNode.querySelector('input');
  box.select();

  // The older copy command works when the browser blocks the clipboard
  function copyOldWay() {
    button.textContent = document.execCommand('copy') ? 'Copied' : 'Press Ctrl+C';
  }

  if (navigator.clipboard) {
    navigator.clipboard.writeText(box.value).then(function () {
      button.textContent = 'Copied';
    }, copyOldWay);
  } else {
    copyOldWay();
  }
}


// ----- X button on a forgot password request -----

function removeRequest(button) {
  var row = button.closest('tr');

  saveToServer('remove_forgot', { email: row.dataset.email }).then(function (result) {
    if (result === null) {
      return;
    }
    row.remove();
    refreshPage('resetTable');

    var table = document.getElementById('resetTable');
    if (table.rows.length === 1) {
      document.getElementById('resetNone').textContent = 'No reset requests.';
      document.getElementById('resetNone').hidden = false;
    }
  });
}


// ----- "Create account" button -----

function toggleNewUser() {
  var form = document.getElementById('nuForm');
  var button = document.getElementById('nuToggle');

  if (form.hidden === true) {
    form.hidden = false;
    button.textContent = 'Close';
    resetLoginPreview();
  } else {
    form.hidden = true;
    button.textContent = 'Create account';
  }
}


// ----- "Create account" form (saved to the database when the example data is off) -----

var emailDomain = 'nuggets.test';

// First letter of the first name + first 4 letters of the last name, e.g. John Smith -> jsmit
function loginNameFor(firstName, lastName) {
  var first = firstName.toLowerCase().replace(/[^a-z]/g, '');
  var last = lastName.toLowerCase().replace(/[^a-z]/g, '');
  return first.substring(0, 1) + last.substring(0, 4);
}

// The built-in admin's email is never given out, so an "admin" name starts at admin2
var reservedEmails = ['admin@nuggets.test'];

function isEmailTaken(email) {
  if (reservedEmails.indexOf(email) !== -1) {
    return true;
  }

  var rows = document.getElementById('acctTable').rows;
  for (var i = 1; i < rows.length; i++) {
    if (rows[i].dataset.email === email) {
      return true;
    }
  }
  return false;
}

// The email this name would get: add 2, 3, 4... until no one else on the list has it.
// Returns '' when the name has too few letters to make one.
function emailFor(firstName, lastName) {
  var baseName = loginNameFor(firstName, lastName);
  if (baseName.length < 2) {
    return '';
  }

  var email = baseName + '@' + emailDomain;
  var number = 2;
  while (isEmailTaken(email)) {
    email = baseName + number + '@' + emailDomain;
    number = number + 1;
  }
  return email;
}

// ----- Login details shown in the form while typing -----

function showLoginPreview() {
  var firstName = document.getElementById('nuFirst').value.trim();
  var lastName = document.getElementById('nuLast').value.trim();
  var box = document.getElementById('nuEmail');

  var email = emailFor(firstName, lastName);
  if (email === '') {
    box.textContent = firstName === '' && lastName === '' ? 'Type a first and last name' : 'Needs letters (A to Z) in the first and last name';
    box.className = 'sub';
  } else {
    box.textContent = email;
    box.className = '';
  }
}

function newPreviewPassword() {
  document.getElementById('nuPassword').value = makeTempPassword();
  var copyButton = document.querySelector('#nuForm .temp-password button');
  copyButton.textContent = 'Copy';
}

function resetLoginPreview() {
  newPreviewPassword();
  showLoginPreview();
}

function createAccount(event) {
  event.preventDefault();

  var firstName = document.getElementById('nuFirst').value.trim();
  var lastName = document.getElementById('nuLast').value.trim();
  var roleSelect = document.getElementById('nuRole');
  var reportsSelect = document.getElementById('nuReports');
  var role = roleSelect.options[roleSelect.selectedIndex].text;
  var error = document.getElementById('nuError');

  var email = emailFor(firstName, lastName);
  if (email === '') {
    error.textContent = 'The first and last name need letters (A to Z) to make the email address.';
    error.hidden = false;
    return;
  }
  error.hidden = true;

  // The password shown in the form is the one the account gets
  var password = document.getElementById('nuPassword').value || makeTempPassword();
  var name = firstName + ' ' + lastName;
  var managerName = reportsSelect.options[reportsSelect.selectedIndex].text.replace(/ \(.*\)$/, '');

  saveToServer('create_account', {
    first_name: firstName,
    last_name: lastName,
    email: email,
    password: password,
    role_id: Number(roleSelect.value),
    manager_id: reportsSelect.value === 'admin' ? null : Number(reportsSelect.value)
  }).then(function (result) {
    if (result === null) {
      return;
    }

    // Newest accounts go at the top, under the heading
    var table = document.getElementById('acctTable');
    var row = table.insertRow(1);
    row.dataset.role = role;
    row.dataset.userId = result.user_id || '';
    row.dataset.email = email;
    row.dataset.status = 'Active';
    row.dataset.manager = managerName;

    row.insertCell().textContent = name;
    row.insertCell().textContent = role;
    row.insertCell().textContent = email;
    row.insertCell().textContent = 'Active';
    row.insertCell().innerHTML = manageCellHtml();

    document.getElementById('nuForm').reset();
    toggleNewUser();

    var message = document.getElementById('nuDone');
    message.innerHTML = 'Account created for ' + safeText(name) + '.<br>'
      + 'Email <code>' + email + '</code><br>' + tempPasswordBox(password);
    message.hidden = false;

    document.getElementById('acctSearch').value = '';
    document.getElementById('acctRole').value = '';
    searchTable('acct');
  });
}

function safeText(text) {
  var div = document.createElement('div');
  div.textContent = text;
  return div.innerHTML;
}


// ----- Search boxes -----

function searchTable(name) {
  var searchText = document.getElementById(name + 'Search').value.toLowerCase();

  var roleFilter = document.getElementById(name + 'Role');
  var table = document.getElementById(name + 'Table');
  var rowsShown = 0;

  for (var i = 1; i < table.rows.length; i++) {
    var row = table.rows[i];

    var rowText = '';
    for (var c = 0; c < row.cells.length - 1; c++) {
      rowText = rowText + row.cells[c].textContent + ' ';
    }
    rowText = rowText.toLowerCase();

    // The accounts table also has a role dropdown
    var roleMatches = roleFilter === null || roleFilter.value === '' || row.dataset.role === roleFilter.value;

    if (rowText.indexOf(searchText) === -1 || roleMatches === false) {
      row.dataset.match = 'no';
    } else {
      row.dataset.match = 'yes';
      rowsShown = rowsShown + 1;
    }
  }

  showPage(name + 'Table', 1);

  if (rowsShown === 0) {
    document.getElementById(name + 'None').hidden = false;
  } else {
    document.getElementById(name + 'None').hidden = true;
  }
}


// ----- Restore (Archive and recovery) -----

// "Restore" asks "Restore?" with Yes / No first
function askRestore(button) {
  var cell = button.parentNode;

  var html = '';
  html = html + '<span class="confirm-reset">Restore?</span> ';
  html = html + '<button type="button" class="small" onclick="restoreItem(this)">Yes</button> ';
  html = html + '<button type="button" class="gray small" onclick="cancelRestore(this)">No</button>';

  cell.innerHTML = html;
}

function cancelRestore(button) {
  var cell = button.parentNode;
  cell.innerHTML = '<button type="button" class="gray" onclick="askRestore(this)">Restore</button>';
}

function restoreItem(button) {
  var cell = button.parentNode;
  var row = cell.parentNode;

  var itemName = row.cells[0].textContent;

  saveToServer('restore_task', { task_id: Number(row.dataset.taskId) }).then(function (result) {
    if (result === null) {
      return;
    }
    row.remove();

    var message = document.getElementById('archiveDone');
    message.textContent = itemName + ' restored to Not Started.';
    message.hidden = false;

    refreshPage('archiveTable');

    var table = document.getElementById('archiveTable');
    if (table.rows.length === 1) {
      document.getElementById('archiveNone').hidden = false;
    }
  });
}


// ----- "Manage user" button -----
// Opens a row under the account with its details and the controls, so the columns stay put.
// "Save" saves the account status.

var accountStatuses = ['Active', 'Inactive', 'Locked'];

function manageCellHtml(note) {
  var html = '<button type="button" class="gray" onclick="openManageUser(this)">Manage user</button>';
  if (note) {
    html = html + ' <span class="done-msg">' + note + '</span>';
  }
  return html;
}

function openManageUser(button) {
  var row = button.closest('tr');
  var table = row.closest('table');

  // Clicking again closes it. Only one account is open at a time.
  var isOpen = row.nextElementSibling !== null && row.nextElementSibling.classList.contains('detail-row');
  var openRows = table.querySelectorAll('tr.detail-row');
  for (var d = 0; d < openRows.length; d++) {
    openRows[d].remove();
  }
  if (isOpen) {
    return;
  }

  var options = '';
  for (var i = 0; i < accountStatuses.length; i++) {
    var selected = accountStatuses[i] === row.dataset.status ? ' selected' : '';
    options = options + '<option' + selected + '>' + accountStatuses[i] + '</option>';
  }

  var detail = document.createElement('tr');
  detail.className = 'detail-row';
  detail.innerHTML = '<td colspan="' + row.cells.length + '"><div class="manage-panel">'
    + '<div class="project-info">'
    + '<div><span class="sub">Name</span><b>' + safeText(row.cells[0].textContent) + '</b></div>'
    + '<div><span class="sub">Email</span><b>' + safeText(row.dataset.email) + '</b></div>'
    + '<div><span class="sub">Role</span><b>' + safeText(row.dataset.role) + '</b></div>'
    + '<div><span class="sub">Reports to</span><b>' + safeText(row.dataset.manager || '—') + '</b></div>'
    + '</div>'
    + '<div class="manage-cell">'
    + '<label>Account status <select class="manage-status">' + options + '</select></label> '
    + '<span><button type="button" class="gray small" onclick="resetPassword(this)">Reset password</button></span> '
    + '<button type="button" class="small" onclick="saveStatus(this)">Save</button> '
    + '<button type="button" class="gray small" onclick="closeManageUser(this)">Cancel</button>'
    + '</div>'
    + '</div></td>';
  row.after(detail);
}

function saveStatus(button) {
  var detail = button.closest('tr');
  var row = detail.previousElementSibling;
  var status = detail.querySelector('.manage-status').value;

  saveToServer('set_account_status', { user_id: Number(row.dataset.userId), status: status }).then(function (result) {
    if (result === null) {
      return;
    }
    row.dataset.status = status;
    row.cells[3].textContent = status;
    row.cells[4].innerHTML = manageCellHtml('Saved');
    detail.remove();
  });
}

function closeManageUser(button) {
  button.closest('tr').remove();
}


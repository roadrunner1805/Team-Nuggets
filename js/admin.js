// ----- Reset password -----

function resetPassword(button) {
  var cell = button.parentNode;

  var html = '';
  html = html + '<span class="confirm-reset">Reset?</span> ';
  html = html + '<button class="small" onclick="confirmReset(this)">Yes</button> ';
  html = html + '<button class="gray small" onclick="cancelReset(this)">No</button>';

  cell.innerHTML = html;
}

function cancelReset(button) {
  var cell = button.parentNode;
  cell.innerHTML = '<button class="gray" onclick="resetPassword(this)">Reset password</button>';
}

function confirmReset(button) {
  var cell = button.parentNode;

  var letters = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';

  var password = '';
  for (var i = 0; i < 10; i++) {
    var randomSpot = Math.floor(Math.random() * letters.length);
    password = password + letters[randomSpot];
  }

  cell.innerHTML = '<span class="done-msg">Temp password<br><code>' + password + '</code></span>';
}


// ----- Create account -----

function createAccount(event) {
  event.preventDefault();

  var firstName = document.getElementById('nuFirst').value;
  var lastName = document.getElementById('nuLast').value;
  var name = firstName + ' ' + lastName;
  var role = document.getElementById('nuRole').value;

  if (role === 'Level 1 Manager') {
    role = 'Lvl 1 Manager';
  }

  var table = document.getElementById('acctTable');
  var row = table.insertRow();

  var nameCell = row.insertCell();
  nameCell.textContent = name;

  var roleCell = row.insertCell();
  roleCell.textContent = role;

  var buttonCell = row.insertCell();
  buttonCell.innerHTML = '<button class="gray" onclick="resetPassword(this)">Reset password</button>';

  document.getElementById('nuForm').reset();

  var message = document.getElementById('nuDone');
  message.textContent = 'Account created for ' + name + '.';
  message.hidden = false;

  searchTable('acct');
}


// ----- Search boxes -----

function searchTable(name) {
  var searchText = document.getElementById(name + 'Search').value.toLowerCase();

  var table = document.getElementById(name + 'Table');
  var rowsShown = 0;

  for (var i = 1; i < table.rows.length; i++) {
    var row = table.rows[i];

    var rowText = '';
    for (var c = 0; c < row.cells.length - 1; c++) {
      rowText = rowText + row.cells[c].textContent + ' ';
    }
    rowText = rowText.toLowerCase();

    if (rowText.indexOf(searchText) === -1) {
      row.hidden = true;
    } else {
      row.hidden = false;
      rowsShown = rowsShown + 1;
    }
  }

  if (rowsShown === 0) {
    document.getElementById(name + 'None').hidden = false;
  } else {
    document.getElementById(name + 'None').hidden = true;
  }
}


// ----- Restore (Archive and recovery) -----

function restoreItem(button) {
  var cell = button.parentNode;
  var row = cell.parentNode;

  var itemName = row.cells[0].textContent;

  row.remove();

  var message = document.getElementById('archiveDone');
  message.textContent = itemName + ' restored.';
  message.hidden = false;

  var table = document.getElementById('archiveTable');
  if (table.rows.length === 1) {
    document.getElementById('archiveNone').hidden = false;
  }
}

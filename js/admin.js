// Ask in the row itself, then swap the button for a temporary password
var RESET_BUTTON = '<button class="gray" onclick="resetPassword(this)">Reset password</button>';

function resetPassword(btn) {
  btn.parentNode.innerHTML =
    '<span class="confirm-reset">Reset?</span> ' +
    '<button class="small" onclick="confirmReset(this)">Yes</button> ' +
    '<button class="gray small" onclick="cancelReset(this)">No</button>';
}

function cancelReset(btn) {
  btn.parentNode.innerHTML = RESET_BUTTON;
}

function confirmReset(btn) {
  var chars = 'ABCDEFGHJKLMNPQRSTUVWXYZabcdefghjkmnpqrstuvwxyz23456789';
  var bytes = crypto.getRandomValues(new Uint8Array(10));
  var temp = '';
  bytes.forEach(function (b) { temp += chars[b % chars.length]; });

  btn.parentNode.innerHTML = '<span class="temp-pw">Temp password<br><code>' + temp + '</code></span>';
}

var reportsTo = {
  user: ['Kyle Hardee (Lvl 1 Manager)', 'Jaedon Ruiz (Lvl 1 Manager)'],
  manager: ['Braeden Goodwin (Director)'],
  director: []
};
function updateReportsTo() {
  var options = reportsTo[document.getElementById('nuRole').value];
  var select = document.getElementById('nuReports');
  select.innerHTML = '';
  select.add(new Option('Select a manager', ''));
  options.forEach(function (name) { select.add(new Option(name)); });
  document.getElementById('nuReportsWrap').style.display = options.length ? '' : 'none';
}
// Email: first.last@example.test
// Username: 1st letter of first name + first 6 of last name (7 chars max),
// then a number from character 8 on if that username is already taken
function makeUsername(first, last) {
  var base = first.charAt(0) + last.slice(0, 6);
  var taken = [];
  document.querySelectorAll('#acctTable tbody tr').forEach(function (row) {
    taken.push(row.cells[0].textContent.trim());
  });
  var name = base, n = 1;
  while (taken.indexOf(name) !== -1) name = base + n++;
  return name;
}
function updateLogin() {
  var clean = function (s) { return s.toLowerCase().replace(/[^a-z]/g, ''); };
  var first = clean(document.getElementById('nuFirst').value);
  var last = clean(document.getElementById('nuLast').value);
  var ready = first && last;
  document.getElementById('nuEmail').value = ready ? first + '.' + last + '@example.test' : '';
  document.getElementById('nuUsername').value = ready ? makeUsername(first, last) : '';
}
// Matches the search text against each row's username and email columns.
// id is the prefix shared by the table's elements: acct or reset
function filterTable(id) {
  var q = document.getElementById(id + 'Search').value.trim().toLowerCase();
  var shown = 0;
  document.querySelectorAll('#' + id + 'Table tbody tr').forEach(function (row) {
    var text = (row.cells[0].textContent + ' ' + row.cells[1].textContent).toLowerCase();
    var match = text.indexOf(q) !== -1;
    row.style.display = match ? '' : 'none';
    if (match) shown++;
  });
  document.getElementById(id + 'None').style.display = shown ? 'none' : '';
}

// Cap a list at 5 rows; anything past that scrolls
function sizeTable(id) {
  var table = document.getElementById(id + 'Table');
  var row = table.querySelector('tbody tr');
  if (!row) return;
  document.getElementById(id + 'Wrap').style.maxHeight =
    (table.tHead.offsetHeight + row.offsetHeight * 5) + 'px';
}

updateReportsTo();
sizeTable('acct');
sizeTable('reset');

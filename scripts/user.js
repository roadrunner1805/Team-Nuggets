// ----- Which moves need approval -----

function isFreeMove(fromStatus, toStatus) {
  var fromIsFree = false;
  if (fromStatus === 'Not Started' || fromStatus === 'WIP') {
    fromIsFree = true;
  }

  var toIsFree = false;
  if (toStatus === 'Not Started' || toStatus === 'WIP') {
    toIsFree = true;
  }

  if (fromIsFree === true && toIsFree === true) {
    return true;
  } else {
    return false;
  }
}


// ----- Showing or hiding the yellow note -----

function showNote(card, text) {
  var note = card.querySelector('.pending-note');
  note.textContent = text;
  note.hidden = false;
  card.classList.add('pending');
}

function hideNote(card) {
  var note = card.querySelector('.pending-note');
  note.textContent = '';
  note.hidden = true;
  card.classList.remove('pending');
}


// ----- Actual hours -----

function getActualMinutes(card) {
  var hours = Number(card.querySelector('.act-hrs').value);
  var minutes = Number(card.querySelector('.act-mins').value);
  return hours * 60 + minutes;
}

function formatHours(totalMinutes) {
  var hours = Math.floor(totalMinutes / 60);
  var minutes = totalMinutes % 60;

  if (minutes < 10) {
    return hours + ':0' + minutes;
  } else {
    return hours + ':' + minutes;
  }
}


// ----- "Submit" button -----

function submitUpdate(button) {
  var card = button.closest('.card');
  var error = card.querySelector('.hours-error');
  var actualMinutes = getActualMinutes(card);

  if (card.dataset.requested !== '' && actualMinutes === 0) {
    error.hidden = false;
    card.querySelector('.act-hrs').focus();
    return;
  }
  error.hidden = true;

  var hoursText = card.querySelector('.hours-text');
  var planned = hoursText.textContent.split(',')[0];
  hoursText.textContent = planned + ', ' + formatHours(actualMinutes) + ' actual';

  if (card.dataset.requested !== '') {
    showNote(card, 'Waiting for approval');
  }

  card.querySelector('details').open = false;
}


// ----- Putting my tasks on the board (from ex_database/data.js) -----

function formatDate(date) {
  var monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
  var parts = date.split('-');
  return monthNames[Number(parts[1]) - 1] + ' ' + Number(parts[2]);
}

function showMyTasks() {
  var todayText = dateFromToday(0);

  // Use the signed-in person if they have sample tasks
  var signedIn = document.querySelector('.board').dataset.user;
  for (var t = 0; t < tasks.length; t++) {
    if (tasks[t].user === signedIn) {
      currentUser = signedIn;
      break;
    }
  }

  for (var i = 0; i < tasks.length; i++) {
    var task = tasks[i];
    if (task.user !== currentUser) {
      continue;
    }

    var label = '';
    var closed = task.status === 'Completed' || task.status === 'Archive' || task.status === 'Suspended';
    if (closed === false && task.due < todayText) {
      label = ' <small class="late">Overdue</small>';
    }

    document.getElementById(task.status).insertAdjacentHTML('beforeend', `
      <div class="card" data-status="${task.status}">
        <div class="card-title">${task.name}</div>
        <div class="card-desc">${task.description}</div>
        <div class="card-meta">
          <span>${task.project}</span>
          <span class="hours-text">${formatHours(task.planned)} planned, ${formatHours(task.actual)} actual</span>
          <span>Due ${formatDate(task.due)}${label}</span>
        </div>
        <small class="pending-note" hidden></small>
        <details>
          <summary class="btn gray small">Update</summary>
          <div class="card-edit">
            <label>Actual hours <span class="req">*</span></label>
            <div class="hours"><input type="number" class="act-hrs" min="0" value="${Math.floor(task.actual / 60)}"> : <select class="act-mins">${minuteOptions(task.actual % 60)}</select></div>
            <label>Status note</label>
            <textarea placeholder="What did you get done, what's left, and is anything blocking you?"></textarea>
            <p class="late hours-error" hidden>Enter your actual hours before submitting.</p>
            <button class="small" onclick="submitUpdate(this)">Submit</button>
          </div>
        </details>
      </div>`);
  }
}

function minuteOptions(selected) {
  var html = '';
  var choices = [0, 15, 30, 45];
  for (var m = 0; m < choices.length; m++) {
    var text = choices[m] === 0 ? '00' : String(choices[m]);
    html += `<option value="${choices[m]}"${choices[m] === selected ? ' selected' : ''}>${text}</option>`;
  }
  return html;
}

showMyTasks();


// ----- Dragging cards on the board -----

var draggedCard = null;

function dropCard(card, column) {
  var newStatus = column.id;
  var currentStatus = card.dataset.status;

  column.appendChild(card);
  card.querySelector('.hours-error').hidden = true;

  if (newStatus === currentStatus) {
    card.dataset.requested = '';
    hideNote(card);
  } else if (isFreeMove(currentStatus, newStatus)) {
    card.dataset.status = newStatus;
    card.dataset.requested = '';
    hideNote(card);
  } else {
    card.dataset.requested = newStatus;
    showNote(card, 'Moving to ' + newStatus + '. Enter your actual hours and submit.');
    card.querySelector('details').open = true;
    card.querySelector('.act-hrs').focus();
  }
}

var cards = document.querySelectorAll('.board .card');
for (var i = 0; i < cards.length; i++) {
  var card = cards[i];
  card.draggable = true;
  card.dataset.requested = '';

  card.addEventListener('dragstart', function (event) {
    var tag = event.target.tagName;
    if (tag === 'INPUT' || tag === 'SELECT' || tag === 'TEXTAREA') {
      event.preventDefault();
      return;
    }
    draggedCard = event.currentTarget;
    draggedCard.classList.add('dragging');
  });

  card.addEventListener('dragend', function (event) {
    event.currentTarget.classList.remove('dragging');
    draggedCard = null;
  });
}

var columns = document.querySelectorAll('.board .col');
for (var j = 0; j < columns.length; j++) {
  var column = columns[j];

  column.addEventListener('dragover', function (event) {
    if (draggedCard === null) {
      return;
    }
    event.preventDefault();
    event.currentTarget.classList.add('drag-over');
  });

  column.addEventListener('dragleave', function (event) {
    event.currentTarget.classList.remove('drag-over');
  });

  column.addEventListener('drop', function (event) {
    event.preventDefault();
    event.currentTarget.classList.remove('drag-over');
    if (draggedCard !== null) {
      dropCard(draggedCard, event.currentTarget);
    }
  });
}

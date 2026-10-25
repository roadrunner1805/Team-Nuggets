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

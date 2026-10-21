// Drag a card to another column to request that status. The card stays
// marked as pending until the manager approves the change.
var dragged = null;

function setRequested(card, status) {
  var pending = status !== card.dataset.status;
  card.classList.toggle('pending', pending);
  var note = card.querySelector('.pending-note');
  note.hidden = !pending;
  note.textContent = pending ? 'Moving to ' + status + '. Open Update and submit for approval.' : '';
  card.querySelector('select.status').value = status;
  markHoursRequired(card);
}

// Completed needs actual hours, so open the update form and point at the field
function markHoursRequired(card) {
  var completing = card.querySelector('select.status').value === 'Completed';
  card.querySelector('.hours-req').hidden = !completing;
  card.querySelector('.hours').classList.toggle('needs-hours', completing);
  if (!completing) card.querySelector('.hours-error').hidden = true;
  if (completing) {
    card.querySelector('details').open = true;
    card.querySelector('.act-hrs').focus();
  }
}

function submitUpdate(card) {
  var mins = Number(card.querySelector('.act-hrs').value) * 60 + Number(card.querySelector('.act-mins').value);
  var missing = card.querySelector('select.status').value === 'Completed' && !(mins > 0);
  card.querySelector('.hours-error').hidden = !missing;
  if (missing) { card.querySelector('.act-hrs').focus(); return; }

  // Sent: the card keeps its outline until the manager approves
  var note = card.querySelector('.pending-note');
  note.textContent = 'Waiting for approval';
  note.hidden = false;
  card.classList.add('pending');
  card.querySelector('details').open = false;
}

document.querySelectorAll('.board .card').forEach(function (card) {
  card.addEventListener('dragstart', function (e) {
    // Let people select text inside the update form instead of dragging
    if (e.target.closest && e.target.closest('input, textarea, select')) { e.preventDefault(); return; }
    dragged = card;
    card.classList.add('dragging');
    e.dataTransfer.effectAllowed = 'move';
  });
  card.addEventListener('dragend', function () {
    card.classList.remove('dragging');
    dragged = null;
  });
});

document.querySelectorAll('.board .col').forEach(function (col) {
  col.addEventListener('dragover', function (e) {
    if (!dragged) return;
    e.preventDefault();
    col.classList.add('drag-over');
  });
  col.addEventListener('dragleave', function (e) {
    if (!col.contains(e.relatedTarget)) col.classList.remove('drag-over');
  });
  col.addEventListener('drop', function (e) {
    e.preventDefault();
    col.classList.remove('drag-over');
    if (!dragged || dragged.parentNode === col) return;
    col.appendChild(dragged);
    setRequested(dragged, col.id);
  });
});

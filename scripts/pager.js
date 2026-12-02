// Shared table pagination: limits visible rows and provides previous/next page controls.

// ----- Pages of 5 rows -----
// A table with class "paged" shows 5 rows at a time, with < Page 1 of 2 > under it (shown even with one page).
// Search boxes mark the rows they filter out with data-match="no", then call showPage(tableId, 1).
// Heading rows (with <th>) and rows in <tfoot>, like a totals row, always show.
// A row with class "sub-row" belongs to the row above it: it isn't counted and shows when that row does.

var pageSize = 5;

function showPage(tableId, page) {
  var table = document.getElementById(tableId);

  // Close any open "Manage user" row first, since it belongs to a row that may be hidden
  var detailRows = table.querySelectorAll('tr.detail-row');
  for (var d = 0; d < detailRows.length; d++) {
    detailRows[d].remove();
  }

  // The rows the search boxes left in
  var rows = [];
  for (var i = 0; i < table.rows.length; i++) {
    var row = table.rows[i];
    if (row.querySelector('th') !== null || row.parentNode.tagName === 'TFOOT' || row.classList.contains('sub-row')) {
      continue;
    }
    if (row.dataset.match === 'no') {
      row.hidden = true;
    } else {
      rows.push(row);
    }
  }

  var pageCount = Math.max(1, Math.ceil(rows.length / pageSize));
  if (page > pageCount) {
    page = pageCount;
  }
  if (page < 1) {
    page = 1;
  }

  for (var r = 0; r < rows.length; r++) {
    rows[r].hidden = r < (page - 1) * pageSize || r >= page * pageSize;
  }

  var subRows = table.querySelectorAll('tr.sub-row');
  for (var s = 0; s < subRows.length; s++) {
    subRows[s].hidden = subRows[s].previousElementSibling.hidden;
  }

  table.dataset.page = page;

  var pager = document.getElementById(tableId + 'Pages');
  if (pager === null) {
    pager = document.createElement('div');
    pager.id = tableId + 'Pages';
    pager.className = 'pager';
    table.after(pager);
  }

  pager.hidden = false;
  pager.innerHTML = `
    <button type="button" class="gray small" onclick="showPage('${tableId}', ${page - 1})"${page === 1 ? ' disabled' : ''} aria-label="Previous page">&lt;</button>
    <span class="sub">Page ${page} of ${pageCount}</span>
    <button type="button" class="gray small" onclick="showPage('${tableId}', ${page + 1})"${page === pageCount ? ' disabled' : ''} aria-label="Next page">&gt;</button>`;
}

// Stay on the same page after a row is added or removed
function refreshPage(tableId) {
  var table = document.getElementById(tableId);
  showPage(tableId, Number(table.dataset.page || 1));
}

var pagedTables = document.querySelectorAll('table.paged');
for (var p = 0; p < pagedTables.length; p++) {
  showPage(pagedTables[p].id, 1);
}

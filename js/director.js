function toggleNewProject() {
  var form = document.getElementById('npForm');
  form.hidden = !form.hidden;
  document.getElementById('npToggle').textContent = form.hidden ? '+ New project' : 'Close';
}

function toggleProject(row) {
  var detail = row.nextElementSibling;
  detail.hidden = !detail.hidden;
  row.cells[0].innerHTML = row.cells[0].innerHTML.replace(detail.hidden ? '▾' : '▸', detail.hidden ? '▸' : '▾');
}

// Search by project name or manager, then show PER_PAGE matches at a time
var PER_PAGE = 5;
var projPage = 1;
function showProjects(page) {
  var q = document.getElementById('projSearch').value.trim().toLowerCase();
  var matches = [];
  document.querySelectorAll('#projTable .project-row').forEach(function (row) {
    var text = (row.cells[0].textContent + ' ' + row.cells[1].textContent).toLowerCase();
    row.hidden = true;
    if (text.indexOf(q) !== -1) matches.push(row);
    else if (!row.nextElementSibling.hidden) toggleProject(row);
  });

  var pages = Math.max(1, Math.ceil(matches.length / PER_PAGE));
  projPage = Math.min(Math.max(page, 1), pages);
  matches.forEach(function (row, i) {
    var onPage = Math.floor(i / PER_PAGE) + 1 === projPage;
    row.hidden = !onPage;
    if (!onPage && !row.nextElementSibling.hidden) toggleProject(row);
  });

  document.getElementById('projNone').style.display = matches.length ? 'none' : '';
  document.getElementById('projPageInfo').textContent = 'Page ' + projPage + ' of ' + pages;
  document.getElementById('projPrev').disabled = projPage === 1;
  document.getElementById('projNext').disabled = projPage === pages;
}
showProjects(1);

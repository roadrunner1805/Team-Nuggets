// AI Blocker Radar UI: currently provides placeholder project analysis and acceptance controls.

// AI Blocker Radar: "What's holding this project back, and what should we do next?"

function fillRadarProjects() {
  var select = document.getElementById('radarProject');
  for (var p = 0; p < projects.length; p++) {
    select.insertAdjacentHTML('beforeend', '<option value="' + p + '">' + esc(projects[p].name) + '</option>');
  }
}

function analyzeProject() {
  var box = document.getElementById('radarResults');
  var project = projects[Number(document.getElementById('radarProject').value)];

  if (project === undefined) {
    box.innerHTML = '<p class="sub">There are no projects to analyze.</p>';
    return;
  }

  // TODO: send the project's task descriptions, comments, statuses and dependencies to Ollama
  // and show the three most actionable findings it returns.
  var html = '';
  for (var n = 1; n <= 3; n++) {
    html += makePlaceholderFinding(n, project.name);
  }
  box.innerHTML = '<ol class="findings">' + html + '</ol>';
}

function makePlaceholderFinding(n, projectName) {
  return `
    <li class="finding">
      <p><b class="placeholder">[Finding ${n} title: what in ${esc(projectName)} needs attention]</b>
        <span class="placeholder">[One sentence on why, e.g. it is pending on an approval and other work depends on it]</span></p>
      <div class="radar-line"><span class="radar-label">Hidden blocker</span>
        <div class="placeholder">[What someone wrote in a comment or description compared with what the task's status says, e.g. “waiting for workflow approval” while the task still says In Progress]</div>
      </div>
      <div class="radar-line"><span class="radar-label">Impact</span>
        <div class="placeholder">[The upcoming tasks that depend on this work, with who has them and when they are due]</div>
      </div>
      <div class="radar-line"><span class="radar-label">Suggested action</span>
        <div><span class="action-tag">[Resolve a decision / Clarify ownership / Create follow-up task]</span>
          <span class="placeholder radar-action">[The next step to take, e.g. assign an approver and request a decision date]</span></div>
      </div>
      <details class="evidence">
        <summary>View supporting task and comment.</summary>
        <div class="evidence-box placeholder">
          <div><span class="sub">Task</span>[Task name]</div>
          <div><span class="sub">Assigned to</span>[Person]</div>
          <div><span class="sub">Status</span>[Status]</div>
          <div><span class="sub">Due</span>[Due date]</div>
          <p>[The comment or description the finding is based on] — [Who wrote it]</p>
        </div>
      </details>
      <div class="finding-actions">
        <button type="button" class="small" onclick="acceptFinding(this)">Accept</button>
        <button type="button" class="gray small" onclick="editFinding(this)">Edit</button>
      </div>
    </li>`;
}

function acceptFinding(button) {
  button.closest('.finding-actions').innerHTML = '<span class="done-msg">Accepted</span>';
}

// Edit swaps the buttons for a box holding the suggested action
function editFinding(button) {
  var finding = button.closest('.finding');
  var action = finding.querySelector('.radar-action').textContent;
  button.closest('.finding-actions').innerHTML = `
    <textarea class="reason">${esc(action)}</textarea>
    <p class="late reason-error" hidden>Enter an action.</p>
    <button type="button" class="small" onclick="saveFinding(this)">Save and accept</button>
    <button type="button" class="gray small" onclick="analyzeProject()">Cancel</button>`;
  finding.querySelector('textarea').focus();
}

function saveFinding(button) {
  var finding = button.closest('.finding');
  var action = finding.querySelector('textarea').value.trim();
  if (action === '') {
    finding.querySelector('.reason-error').hidden = false;
    return;
  }
  var actionText = finding.querySelector('.radar-action');
  actionText.textContent = action;
  actionText.classList.remove('placeholder');
  acceptFinding(button);
}

fillRadarProjects();

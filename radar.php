<?php
// AI Blocker Radar panel: provides project selection and placeholder analysis markup shared by managers and directors.
// AI Blocker Radar panel, shared by ManagerMenu.php and DirectorMenu.php. scripts/radar.js fills it. ?>
  <div class="panel">
    <div class="panel-head">
      <h2>AI Blocker Radar</h2>
      <div class="panel-tools">
        <select id="radarProject" aria-label="Project to analyze"></select>
        <button type="button" onclick="analyzeProject()">Analyze project</button>
      </div>
    </div>
    <p class="radar-question">What’s holding this project back, and what should we do next?</p>
    <p class="sub">Reads task descriptions, comments, statuses and dependencies to find hidden blockers, explain the impact, and suggest a next action you can accept or edit.</p>
    <div id="radarResults"></div>
  </div>

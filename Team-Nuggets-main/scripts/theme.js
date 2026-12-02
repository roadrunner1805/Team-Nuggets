// Shared theme controller: toggles and restores the application's light/dark display mode.

// ----- Dark mode -----
// Loaded in the <head> of every page so the saved theme is applied before the page draws.

if (localStorage.getItem('theme') === 'dark') {
  document.documentElement.classList.add('dark');
}

function toggleDark() {
  var on = document.documentElement.classList.toggle('dark');
  localStorage.setItem('theme', on ? 'dark' : 'light');
}

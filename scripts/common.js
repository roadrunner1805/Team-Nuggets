// Shared JavaScript globals for database-loaded project and task pages.

var today = new Date();
today.setHours(0, 0, 0, 0);

function dateFromToday(days) {
  var date = new Date(today);
  date.setDate(date.getDate() + days);

  var year = date.getFullYear();
  var month = date.getMonth() + 1;
  var day = date.getDate();

  if (month < 10) month = '0' + month;
  if (day < 10) day = '0' + day;

  return year + '-' + month + '-' + day;
}

var statuses = ['Not Started', 'WIP', 'Completed', 'Archive', 'Suspended'];

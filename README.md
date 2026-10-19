# Team-Nuggets
This is the repository for INFS 4050. We are developing a project management application for Oracle. We will be applying Agile methods along with the technical skills we have developed over the past three years as Information Systems students.


# Notes / Log:
- Sep 29, Pushed Prototype 1 to GitHub, html and css with hard coded information. P2 plans on changing to .php and possibly incorporating backend. And work on making some of the code dynamic.

- Oct 1, 2026
Converted the HTML into their approipate php. Made cards have a toggle for status and it will go to their appropiate column. Added their name to the nav.

- Oct 2, 2026
Added a planned v actual hrs. And a role name next to their name.
Added a Project completion rate on the Director page.

- Oct 3, 2026
Added deadlines: managers set task deadlines, directors set project deadlines. On-time rate and delays/bottlenecks panel on Manager and Director pages.
Added Dark Mode Toggle in navbar

- Oct 6, 2026
Added a Time to Resolution panel on the Manager page: average time to resolve logged issues, bugs, and blockers.
Added a Forgot Password button on the login page (first name, last name, email) and a Forgot Password Resets section on the Admin page.

- Oct 19, 2026
Fixed quick login: connection.inc now connects to the capstone_pm database (MAMP port 8889) instead of the old Project_Core database. To set up the database, import 00_full_database.sql as the MySQL root user. Fixed some foreign keys in 00_full_database.sql (ON UPDATE RESTRICT instead of CASCADE) so the file imports on MySQL 8.
Feedback from the team meeting:
  - Admin: "Reports to" on the new user form now depends on the role (users report to managers, managers report to directors, directors have no "Reports to").
  - Director: Projects table has a Completion % column, and clicking a project shows what is done and what is next. The card board is replaced with counts of projects that are Not Started, WIP and Completed. The overall completion rate stays at the top.
  - Manager: "Tasks on time" is now Task completion rate. Added a Task list card. Time to resolution is labelled as a KPI. Removed the Status dropdown from the board's edit form.
  - User: Added an On Hold status (also added to the database). Status changes still go to the manager for approval.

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

- Oct 25, 2026
Made all the buttons work. Nothing is saved yet, so reloading the page resets it.
  - Admin: Create account, Reset password and Restore.
  - Director: New project adds a row and updates the completion rate. Changing a deadline also updates it (a project whose deadline has passed is not on time and shows "Overdue").
  - Manager: Create task, Edit, Delete, Approve and Send back update the whole page.
  - User: Drag cards to change their status. Moving between Not Started and WIP happens right away. Moving anywhere else opens Update, and actual hours must be entered before it goes to the manager for approval.
  - Added search boxes back: All accounts (name or role), Forgot password resets (name or email) and Projects (project or manager).
  - Add a new user now has separate First name and Last name. Related fields sit side by side (First | Last name, Email | Temporary password, Role | Reports to), and First | Last name on Forgot password too. Role and Reports to are required and start on "Select".
  - Pages always load the latest style.css.
  - All due dates are required. Overdue is checked against today's date on the viewer's computer, and a task or project is overdue the day after its deadline.
  - Each page's JavaScript is in scripts/.

- Nov 7, 2026
Merged in Jaedon's changes while keeping the original layout.
  - All pages
    - Tables show 5 rows at a time with < Page 1 of X > under them, shown even when there's only one page.
    - All example data is in one folder, ex_database/. The first setting in ex_database/data.js turns it on or off:
      - var useExampleData = true; every page (sign in, Quick Test logins, Forgot password, Admin, Director, Manager, User) uses the example data. MySQL isn't needed.
      - var useExampleData = false; no example data is used, and the Quick Test logins are hidden (and won't work). Pages use the real database, and its login is kept on the server outside the GitHub folder, in nuggets_data/connection.inc next to this project folder (that file sets $mysqli = mysqli_connect(...)). If the file isn't there, pages show no data and sign-in says the database isn't connected. The boards, approval queue and team lists stay empty until they're connected to the database.
      - connection.inc in this folder no longer has a database login; it only loads nuggets_data/connection.inc.
    - The example data is JavaScript (data.js), and the PHP pages read the same file through ex_database/example_data.php, so both always match. data.js is the only place with example data: 16 accounts, 7 projects, 25 tasks, approval requests, issues and archive records, enough that every table has more than 5 rows.
    - Dark mode is in scripts/theme.js and paging is in scripts/pager.js. No page has inline script blocks.
  - Admin
    - Built-in admin account that always works, whether the example data is on or off and even with no database: sign in as admin@nuggets.test (ask the team for the password). It opens the Admin page. Only the password's hash is stored, in handler.php.
    - All accounts shows Name | Role | Email | Status, newest accounts first, with a Role filter and a search box (name, role or email).
    - Create account (button right of the search) asks for first name, last name, role and Reports to (required). The four roles (User, Manager, Director, System Admin) and the Role filter are always there, even with no data. Reports to always has Admin, then any active Managers and Directors. The email and temp password are made automatically: first letter of the first name + first 4 letters of the last name @nuggets.test, adding 2, 3... if taken (John Doe = jdoe@nuggets.test, Jane Doe = jdoe2@nuggets.test). admin@nuggets.test is never given out, so a name that would make it starts at admin2@nuggets.test. There are no usernames.
    - Manage user opens a row under the account with its name, email, role and Reports to, plus Account status, Reset password, Save and Cancel. Columns don't move.
    - Temp passwords show as "Temp Password:" in a box with a Copy button.
    - Forgot password resets lists accounts that asked for a reset, with an X to remove a request.
    - Restore in Archive and recovery asks "Restore?" Yes / No first.
  - Director
    - Project completion rate and Milestones on time (with early warnings) side by side, worked out from the database.
    - Projects: Project Name | Manager | Behind | Tasks completed (progress bar) | Deadline | Status | Edit, all columns the same width. Manager and Status dropdowns plus a search box filter it.
    - Edit opens a row under the project to change its name, manager, deadline and status. Deadlines can only be changed there. Overdue projects get a light red row.
    - A project can't be named "All Projects".
    - Active work starts on All projects; < > and the dropdown step through each project after it, showing its manager, due date, status and a progress bar.
  - Manager
    - Order: Tasks on time, Approval queue, Delays and bottlenecks, Time to resolution, Weekly status, My team, Projects, Project board. Dates show the year.
    - Approval queue shows the user's note on a row below each request with Approve and Deny. Deny asks for a reason.
    - Delays and bottlenecks lists open tasks that are overdue, due within 3 days, or have an open issue (from the task, task_assignment and issue tables).
    - Weekly status shows each person's tasks completed this week, due this week and overdue, plus a Whole team total.
    - Projects shows a progress bar per project and a Send back option that asks for a new due date.
    - Project board: drag and drop cards between columns, and each card has Edit and Send back (new due date, stays with the same person). Like the Director's Active work, it starts on All projects and < > or the dropdown step through each project.
  - User
    - The board shows the signed-in user's tasks. The status note box has a short hint inside it.
  - Database (00_full_database.sql)
    - Added a forgot column to user_account and removed username.
    - Only the tables and the lookup values the app needs (roles, statuses, time zones). It has no example records; those are only in ex_database/data.js.
  - Removed manageuser.php and create_user.php (their work happens on the Admin page now) and project_core.sql.
  - Added resolution.php from Jaedon's files, a standalone Time to resolution page. No page links to it yet.

- Nov 18, 2026
Pages now read from and save to the real database when the example data is off (var useExampleData = false; in ex_database/data.js).
  - api/data.php fills the boards, team lists and forms (team, managers, projects, tasks) from MySQL, the same lists data.js fills with example data.
  - api/save.php saves every button. Each action checks the signed-in role, and users can only change their own tasks.
    - Admin: Create account, Manage user (status), Reset password, the X on a forgot password request, and Restore.
    - Director: New project and Edit project.
    - Manager: New task, Edit, Delete, dragging cards, Approve, Deny and Send back (tasks and projects).
    - User: dragging between Not Started and WIP, and Submit (actual hours, plus a request for the manager when moving anywhere else).
  - scripts/server.js has saveToServer(), which the page scripts call. With the example data on, nothing is sent, so the pages work as before.
  - Moving a task to Archive archives it (it shows under Admin > Archive and recovery), and Restore puts it back in Not Started.
  - A task with issues or KPIs logged can't be deleted; move it to Archive instead.
  - The built-in admin@nuggets.test has no row in the database, so it can't create tasks, approve or deny. Use a real Manager account for those.
  - Forgot password now flags the account so the request shows on the Admin page.
  - Database: tasks have task_type, planned_minutes, actual_minutes and manager_note, and projects have manager_note. 00_full_database.sql has them. For a database made from an older copy, run 01_add_board_columns.sql once.

- Nov 24, 2026
Added the AI Blocker Radar (from the change order form) to the Manager and Director pages: "What's holding this project back, and what should we do next?" UI only for now.
  - The panel is in radar.php and its script is scripts/radar.js, so both pages share one copy.
  - Pick a project and press Analyze project to see three findings. For now each part shows placeholder text in [brackets] saying what will go there:
    - Finding title and one sentence on why it needs attention.
    - Hidden blocker: what someone wrote compared with what the task's status says.
    - Impact: the upcoming tasks that depend on that work.
    - Suggested action, tagged Resolve a decision, Clarify ownership or Create follow-up task.
    - View supporting task and comment: the task, who has it, its status, due date and the comment behind it.
  - Accept marks the action as accepted. Edit lets you change it first, then Save and accept. Nothing is saved.
  - There is no backend or example data for it. The analysis will come from Ollama running locally (see the TODO in scripts/radar.js).

- Dec 1, 2026
Updated the application to use the SQL database as the source of application data:
  - Page data and saves come from MySQL through `api/data.php`, `api/save.php`, and the SQL queries in the PHP pages.
  - JavaScript example records in `ex_database/data.js` are no longer used to populate boards, lists, projects, tasks, or reports.
  - The `useExampleData` database/example-data switch is disabled. The example-data helper file no longer activates fixture data.
  - The Quick Test role buttons remain available on the login page for development access. They read only the role and account names needed to start a session from `ex_database/data.js`; they do not load application data or replace database-backed pages.
  - Normal sign-in, forgot-password requests, reports, boards, and saves use the SQL database.
  - `connection.inc` now tries the standard MySQL port `3306` first, then XAMPP/MAMP-style port `8889`.
  - Fixed an unmatched closing brace in `ManagerMenu.php` that caused an HTTP 500 error on the Manager page.

- Dec 1, 2026 - Demo data
  - `02_seed_database.sql` contains repeatable development data for users, projects, tasks, assignments, pending approvals, issues, and archived records.
  - Run `00_full_database.sql`, then `02_seed_database.sql`. When upgrading an older schema, run `01_add_board_columns.sql` first.
  - Every seeded account uses the temporary password `password` for development sign-in testing.
  - The seed clears application data while preserving role, status, and timezone lookup rows.

- Dec 1, 2026 - Admin login
  - `03_add_admin_login.sql` adds a System Admin account: `admin@nuggets.test` / `nuggetsadmin`. It signs in to `AdminMenu.php`.
  - The password is written in plain text in the file. `handler.php` accepts a plain-text stored password and replaces it with a hash on the first successful sign-in.
  - Run it after `00_full_database.sql` (and after `02_seed_database.sql`, since the seed clears users). It is safe to run again; it resets the account's password and role.

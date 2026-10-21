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

- Oct 20, 2026
  - Login: Removed the "Create an account" link. Accounts are made by the System Admin.
  - Forgot password: Now asks for username and email (both required) instead of first and last name.
  - Admin:
    - "Add a new user" is now "Create new user", with First name and Last name side by side.
    - Email and username are auto-generated in a new "Login details" section. Email is first.last@example.test. Username is the first letter of the first name plus the first 6 letters of the last name (7 characters max), with a number added from character 8 if that username is taken (jbranch, jbranch1, jbranch2).
    - "Reports to" starts on "Select a manager" and is required.
    - All accounts and Forgot password resets tables only show Username and Email (plus Requested for resets). Each has a search box (username or email) next to its heading, shows 5 rows and scrolls after that. Columns line up across both tables, with Reset password on the far right.
    - Reset password asks "Reset? Yes / No" in the row, then shows a temporary password. It is not saved to the database yet.
  - Director:
    - The Not Started / WIP / Completed counts and the overall completion rate are at the top. Milestones on time is above Projects.
    - "+ New project" opens a form inside the Projects section.
    - Projects has a search box (project or manager) and shows 5 per page with Prev / Next.
  - User: Task cards can be dragged to another column. The card gets a dashed outline until the request is submitted. Moving to Completed requires actual hours. After "Submit for approval" the card shows "Waiting for approval".
  - Pages now always load the latest style.css (no old cached copy).
  - Moved each page's JavaScript into its own file in js/ (admin.js, director.js, user.js) so the PHP pages are easier to read.

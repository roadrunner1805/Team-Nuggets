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
  - Each page's JavaScript is in js/.

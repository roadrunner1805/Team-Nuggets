// Development fixtures: Quick Test account names and roles may be read here, but application records come from SQL.
// ----- Example database -----
// true  = every page uses the example data in this file (no MySQL needed).
// false = no example data at all. Pages use the real database, whose login is kept on the server in
//         ../nuggets_data/connection.inc (outside the GitHub folder). Without that file, pages show no data.
var useExampleData = false;

// This is the only place with example data. 00_full_database.sql only has the tables and lookup values
// (roles, statuses, time zones), so with false the pages show whatever real records the database has.
// PHP pages read the part between JSON START and JSON END (ex_database/example_data.php),
// so keep that part as plain JSON: double quotes, no comments, no trailing commas.

/* JSON START */
var exampleData = {
  "roles": [
    {
      "id": 1,
      "name": "User"
    },
    {
      "id": 2,
      "name": "Manager"
    },
    {
      "id": 3,
      "name": "Director"
    },
    {
      "id": 4,
      "name": "System Admin"
    }
  ],
  "users": [
    {
      "id": 1,
      "role_id": 4,
      "manager_id": null,
      "first_name": "Bo",
      "last_name": "Nix",
      "email": "bnix@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 2,
      "role_id": 3,
      "manager_id": 1,
      "first_name": "Courtland",
      "last_name": "Sutton",
      "email": "csutt@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 3,
      "role_id": 2,
      "manager_id": 2,
      "first_name": "Pat",
      "last_name": "Surtain II",
      "email": "psurt@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 4,
      "role_id": 2,
      "manager_id": 2,
      "first_name": "Garett",
      "last_name": "Bolles",
      "email": "gboll@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 5,
      "role_id": 1,
      "manager_id": 3,
      "first_name": "Nik",
      "last_name": "Bonitto",
      "email": "nboni@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 6,
      "role_id": 1,
      "manager_id": 3,
      "first_name": "Marvin",
      "last_name": "Mims Jr.",
      "email": "mmims@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": true,
      "forgot_date": "2026-11-04"
    },
    {
      "id": 7,
      "role_id": 1,
      "manager_id": 4,
      "first_name": "Quinn",
      "last_name": "Meinerz",
      "email": "qmein@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": true,
      "forgot_date": "2026-11-04"
    },
    {
      "id": 8,
      "role_id": 1,
      "manager_id": 4,
      "first_name": "Zach",
      "last_name": "Allen",
      "email": "zalle@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Locked",
      "forgot": true,
      "forgot_date": "2026-11-04"
    },
    {
      "id": 9,
      "role_id": 2,
      "manager_id": 2,
      "first_name": "Alex",
      "last_name": "Singleton",
      "email": "asing@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 10,
      "role_id": 4,
      "manager_id": null,
      "first_name": "John",
      "last_name": "Doe",
      "email": "jdoe@nuggets.test",
      "password_hash": "$2y$10$L1LC9JvC09ss8XCTbjPVAOgB372eWnO6iGr6RPG7JrjrUliqJvkV6",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 11,
      "role_id": 1,
      "manager_id": 3,
      "first_name": "Jaleel",
      "last_name": "McLaughlin",
      "email": "jmcla@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": true,
      "forgot_date": "2026-11-04"
    },
    {
      "id": 12,
      "role_id": 1,
      "manager_id": 4,
      "first_name": "Troy",
      "last_name": "Franklin",
      "email": "tfran@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": true,
      "forgot_date": "2026-11-04"
    },
    {
      "id": 13,
      "role_id": 1,
      "manager_id": 9,
      "first_name": "Riley",
      "last_name": "Moss",
      "email": "rmoss@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 14,
      "role_id": 1,
      "manager_id": 9,
      "first_name": "Brandon",
      "last_name": "Jones",
      "email": "bjone@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": true,
      "forgot_date": "2026-11-04"
    },
    {
      "id": 15,
      "role_id": 1,
      "manager_id": 3,
      "first_name": "Jane",
      "last_name": "Doe",
      "email": "jdoe2@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    },
    {
      "id": 16,
      "role_id": 1,
      "manager_id": 4,
      "first_name": "Nick",
      "last_name": "Bonilla",
      "email": "nboni2@nuggets.test",
      "password_hash": "$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.",
      "account_status": "Active",
      "forgot": false,
      "forgot_date": null
    }
  ],
  "projects": [
    {
      "id": 1,
      "owner_id": 3,
      "status": "WIP",
      "name": "Customer Portal Refresh",
      "description": "Modernize the customer self-service portal.",
      "start_date": "2026-08-15",
      "due_date": "2026-11-30",
      "completion_date": null,
      "archived": false
    },
    {
      "id": 2,
      "owner_id": 4,
      "status": "Not Started",
      "name": "Regional Reporting Rollout",
      "description": "Standardize reporting dashboards for three regions.",
      "start_date": "2026-10-01",
      "due_date": "2027-02-15",
      "completion_date": null,
      "archived": false
    },
    {
      "id": 3,
      "owner_id": 2,
      "status": "Suspended",
      "name": "Legacy Data Migration",
      "description": "Move approved historical records into the new platform.",
      "start_date": "2026-06-01",
      "due_date": "2026-09-30",
      "completion_date": null,
      "archived": false
    },
    {
      "id": 4,
      "owner_id": 3,
      "status": "Archive",
      "name": "Pilot Onboarding Study",
      "description": "Completed pilot retained for reference.",
      "start_date": "2026-01-10",
      "due_date": "2026-03-31",
      "completion_date": "2026-03-28",
      "archived": true
    },
    {
      "id": 5,
      "owner_id": 9,
      "status": "WIP",
      "name": "Help Desk Ticketing Upgrade",
      "description": "Replace the shared support inbox with a ticket queue and response targets.",
      "start_date": "2026-10-05",
      "due_date": "2026-12-18",
      "completion_date": null,
      "archived": false
    },
    {
      "id": 6,
      "owner_id": 3,
      "status": "WIP",
      "name": "Employee Intranet Redesign",
      "description": "Rebuild the staff intranet around search and team pages.",
      "start_date": "2026-10-19",
      "due_date": "2027-01-29",
      "completion_date": null,
      "archived": false
    },
    {
      "id": 7,
      "owner_id": 4,
      "status": "Not Started",
      "name": "Warehouse Inventory Tracking",
      "description": "Track warehouse stock with barcode scanning instead of spreadsheets.",
      "start_date": "2026-10-26",
      "due_date": "2027-03-31",
      "completion_date": null,
      "archived": false
    }
  ],
  "tasks": [
    {
      "id": 1,
      "project_id": 1,
      "status": "Completed",
      "name": "Approve interface wireframes",
      "description": "Review and approve final portal wireframes.",
      "due_date": "2026-08-28",
      "completion_date": "2026-08-27",
      "archived": false,
      "assigned_to": [
        5
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 480,
      "actual_minutes": 450
    },
    {
      "id": 2,
      "project_id": 1,
      "status": "WIP",
      "name": "Build account dashboard",
      "description": "Implement the authenticated account dashboard.",
      "due_date": "2026-10-10",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        5,
        6
      ],
      "requested_status": "Completed",
      "request_note": "Dashboard feature work is ready for manager review.",
      "planned_minutes": 1440,
      "actual_minutes": 1380
    },
    {
      "id": 3,
      "project_id": 1,
      "status": "Not Started",
      "name": "Run security review",
      "description": "Review access controls and input handling.",
      "due_date": "2026-10-25",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        6
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 600,
      "actual_minutes": 0
    },
    {
      "id": 4,
      "project_id": 2,
      "status": "Not Started",
      "name": "Define regional metrics",
      "description": "Agree on the initial cross-region KPI set.",
      "due_date": "2026-10-15",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        7
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 360,
      "actual_minutes": 90
    },
    {
      "id": 5,
      "project_id": 2,
      "status": "Not Started",
      "name": "Configure director dashboard",
      "description": "Configure views for unscheduled, late, and completed work.",
      "due_date": "2027-01-15",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        7
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 900,
      "actual_minutes": 0
    },
    {
      "id": 6,
      "project_id": 3,
      "status": "Suspended",
      "name": "Validate migrated accounts",
      "description": "Compare migrated account totals against the source.",
      "due_date": "2026-09-15",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        5
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 960,
      "actual_minutes": 510
    },
    {
      "id": 7,
      "project_id": 4,
      "status": "Archive",
      "name": "Collect pilot feedback",
      "description": "Summarize pilot feedback for later reference.",
      "start_date": "2026-03-20",
      "due_date": "2026-03-18",
      "completion_date": "2026-03-18",
      "archived": true,
      "assigned_to": [
        6
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 240,
      "actual_minutes": 240
    },
    {
      "id": 8,
      "project_id": 1,
      "status": "WIP",
      "name": "Write portal help articles",
      "description": "Draft self-service help pages for billing, sign-in, and profile updates.",
      "due_date": "2026-11-06",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        6
      ],
      "requested_status": "Completed",
      "request_note": "Billing, sign-in, and profile articles are written.",
      "planned_minutes": 720,
      "actual_minutes": 420
    },
    {
      "id": 9,
      "project_id": 1,
      "status": "Completed",
      "name": "Fix accessibility audit issues",
      "description": "Fix the contrast and keyboard navigation issues found in the audit.",
      "due_date": "2026-11-05",
      "completion_date": "2026-11-03",
      "archived": false,
      "assigned_to": [
        5
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 540,
      "actual_minutes": 570
    },
    {
      "id": 10,
      "project_id": 2,
      "status": "WIP",
      "name": "Build regional data feed",
      "description": "Set up the nightly data feed from each regional sales system.",
      "due_date": "2026-11-20",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        7
      ],
      "requested_status": "Completed",
      "request_note": "All three regional feeds ran cleanly for a week.",
      "planned_minutes": 1200,
      "actual_minutes": 660
    },
    {
      "id": 11,
      "project_id": 2,
      "status": "Completed",
      "name": "Interview regional leads",
      "description": "Meet each regional lead to confirm their reporting needs.",
      "due_date": "2026-10-30",
      "completion_date": "2026-10-28",
      "archived": false,
      "assigned_to": [
        7
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 300,
      "actual_minutes": 330
    },
    {
      "id": 12,
      "project_id": 5,
      "status": "Completed",
      "name": "Set up ticket categories",
      "description": "Create categories, priorities, and routing rules for the help desk.",
      "due_date": "2026-11-04",
      "completion_date": "2026-11-02",
      "archived": false,
      "assigned_to": [
        7
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 360,
      "actual_minutes": 345
    },
    {
      "id": 13,
      "project_id": 5,
      "status": "WIP",
      "name": "Move open tickets to new queue",
      "description": "Move open requests from the shared inbox into the new ticket queue.",
      "due_date": "2026-11-12",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        5
      ],
      "requested_status": "Completed",
      "request_note": "All open tickets are in the new queue and ready for review.",
      "planned_minutes": 600,
      "actual_minutes": 555
    },
    {
      "id": 14,
      "project_id": 5,
      "status": "Not Started",
      "name": "Train support staff",
      "description": "Run two training sessions on the new ticket workflow.",
      "due_date": "2026-12-04",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        6
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 240,
      "actual_minutes": 0
    },
    {
      "id": 15,
      "project_id": 3,
      "status": "Suspended",
      "name": "Export legacy reports",
      "description": "Export the old system's reports before it is shut down.",
      "due_date": "2026-10-01",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        6
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 480,
      "actual_minutes": 120
    },
    {
      "id": 16,
      "project_id": 6,
      "status": "WIP",
      "name": "Gather intranet content owners",
      "description": "List an owner for every intranet section and confirm they will keep it current.",
      "due_date": "2026-11-03",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        11
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 300,
      "actual_minutes": 240
    },
    {
      "id": 17,
      "project_id": 6,
      "status": "Not Started",
      "name": "Design intranet homepage",
      "description": "Design the new homepage with search, news, and quick links.",
      "due_date": "2026-11-06",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        13
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 720,
      "actual_minutes": 0
    },
    {
      "id": 18,
      "project_id": 7,
      "status": "Not Started",
      "name": "Count current warehouse stock",
      "description": "Do a full stock count to load into the new system.",
      "due_date": "2026-11-25",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        12
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 960,
      "actual_minutes": 0
    },
    {
      "id": 19,
      "project_id": 7,
      "status": "WIP",
      "name": "Choose barcode scanners",
      "description": "Test three scanner models and pick one for the warehouse floor.",
      "due_date": "2026-11-07",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        14
      ],
      "requested_status": "Completed",
      "request_note": "Scanner recommendation is attached.",
      "planned_minutes": 480,
      "actual_minutes": 420
    },
    {
      "id": 20,
      "project_id": 5,
      "status": "WIP",
      "name": "Write ticket reply templates",
      "description": "Write reply templates for the 10 most common support requests.",
      "due_date": "2026-11-02",
      "completion_date": null,
      "archived": false,
      "assigned_to": [
        13
      ],
      "requested_status": "Completed",
      "request_note": "All 10 reply templates are ready.",
      "planned_minutes": 360,
      "actual_minutes": 390
    },
    {
      "id": 21,
      "project_id": 1,
      "status": "Archive",
      "name": "Draft old portal FAQ",
      "description": "Update the FAQ page on the old portal.",
      "due_date": "2026-09-10",
      "completion_date": null,
      "archived": true,
      "assigned_to": [
        6
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 180,
      "actual_minutes": 60
    },
    {
      "id": 22,
      "project_id": 2,
      "status": "Archive",
      "name": "Compare reporting vendors",
      "description": "Compare outside reporting tools against building our own.",
      "due_date": "2026-09-30",
      "completion_date": "2026-09-29",
      "archived": true,
      "assigned_to": [
        7
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 600,
      "actual_minutes": 570
    },
    {
      "id": 23,
      "project_id": 5,
      "status": "Archive",
      "name": "Survey shared inbox users",
      "description": "Ask support staff what slows them down in the shared inbox.",
      "due_date": "2026-10-12",
      "completion_date": "2026-10-09",
      "archived": true,
      "assigned_to": [
        5
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 240,
      "actual_minutes": 210
    },
    {
      "id": 24,
      "project_id": 6,
      "status": "Archive",
      "name": "Audit old intranet pages",
      "description": "List every page on the old intranet and flag the out-of-date ones.",
      "due_date": "2026-10-23",
      "completion_date": "2026-10-23",
      "archived": true,
      "assigned_to": [
        11
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 480,
      "actual_minutes": 450
    },
    {
      "id": 25,
      "project_id": 7,
      "status": "Archive",
      "name": "Update stock spreadsheet",
      "description": "Keep the old stock spreadsheet current until scanning goes live.",
      "due_date": "2026-10-30",
      "completion_date": null,
      "archived": true,
      "assigned_to": [
        12
      ],
      "requested_status": "",
      "request_note": "",
      "planned_minutes": 120,
      "actual_minutes": 90
    }
  ],
  "issues": [
    {
      "id": 1,
      "task_id": 2,
      "type": "Bug",
      "name": "Dashboard totals do not refresh",
      "status": "Resolved",
      "start_time": "2026-09-15 08:00:00",
      "completion_time": "2026-09-15 18:00:00"
    },
    {
      "id": 2,
      "task_id": 2,
      "type": "Issue",
      "name": "Incorrect timezone on activity log",
      "status": "Resolved",
      "start_time": "2026-09-16 09:00:00",
      "completion_time": "2026-09-17 11:00:00"
    },
    {
      "id": 3,
      "task_id": 3,
      "type": "Blocker",
      "name": "Security scan cannot start",
      "status": "Resolved",
      "start_time": "2026-09-18 07:00:00",
      "completion_time": "2026-09-19 03:00:00"
    },
    {
      "id": 4,
      "task_id": 2,
      "type": "Bug",
      "name": "Kanban card order resets",
      "status": "In Progress",
      "start_time": "2026-09-21 10:00:00",
      "completion_time": null
    },
    {
      "id": 5,
      "task_id": 10,
      "type": "Bug",
      "name": "North region feed sends duplicates",
      "status": "Resolved",
      "start_time": "2026-10-27 08:00:00",
      "completion_time": "2026-10-28 14:00:00"
    },
    {
      "id": 6,
      "task_id": 13,
      "type": "Issue",
      "name": "Old tickets lose attachments",
      "status": "Resolved",
      "start_time": "2026-10-30 09:00:00",
      "completion_time": "2026-11-02 10:00:00"
    },
    {
      "id": 7,
      "task_id": 16,
      "type": "Blocker",
      "name": "No owner for HR pages",
      "status": "Open",
      "start_time": "2026-11-02 09:00:00",
      "completion_time": null
    }
  ],
  "archive": [
    {
      "task_id": null,
      "project_id": 4,
      "archived_by": 1,
      "archived_date": "2026-04-02 10:00:00",
      "restored_date": null
    },
    {
      "task_id": 7,
      "project_id": null,
      "archived_by": 1,
      "archived_date": "2026-04-02 10:05:00",
      "restored_date": null
    },
    {
      "task_id": 3,
      "project_id": null,
      "archived_by": 1,
      "archived_date": "2026-09-01 12:00:00",
      "restored_date": "2026-09-01 12:20:00"
    },
    {
      "task_id": 21,
      "project_id": null,
      "archived_by": 3,
      "archived_date": "2026-10-21 09:00:00",
      "restored_date": null
    },
    {
      "task_id": 22,
      "project_id": null,
      "archived_by": 4,
      "archived_date": "2026-10-01 10:00:00",
      "restored_date": null
    },
    {
      "task_id": 23,
      "project_id": null,
      "archived_by": 9,
      "archived_date": "2026-10-13 11:00:00",
      "restored_date": null
    },
    {
      "task_id": 24,
      "project_id": null,
      "archived_by": 3,
      "archived_date": "2026-10-26 09:30:00",
      "restored_date": null
    },
    {
      "task_id": 25,
      "project_id": null,
      "archived_by": 4,
      "archived_date": "2026-11-02 08:00:00",
      "restored_date": null
    }
  ]
};
/* JSON END */


// ----- Lists the page scripts use, built from exampleData -----
// When useExampleData is false these lists are empty, so the boards stay empty until they read the real database.

var today = new Date();
today.setHours(0, 0, 0, 0);

function dateFromToday(days) {
  var date = new Date(today);
  date.setDate(date.getDate() + days);

  var year = date.getFullYear();
  var month = date.getMonth() + 1;
  var day = date.getDate();

  if (month < 10) {
    month = '0' + month;
  }
  if (day < 10) {
    day = '0' + day;
  }

  return year + '-' + month + '-' + day;
}

var statuses = ['Not Started', 'WIP', 'Completed', 'Archive', 'Suspended'];

var currentUser = '';  // the person whose tasks show on the User page
var team = [];         // active users
var managers = [];     // "Name (Manager)" for the New project form
var projects = [];     // active projects
var tasks = [];        // every task, with its project and person by name
// Filled only from the database (api/data.php), so saves know which record to change
var managerIds = [];   // the user_id of each entry in managers
var userIdByName = {}; // "First Last" -> user_id
var currentUserId = null;

function fullName(userId) {
  for (var i = 0; i < exampleData.users.length; i++) {
    if (exampleData.users[i].id === userId) {
      return exampleData.users[i].first_name + ' ' + exampleData.users[i].last_name;
    }
  }
  return '';
}

if (useExampleData) {
  for (var u = 0; u < exampleData.users.length; u++) {
    var user = exampleData.users[u];
    if (user.account_status !== 'Active') {
      continue;
    }
    if (user.role_id === 1) {
      team.push(user.first_name + ' ' + user.last_name);
    }
    if (user.role_id === 2) {
      managers.push(user.first_name + ' ' + user.last_name + ' (Manager)');
    }
  }
  currentUser = team.length > 0 ? team[0] : '';

  var projectNames = {};
  for (var p = 0; p < exampleData.projects.length; p++) {
    var project = exampleData.projects[p];
    projectNames[project.id] = project.name;
    if (project.archived === false) {
      projects.push({ name: project.name, manager: fullName(project.owner_id), due: project.due_date || '', status: project.status, note: '' });
    }
  }

  for (var t = 0; t < exampleData.tasks.length; t++) {
    var task = exampleData.tasks[t];
    tasks.push({
      name: task.name,
      description: task.description,
      type: task.type || '',
      project: projectNames[task.project_id],
      user: task.assigned_to.length > 0 ? fullName(task.assigned_to[0]) : 'Unassigned',
      planned: task.planned_minutes,
      actual: task.actual_minutes,
      due: task.due_date || '',
      done: task.completion_date || '',
      status: task.status,
      requested: task.requested_status,
      requestNote: task.request_note,
      note: ''
    });
  }
}

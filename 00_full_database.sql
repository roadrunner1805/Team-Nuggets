-- Oracle-style Project Management Capstone
-- MySQL 8.0.16+ (CHECK constraints are enforced beginning with 8.0.16)
-- Reset the application user before granting access to the seeded database.
DROP USER IF EXISTS 'tester'@'localhost';

CREATE USER IF NOT EXISTS 'tester'@'localhost' IDENTIFIED BY 'tester123';
CREATE USER IF NOT EXISTS 'tester'@'127.0.0.1' IDENTIFIED BY 'tester123';
ALTER USER 'tester'@'localhost' IDENTIFIED BY 'tester123';
ALTER USER 'tester'@'127.0.0.1' IDENTIFIED BY 'tester123';
-- Oracle-style Project Management Capstone
-- MySQL 8.0.16+ (CHECK constraints are enforced beginning with 8.0.16)

CREATE DATABASE IF NOT EXISTS capstone_pm
  CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE capstone_pm;

SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS archive_record;
DROP TABLE IF EXISTS kpi;
DROP TABLE IF EXISTS notification;
DROP TABLE IF EXISTS status_change_request;
DROP TABLE IF EXISTS issue;
DROP TABLE IF EXISTS task_assignment;
DROP TABLE IF EXISTS project_assignment;
DROP TABLE IF EXISTS task;
DROP TABLE IF EXISTS project;
DROP TABLE IF EXISTS user_account;
DROP TABLE IF EXISTS country_timezone;
DROP TABLE IF EXISTS status;
DROP TABLE IF EXISTS role;
SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE role (
    role_id           SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_name         VARCHAR(50) NOT NULL,
    access_level      TINYINT UNSIGNED NOT NULL,
    role_description  VARCHAR(255) NOT NULL,
    dashboard_page    VARCHAR(120) NOT NULL,
    CONSTRAINT uq_role_name UNIQUE (role_name),
    CONSTRAINT uq_role_access_level UNIQUE (access_level),
    CONSTRAINT chk_role_access_level CHECK (access_level BETWEEN 1 AND 4)
) ENGINE = InnoDB;

CREATE TABLE status (
    status_id           SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    status_name         VARCHAR(30) NOT NULL,
    status_description  VARCHAR(255) NOT NULL,
    CONSTRAINT uq_status_name UNIQUE (status_name),
    CONSTRAINT chk_status_name CHECK (
        status_name IN ('Not Started', 'WIP', 'On Hold', 'Completed', 'Archive', 'Suspended')
    )
) ENGINE = InnoDB;

CREATE TABLE country_timezone (
    country_timezone_id  SMALLINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    country_code         CHAR(2) NOT NULL,
    timezone             VARCHAR(64) NOT NULL,
    CONSTRAINT uq_country_timezone UNIQUE (country_code, timezone),
    CONSTRAINT chk_country_timezone_code CHECK (country_code REGEXP '^[A-Z]{2}$')
) ENGINE = InnoDB;

CREATE TABLE user_account (
    user_id              INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    role_id              SMALLINT UNSIGNED NOT NULL,
    manager_id           INT UNSIGNED NULL,
    created_by           INT UNSIGNED NULL,
    country_timezone_id  SMALLINT UNSIGNED NOT NULL,
    first_name           VARCHAR(60) NOT NULL,
    last_name            VARCHAR(60) NOT NULL,
    email                VARCHAR(254) NOT NULL,
    username             VARCHAR(50) NOT NULL,
    password_hash        VARCHAR(255) NOT NULL,
    account_status       VARCHAR(20) NOT NULL DEFAULT 'Active',
    created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_user_email UNIQUE (email),
    CONSTRAINT uq_user_username UNIQUE (username),
    CONSTRAINT chk_user_account_status CHECK (
        account_status IN ('Active', 'Inactive', 'Locked')
    ),
    CONSTRAINT fk_user_role FOREIGN KEY (role_id)
        REFERENCES role (role_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_user_country_timezone FOREIGN KEY (country_timezone_id)
        REFERENCES country_timezone (country_timezone_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_user_manager FOREIGN KEY (manager_id)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    CONSTRAINT fk_user_created_by FOREIGN KEY (created_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE SET NULL,
    INDEX idx_user_role (role_id),
    INDEX idx_user_country_timezone (country_timezone_id),
    INDEX idx_user_manager (manager_id),
    INDEX idx_user_account_status (account_status)
) ENGINE = InnoDB;

CREATE TABLE project (
    project_id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_owner_id     INT UNSIGNED NOT NULL,
    status_id            SMALLINT UNSIGNED NOT NULL,
    project_name         VARCHAR(150) NOT NULL,
    project_description  TEXT NULL,
    start_date           DATE NULL,
    due_date             DATE NULL,
    completion_date      DATE NULL,
    created_date         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_archived          BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT chk_project_dates CHECK (
        due_date IS NULL OR start_date IS NULL OR due_date >= start_date
    ),
    CONSTRAINT chk_project_completion_date CHECK (
        completion_date IS NULL OR start_date IS NULL OR completion_date >= start_date
    ),
    CONSTRAINT fk_project_owner FOREIGN KEY (project_owner_id)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_project_status FOREIGN KEY (status_id)
        REFERENCES status (status_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_project_owner (project_owner_id),
    INDEX idx_project_status_archived (status_id, is_archived),
    INDEX idx_project_due_date (due_date),
    INDEX idx_project_name (project_name)
) ENGINE = InnoDB;

CREATE TABLE task (
    task_id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id          INT UNSIGNED NOT NULL,
    status_id           SMALLINT UNSIGNED NOT NULL,
    created_by          INT UNSIGNED NOT NULL,
    task_name           VARCHAR(150) NOT NULL,
    task_description    TEXT NULL,
    status_description  VARCHAR(255) NULL,
    start_date          DATE NULL,
    due_date            DATE NULL,
    completion_date     DATE NULL,
    created_date        DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_archived         BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT chk_task_dates CHECK (
        due_date IS NULL OR start_date IS NULL OR due_date >= start_date
    ),
    CONSTRAINT chk_task_completion_date CHECK (
        completion_date IS NULL OR start_date IS NULL OR completion_date >= start_date
    ),
    CONSTRAINT fk_task_project FOREIGN KEY (project_id)
        REFERENCES project (project_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_task_status FOREIGN KEY (status_id)
        REFERENCES status (status_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_task_created_by FOREIGN KEY (created_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_task_project_status (project_id, status_id),
    INDEX idx_task_creator (created_by),
    INDEX idx_task_due_date (due_date),
    INDEX idx_task_archived (is_archived),
    INDEX idx_task_name (task_name)
) ENGINE = InnoDB;

CREATE TABLE project_assignment (
    project_assignment_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id             INT UNSIGNED NOT NULL,
    user_id                INT UNSIGNED NOT NULL,
    assigned_by            INT UNSIGNED NOT NULL,
    assigned_date          DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    project_access_level   VARCHAR(20) NOT NULL DEFAULT 'Member',
    CONSTRAINT uq_project_assignment UNIQUE (project_id, user_id),
    CONSTRAINT chk_project_access_level CHECK (
        project_access_level IN ('View', 'Member', 'Manage')
    ),
    CONSTRAINT fk_project_assignment_project FOREIGN KEY (project_id)
        REFERENCES project (project_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_project_assignment_user FOREIGN KEY (user_id)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_project_assignment_assigner FOREIGN KEY (assigned_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_project_assignment_user (user_id),
    INDEX idx_project_assignment_assigner (assigned_by)
) ENGINE = InnoDB;

CREATE TABLE task_assignment (
    task_assignment_id  INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    task_id             INT UNSIGNED NOT NULL,
    assigned_to         INT UNSIGNED NOT NULL,
    assigned_by         INT UNSIGNED NOT NULL,
    assigned_date       DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    delegation_note     VARCHAR(255) NULL,
    CONSTRAINT uq_task_assignment UNIQUE (task_id, assigned_to),
    CONSTRAINT fk_task_assignment_task FOREIGN KEY (task_id)
        REFERENCES task (task_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_task_assignment_assignee FOREIGN KEY (assigned_to)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_task_assignment_assigner FOREIGN KEY (assigned_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_task_assignment_assignee (assigned_to),
    INDEX idx_task_assignment_assigner (assigned_by)
) ENGINE = InnoDB;

CREATE TABLE issue (
    issue_id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id         INT UNSIGNED NOT NULL,
    task_id            INT UNSIGNED NULL,
    reported_by        INT UNSIGNED NOT NULL,
    assigned_to        INT UNSIGNED NULL,
    issue_type         VARCHAR(20) NOT NULL,
    issue_name         VARCHAR(150) NOT NULL,
    issue_description  TEXT NULL,
    priority           VARCHAR(20) NOT NULL DEFAULT 'Medium',
    issue_status       VARCHAR(20) NOT NULL DEFAULT 'Open',
    start_time         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    completion_time    DATETIME NULL,
    CONSTRAINT chk_issue_type CHECK (
        issue_type IN ('Bug', 'Issue', 'Blocker')
    ),
    CONSTRAINT chk_issue_priority CHECK (
        priority IN ('Low', 'Medium', 'High', 'Critical')
    ),
    CONSTRAINT chk_issue_status CHECK (
        issue_status IN ('Open', 'In Progress', 'Resolved')
    ),
    CONSTRAINT chk_issue_completion CHECK (
        (issue_status IN ('Open', 'In Progress') AND completion_time IS NULL)
        OR (issue_status = 'Resolved' AND completion_time IS NOT NULL
            AND completion_time >= start_time)
    ),
    CONSTRAINT fk_issue_project FOREIGN KEY (project_id)
        REFERENCES project (project_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_issue_task FOREIGN KEY (task_id)
        REFERENCES task (task_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_issue_reporter FOREIGN KEY (reported_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_issue_assignee FOREIGN KEY (assigned_to)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_issue_project_status (project_id, issue_status),
    INDEX idx_issue_task (task_id),
    INDEX idx_issue_reporter (reported_by),
    INDEX idx_issue_assignee (assigned_to),
    INDEX idx_issue_completion_time (completion_time)
) ENGINE = InnoDB;

CREATE TABLE status_change_request (
    request_id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id           INT UNSIGNED NULL,
    task_id              INT UNSIGNED NULL,
    requested_by         INT UNSIGNED NOT NULL,
    reviewed_by          INT UNSIGNED NULL,
    requested_status_id  SMALLINT UNSIGNED NOT NULL,
    request_note         VARCHAR(500) NULL,
    approval_status      VARCHAR(20) NOT NULL DEFAULT 'Pending',
    request_date         DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    review_date          DATETIME NULL,
    CONSTRAINT chk_status_request_target CHECK (
        (project_id IS NOT NULL AND task_id IS NULL)
        OR (project_id IS NULL AND task_id IS NOT NULL)
    ),
    CONSTRAINT chk_status_request_approval CHECK (
        approval_status IN ('Pending', 'Approved', 'Rejected', 'Cancelled')
    ),
    CONSTRAINT chk_status_request_review CHECK (
        (approval_status = 'Pending' AND reviewed_by IS NULL AND review_date IS NULL)
        OR (approval_status = 'Cancelled' AND reviewed_by IS NULL)
        OR (approval_status IN ('Approved', 'Rejected') AND reviewed_by IS NOT NULL AND review_date IS NOT NULL)
    ),
    CONSTRAINT fk_status_request_project FOREIGN KEY (project_id)
        REFERENCES project (project_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_status_request_task FOREIGN KEY (task_id)
        REFERENCES task (task_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_status_request_requester FOREIGN KEY (requested_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_status_request_reviewer FOREIGN KEY (reviewed_by)
        REFERENCES user_account (user_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_status_request_status FOREIGN KEY (requested_status_id)
        REFERENCES status (status_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_status_request_project (project_id),
    INDEX idx_status_request_task (task_id),
    INDEX idx_status_request_reviewer_state (reviewed_by, approval_status),
    INDEX idx_status_request_requested_by (requested_by),
    INDEX idx_status_request_status (requested_status_id)
) ENGINE = InnoDB;

CREATE TABLE notification (
    notification_id       BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    recipient_id          INT UNSIGNED NOT NULL,
    project_id            INT UNSIGNED NULL,
    task_id               INT UNSIGNED NULL,
    notification_type     VARCHAR(40) NOT NULL,
    notification_message  VARCHAR(500) NOT NULL,
    notification_date     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    is_read               BOOLEAN NOT NULL DEFAULT FALSE,
    CONSTRAINT chk_notification_type CHECK (
        notification_type IN (
            'Task Completed', 'Status Request', 'Assignment', 'Due Date', 'System'
        )
    ),
    CONSTRAINT fk_notification_recipient FOREIGN KEY (recipient_id)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_notification_project FOREIGN KEY (project_id)
        REFERENCES project (project_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_notification_task FOREIGN KEY (task_id)
        REFERENCES task (task_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_notification_inbox (recipient_id, is_read, notification_date),
    INDEX idx_notification_project (project_id),
    INDEX idx_notification_task (task_id)
) ENGINE = InnoDB;

CREATE TABLE kpi (
    kpi_id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id        INT UNSIGNED NOT NULL,
    task_id           INT UNSIGNED NULL,
    assigned_user_id  INT UNSIGNED NOT NULL,
    assigned_by       INT UNSIGNED NOT NULL,
    approved_by       INT UNSIGNED NULL,
    kpi_name          VARCHAR(120) NOT NULL,
    kpi_description   VARCHAR(500) NULL,
    target_value      DECIMAL(12,2) NOT NULL,
    current_value     DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    measurement_unit  VARCHAR(30) NOT NULL DEFAULT 'Number',
    target_direction  VARCHAR(10) NOT NULL DEFAULT 'Higher',
    approval_status   VARCHAR(20) NOT NULL DEFAULT 'Pending',
    due_date          DATE NULL,
    assigned_date     DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    approved_date     DATETIME NULL,
    CONSTRAINT chk_kpi_values CHECK (target_value >= 0 AND current_value >= 0),
    CONSTRAINT chk_kpi_target_direction CHECK (
        target_direction IN ('Higher', 'Lower', 'Exact')
    ),
    CONSTRAINT chk_kpi_approval_status CHECK (
        approval_status IN ('Pending', 'Approved', 'Rejected')
    ),
    CONSTRAINT chk_kpi_approval CHECK (
        (approval_status = 'Pending' AND approved_by IS NULL AND approved_date IS NULL)
        OR (approval_status IN ('Approved', 'Rejected')
            AND approved_by IS NOT NULL AND approved_date IS NOT NULL)
    ),
    CONSTRAINT fk_kpi_project FOREIGN KEY (project_id)
        REFERENCES project (project_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kpi_task FOREIGN KEY (task_id)
        REFERENCES task (task_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kpi_assignee FOREIGN KEY (assigned_user_id)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kpi_assigner FOREIGN KEY (assigned_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    CONSTRAINT fk_kpi_approver FOREIGN KEY (approved_by)
        REFERENCES user_account (user_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    INDEX idx_kpi_project (project_id),
    INDEX idx_kpi_task (task_id),
    INDEX idx_kpi_assignee_due (assigned_user_id, due_date),
    INDEX idx_kpi_assigner (assigned_by),
    INDEX idx_kpi_approver_status (approved_by, approval_status)
) ENGINE = InnoDB;

CREATE TABLE archive_record (
    archive_id      BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id      INT UNSIGNED NULL,
    task_id         INT UNSIGNED NULL,
    archived_by     INT UNSIGNED NOT NULL,
    archive_reason  VARCHAR(500) NOT NULL,
    archived_date   DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    restored_date   DATETIME NULL,
    CONSTRAINT chk_archive_target CHECK (
        (project_id IS NOT NULL AND task_id IS NULL)
        OR (project_id IS NULL AND task_id IS NOT NULL)
    ),
    CONSTRAINT chk_archive_restore_date CHECK (
        restored_date IS NULL OR restored_date >= archived_date
    ),
    CONSTRAINT fk_archive_project FOREIGN KEY (project_id)
        REFERENCES project (project_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_archive_task FOREIGN KEY (task_id)
        REFERENCES task (task_id)
        ON UPDATE RESTRICT ON DELETE RESTRICT,
    CONSTRAINT fk_archive_user FOREIGN KEY (archived_by)
        REFERENCES user_account (user_id)
        ON UPDATE CASCADE ON DELETE RESTRICT,
    INDEX idx_archive_project (project_id),
    INDEX idx_archive_task (task_id),
    INDEX idx_archive_user_date (archived_by, archived_date),
    INDEX idx_archive_restored (restored_date)
) ENGINE = InnoDB;
-- =========================================================
-- SAMPLE DATA
-- =========================================================

-- Fictional development/test data for capstone_pm.
-- The password_hash values below use a PHP password_hash()/password_verify()-compatible
-- bcrypt format. They are fictional development-only hashes, not real credentials.
-- Replace every sample password hash with fresh password_hash() output before deployment.

USE capstone_pm;

START TRANSACTION;

INSERT INTO role
    (role_id, role_name, access_level, role_description, dashboard_page)
VALUES
    (1, 'User', 1, 'Works on assigned projects, tasks, and KPIs.', '/dashboard/user.php'),
    (2, 'Level One Manager', 2, 'Creates assignments and manages owned projects and teams.', '/dashboard/manager.php'),
    (3, 'Director', 3, 'Defines projects and views progress across projects.', '/dashboard/director.php'),
    (4, 'System Admin', 4, 'Administers users, access, and archive recovery.', '/dashboard/admin.php');

INSERT INTO status (status_id, status_name, status_description)
VALUES
    (1, 'Not Started', 'Work has not started.'),
    (2, 'WIP', 'Work is currently in progress.'),
    (3, 'Completed', 'Work has been completed.'),
    (4, 'Archive', 'Item is hidden from active work and retained for recovery.'),
    (5, 'Suspended', 'Work is temporarily paused.'),
    (6, 'On Hold', 'Work is waiting on something outside the team.');

INSERT INTO country_timezone (country_timezone_id, country_code, timezone)
VALUES
    (1, 'US', 'America/Denver'),
    (2, 'US', 'America/New_York'),
    (3, 'US', 'UTC'),
    (4, 'CA', 'America/Toronto'),
    (5, 'GB', 'Europe/London'),
    (6, 'AU', 'Australia/Sydney');

INSERT INTO user_account
    (user_id, role_id, manager_id, created_by, country_timezone_id, first_name, last_name, email,
     username, password_hash, account_status)
VALUES
    (1, 4, NULL, NULL, 1, 'Bo', 'Nix', 'bo.nix@example.test',
     'bnix.admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active');

INSERT INTO user_account
    (user_id, role_id, manager_id, created_by, country_timezone_id, first_name, last_name, email,
     username, password_hash, account_status)
VALUES
    (2, 3, 1, 1, 1, 'Courtland', 'Sutton', 'courtland.sutton@example.test',
     'csutton.director', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active'),
    (3, 2, 2, 1, 1, 'Pat', 'Surtain II', 'pat.surtain@example.test',
     'psurtain.manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active'),
    (4, 2, 2, 1, 1, 'Garett', 'Bolles', 'garett.bolles@example.test',
     'gbolles.manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active'),
    (5, 1, 3, 1, 1, 'Nik', 'Bonitto', 'nik.bonitto@example.test',
     'nbonitto.user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active'),
    (6, 1, 3, 1, 1, 'Marvin', 'Mims Jr.', 'marvin.mims@example.test',
     'mmims.user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active'),
    (7, 1, 4, 1, 1, 'Quinn', 'Meinerz', 'quinn.meinerz@example.test',
     'qmeinerz.user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active'),
    (8, 1, 4, 1, 1, 'Zach', 'Allen', 'zach.allen@example.test',
     'zallen.user', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Locked'),
    (9, 2, 2, 1, 1, 'Alex', 'Singleton', 'alex.singleton@example.test',
     'asingleton.manager', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2uheWG/igi.', 'Active'),
    (10, 4, NULL, NULL, 1, 'John', 'Doe', 'johndoe@email.com',
     'johndoe.admin', '$2y$10$L1LC9JvC09ss8XCTbjPVAOgB372eWnO6iGr6RPG7JrjrUliqJvkV6', 'Active');



INSERT INTO project
    (project_id, project_owner_id, status_id, project_name, project_description,
     start_date, due_date, completion_date, created_date, is_archived)
VALUES
    (1, 3, 2, 'Customer Portal Refresh', 'Modernize the customer self-service portal.',
     '2026-08-15', '2026-11-30', NULL, '2026-08-01 09:00:00', FALSE),
    (2, 4, 1, 'Regional Reporting Rollout', 'Standardize reporting dashboards for three regions.',
     '2026-10-01', '2027-02-15', NULL, '2026-09-10 14:00:00', FALSE),
    (3, 2, 5, 'Legacy Data Migration', 'Move approved historical records into the new platform.',
     '2026-06-01', '2026-09-30', NULL, '2026-05-20 11:30:00', FALSE),
    (4, 3, 4, 'Pilot Onboarding Study', 'Completed pilot retained for reference.',
     '2026-01-10', '2026-03-31', '2026-03-28', '2026-01-05 08:00:00', TRUE);

INSERT INTO task
    (task_id, project_id, status_id, created_by, task_name, task_description,
     status_description, start_date, due_date, completion_date, created_date, is_archived)
VALUES
    (1, 1, 3, 3, 'Approve interface wireframes', 'Review and approve final portal wireframes.',
     'Approved after accessibility revisions.', '2026-08-18', '2026-08-28', '2026-08-27', '2026-08-16 10:00:00', FALSE),
    (2, 1, 2, 3, 'Build account dashboard', 'Implement the authenticated account dashboard.',
     'Core widgets are in testing.', '2026-09-01', '2026-10-10', NULL, '2026-08-29 09:30:00', FALSE),
    (3, 1, 1, 3, 'Run security review', 'Review access controls and input handling.',
     'Waiting for dashboard feature completion.', NULL, '2026-10-25', NULL, '2026-09-05 15:00:00', FALSE),
    (4, 2, 1, 4, 'Define regional metrics', 'Agree on the initial cross-region KPI set.',
     'Kickoff is scheduled.', '2026-10-01', '2026-10-15', NULL, '2026-09-12 08:30:00', FALSE),
    (5, 2, 1, 4, 'Configure director dashboard', 'Configure views for unscheduled, late, and completed work.',
     'Not yet scheduled.', NULL, NULL, NULL, '2026-09-13 13:00:00', FALSE),
    (6, 3, 5, 2, 'Validate migrated accounts', 'Compare migrated account totals against the source.',
     'Paused pending source-data clarification.', '2026-07-15', '2026-09-15', NULL, '2026-07-10 12:00:00', FALSE),
    (7, 4, 4, 3, 'Collect pilot feedback', 'Summarize pilot feedback for later reference.',
     'Archived with the pilot project.', '2026-03-01', '2026-03-20', '2026-03-18', '2026-02-25 10:00:00', TRUE);

INSERT INTO project_assignment
    (project_assignment_id, project_id, user_id, assigned_by, assigned_date, project_access_level)
VALUES
    (1, 1, 3, 2, '2026-08-01 09:15:00', 'Manage'),
    (2, 1, 5, 3, '2026-08-16 09:00:00', 'Member'),
    (3, 1, 6, 3, '2026-08-16 09:05:00', 'Member'),
    (4, 2, 4, 2, '2026-09-10 14:15:00', 'Manage'),
    (5, 2, 7, 4, '2026-09-12 09:00:00', 'Member'),
    (6, 3, 2, 1, '2026-05-20 11:45:00', 'Manage'),
    (7, 4, 3, 2, '2026-01-05 08:15:00', 'Manage');

INSERT INTO task_assignment
    (task_assignment_id, task_id, assigned_to, assigned_by, assigned_date, delegation_note)
VALUES
    (1, 1, 5, 3, '2026-08-18 08:00:00', 'Coordinate the final design review.'),
    (2, 2, 5, 3, '2026-09-01 09:00:00', 'Lead dashboard implementation.'),
    (3, 2, 6, 3, '2026-09-02 10:00:00', 'Delegated testing and data validation work.'),
    (4, 3, 6, 3, '2026-09-05 15:15:00', 'Begin after feature freeze.'),
    (5, 4, 7, 4, '2026-09-12 09:15:00', 'Draft the initial metric catalog.'),
    (6, 6, 5, 2, '2026-07-15 08:00:00', 'Support account reconciliation.'),
    (7, 7, 6, 3, '2026-03-01 08:30:00', 'Prepare feedback summary.');

INSERT INTO status_change_request
    (request_id, project_id, task_id, requested_by, reviewed_by, requested_status_id,
     request_note, approval_status, request_date, review_date)
VALUES
    (1, NULL, 1, 5, 3, 3, 'Wireframes approved and files attached.', 'Approved',
     '2026-08-27 15:00:00', '2026-08-27 16:00:00'),
    (2, NULL, 2, 5, NULL, 3, 'Dashboard feature work is ready for manager review.', 'Pending',
     '2026-09-20 17:10:00', NULL),
    (3, 3, NULL, 2, 1, 5, 'Suspend until the source-data issue is resolved.', 'Approved',
     '2026-09-16 09:00:00', '2026-09-16 10:30:00'),
    (4, NULL, 6, 5, 2, 3, 'Validation cannot finish while the project is suspended.', 'Rejected',
     '2026-09-17 11:00:00', '2026-09-17 14:00:00');

INSERT INTO notification
    (notification_id, recipient_id, project_id, task_id, notification_type,
     notification_message, notification_date, is_read)
VALUES
    (1, 3, 1, 1, 'Task Completed', 'Nik Bonitto completed Approve interface wireframes.', '2026-08-27 15:01:00', TRUE),
    (2, 3, 1, 2, 'Status Request', 'A completion request is waiting for your review.', '2026-09-20 17:11:00', FALSE),
    (3, 5, 1, 2, 'Assignment', 'You were assigned to Build account dashboard.', '2026-09-01 09:01:00', TRUE),
    (4, 7, 2, 4, 'Assignment', 'You were assigned to Define regional metrics.', '2026-09-12 09:16:00', FALSE),
    (5, 1, NULL, NULL, 'System', 'A locked user account requires administrator review.', '2026-09-21 08:00:00', FALSE);

INSERT INTO issue
    (issue_id, project_id, task_id, reported_by, assigned_to, issue_type,
     issue_name, issue_description, priority, issue_status, start_time, completion_time)
VALUES
    (1, 1, 2, 5, 6, 'Bug', 'Dashboard totals do not refresh',
     'Summary totals remain unchanged after a task status update.',
     'High', 'Resolved', '2026-09-15 08:00:00', '2026-09-15 18:00:00'),
    (2, 1, 2, 6, 5, 'Issue', 'Incorrect timezone on activity log',
     'Activity timestamps display in UTC instead of the user selected timezone.',
     'Medium', 'Resolved', '2026-09-16 09:00:00', '2026-09-17 11:00:00'),
    (3, 1, 3, 5, 6, 'Blocker', 'Security scan cannot start',
     'The security review is blocked until the test environment is available.',
     'Critical', 'Resolved', '2026-09-18 07:00:00', '2026-09-19 03:00:00'),
    (4, 1, 2, 6, 5, 'Bug', 'Kanban card order resets',
     'The selected card order resets after the board is refreshed.',
     'Medium', 'In Progress', '2026-09-21 10:00:00', NULL);

INSERT INTO kpi
    (kpi_id, project_id, task_id, assigned_user_id, assigned_by, approved_by,
     kpi_name, kpi_description, target_value, current_value, measurement_unit,
     target_direction, approval_status, due_date, assigned_date, approved_date)
VALUES
    (1, 1, NULL, 5, 9, NULL, 'Project Completion Rate',
     'Measures the percentage of projects completed on time and within scope. Indicates overall success in delivering results.',
     90.00, 75.00, 'Percent', 'Higher', 'Pending', '2026-11-30', '2026-10-04 10:00:00', NULL),
    (2, 1, NULL, 6, 9, NULL, 'Task / Milestone Completion',
     'Tracks the percentage of tasks or milestones completed within scheduled deadlines and helps identify bottlenecks or delays early.',
     90.00, 67.00, 'Percent', 'Higher', 'Pending', '2026-11-30', '2026-10-04 10:05:00', NULL),
    (3, 1, NULL, 5, 9, NULL, 'Time to Resolution',
     'Measures the average time taken to resolve issues, bugs, or blockers logged in the tool.',
     24.00, 18.67, 'Hours', 'Lower', 'Pending', '2026-11-30', '2026-10-04 10:10:00', NULL),
    (4, 1, NULL, 6, 9, NULL, 'Planned vs. Actual Hours',
     'Compares estimated effort to actual logged hours, highlighting accuracy in planning and forecasting.',
     200.00, 215.00, 'Hours', 'Exact', 'Pending', '2026-11-30', '2026-10-04 10:15:00', NULL);

INSERT INTO archive_record
    (archive_id, project_id, task_id, archived_by, archive_reason, archived_date, restored_date)
VALUES
    (1, 4, NULL, 1, 'Pilot finished; retained for reference and recovery.', '2026-04-02 10:00:00', NULL),
    (2, NULL, 7, 1, 'Task archived with its completed pilot project.', '2026-04-02 10:05:00', NULL),
    (3, NULL, 3, 1, 'Archived in error during testing.', '2026-09-01 12:00:00', '2026-09-01 12:20:00');

COMMIT;


-- Create a new user tester that can access the capstone_pm database
-- Reference: https://www.digitalocean.com/community/tutorials/how-to-create-a-new-user-and-grant-permissions-in-mysql
GRANT ALL PRIVILEGES ON capstone_pm.* TO 'tester'@'127.0.0.1';
GRANT ALL PRIVILEGES ON capstone_pm.* TO 'tester'@'localhost';
FLUSH PRIVILEGES; -- This FLUSH statement is critical without which the CREATE USER will NOT happen!
-- when connecting to the database, use tester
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
    password_hash        VARCHAR(255) NOT NULL,
    account_status       VARCHAR(20) NOT NULL DEFAULT 'Active',
    forgot               BOOLEAN NOT NULL DEFAULT FALSE,
    created_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at           DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT uq_user_email UNIQUE (email),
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
    manager_note         VARCHAR(500) NULL,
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
    task_type           VARCHAR(30) NULL,
    planned_minutes     INT UNSIGNED NOT NULL DEFAULT 0,
    actual_minutes      INT UNSIGNED NOT NULL DEFAULT 0,
    manager_note        VARCHAR(500) NULL,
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
-- LOOKUP DATA
-- =========================================================

-- Lookup values the app needs: roles, statuses and time zones.

USE capstone_pm;

START TRANSACTION;

INSERT INTO role
    (role_id, role_name, access_level, role_description, dashboard_page)
VALUES
    (1, 'User', 1, 'Works on assigned projects, tasks, and KPIs.', '/dashboard/user.php'),
    (2, 'Manager', 2, 'Creates assignments and manages owned projects and teams.', '/dashboard/manager.php'),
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

-- No example records here. The example users, projects, tasks, requests, issues and archive
-- records live in ex_database/data.js (turn them on with var useExampleData = true;).
-- Add real records to these tables when the site is connected to a proper database.

COMMIT;


-- Create a new user tester that can access the capstone_pm database
-- Reference: https://www.digitalocean.com/community/tutorials/how-to-create-a-new-user-and-grant-permissions-in-mysql
GRANT ALL PRIVILEGES ON capstone_pm.* TO 'tester'@'127.0.0.1';
GRANT ALL PRIVILEGES ON capstone_pm.* TO 'tester'@'localhost';
FLUSH PRIVILEGES; -- This FLUSH statement is critical without which the CREATE USER will NOT happen!
-- when connecting to the database, use tester

-- Development accounts and application data.
-- Every seeded account uses password "password".
INSERT INTO user_account
 (user_id, role_id, manager_id, created_by, country_timezone_id, first_name, last_name, email, password_hash, account_status, forgot)
VALUES
 (1, 4, NULL, NULL, 1, 'Boo', 'Nix', 'bnix@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (2, 3, 1, 1, 1, 'Courtland', 'Sutton', 'csutt@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (3, 2, 2, 1, 1, 'Pat', 'Surtain II', 'psurt@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (4, 2, 2, 1, 1, 'Garett', 'Bolles', 'gboll@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (5, 1, 3, 1, 1, 'Nik', 'Bonitto', 'nboni@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (6, 1, 3, 1, 1, 'Marvin', 'Mims Jr.', 'mmims@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', TRUE),
 (7, 1, 4, 1, 1, 'Quinn', 'Meinerz', 'qmein@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', TRUE),
 (8, 1, 4, 1, 1, 'Zach', 'Allen', 'zalle@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Locked', TRUE),
 (9, 2, 2, 1, 1, 'Alex', 'Singleton', 'asing@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (10, 4, NULL, 1, 1, 'John', 'Doe', 'jdoe@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (11, 1, 3, 1, 1, 'Jaleel', 'McLaughlin', 'jmcla@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', TRUE),
 (12, 1, 4, 1, 1, 'Troy', 'Franklin', 'tfran@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', TRUE),
 (13, 1, 9, 1, 1, 'Riley', 'Moss', 'rmoss@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (14, 1, 9, 1, 1, 'Brandon', 'Jones', 'bjone@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', TRUE),
 (15, 1, 3, 1, 1, 'Jane', 'Doe', 'jdoe2@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (16, 1, 4, 1, 1, 'Nick', 'Bonilla', 'nboni2@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (17, 1, 1, 1, 1, 'Emma', 'Watson', 'ewats@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (18, 1, 1, 1, 1, 'Liam', 'Jackson', 'ljack@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (19, 1, 1, 1, 1, 'Sophia', 'Martinez', 'smart@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (20, 1, 1, 1, 1, 'Noah', 'Williams', 'nwilli@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE),
 (21, 1, 1, 1, 1, 'Ava', 'Thompson', 'athom@nuggets.test', '$2y$10$FTqCwRnj7csZMyOmkr1kC.DfjvGXMzx.jpBzBvg3Ui3IzTxeHvlRu', 'Active', FALSE);

INSERT INTO project
 (project_id, project_owner_id, status_id, project_name, project_description, start_date, due_date, completion_date, is_archived)
VALUES
 (1, 3, 2, 'Customer Portal Refresh', 'Modernize the customer self-service portal.', '2026-08-15', '2026-11-30', NULL, FALSE),
 (2, 4, 1, 'Regional Reporting Rollout', 'Standardize reporting dashboards for three regions.', '2026-10-01', '2027-02-15', NULL, FALSE),
 (3, 2, 5, 'Legacy Data Migration', 'Move approved historical records into the new platform.', '2026-06-01', '2026-09-30', NULL, FALSE),
 (4, 3, 4, 'Pilot Onboarding Study', 'Completed pilot retained for reference.', '2026-01-10', '2026-03-31', '2026-03-28', TRUE),
 (5, 9, 2, 'Help Desk Ticketing Upgrade', 'Replace the shared support inbox with a ticket queue.', '2026-10-05', '2026-12-18', NULL, FALSE),
 (6, 3, 2, 'Employee Intranet Redesign', 'Rebuild the staff intranet around search and team pages.', '2026-10-19', '2027-01-29', NULL, FALSE),
 (7, 4, 1, 'Warehouse Inventory Tracking', 'Track warehouse stock with barcode scanning instead of spreadsheets.', '2026-10-26', '2027-03-31', NULL, FALSE),
 (8, 3, 2, 'Mobile Customer Portal', 'Build a responsive customer experience for account management.', '2026-11-01', '2027-01-31', NULL, FALSE),
 (9, 3, 2, 'Identity and Access Upgrade', 'Modernize sign-in, recovery, and role permissions.', '2026-11-10', '2027-02-28', NULL, FALSE),
 (10, 3, 1, 'Customer Feedback Analytics', 'Collect and analyze customer feedback for portal improvements.', '2026-12-01', '2027-03-15', NULL, FALSE),
 (11, 4, 6, 'Regional Training Program', 'Prepare and deliver regional reporting training.', '2026-10-15', '2027-01-15', NULL, FALSE),
 (12, 9, 2, 'Support Automation', 'Automate repetitive support triage and routing.', '2026-11-15', '2027-02-20', NULL, FALSE);

INSERT INTO task
 (task_id, project_id, status_id, created_by, task_name, task_description, task_type, planned_minutes, actual_minutes, manager_note, start_date, due_date, completion_date, is_archived)
VALUES
 (1,1,3,3,'Approve interface wireframes','Review and approve final portal wireframes','Review',480,450,NULL,'2026-08-15','2026-08-28','2026-08-27',FALSE),
 (2,1,2,3,'Build account dashboard','Implement the authenticated account dashboard','Feature',1440,1380,NULL,'2026-08-20','2026-10-10',NULL,FALSE),
 (3,1,1,3,'Run security review','Review access controls and input handling','Testing',600,0,NULL,'2026-09-01','2026-10-25',NULL,FALSE),
 (4,2,1,4,'Define regional metrics','Agree on the initial cross-region KPI set','Research',360,90,NULL,'2026-10-01','2026-10-15',NULL,FALSE),
 (5,2,2,4,'Configure director dashboard','Configure views for late and completed work','Feature',900,650,NULL,'2026-10-05','2027-01-15',NULL,FALSE),
 (6,3,5,2,'Validate migrated accounts','Compare migrated totals against source records','Testing',960,510,NULL,'2026-06-01','2026-09-15',NULL,FALSE),
 (7,4,4,3,'Collect pilot feedback',t.'Summarize pilot feedback for later reference','Research',240,240,NULL,'2026-03-10','2026-03-18','2026-03-18',TRUE),
 (8,1,2,3,'Write portal help articles','Draft billing, sign-in, and profile help pages','Documentation',720,420,NULL,'2026-10-01','2026-11-06',NULL,FALSE),
 (9,1,3,3,'Fix accessibility audit issues','Fix contrast and keyboard navigation issues','Bug fix',540,570,NULL,'2026-10-10','2026-11-05','2026-11-03',FALSE),
 (10,2,2,4,'Build regional data feed','Set up the nightly regional sales data feed','Feature',1200,660,NULL,'2026-10-15','2026-11-20',NULL,FALSE),
 (11,2,3,4,'Interview regional leads','Confirm regional reporting needs','Research',300,330,NULL,'2026-10-10','2026-10-30','2026-10-28',FALSE),
 (12,5,3,9,'Set up ticket categories','Create priorities and routing rules','Feature',360,345,NULL,'2026-10-05','2026-11-04','2026-11-02',FALSE),
 (13,5,2,9,'Move open tickets','Move open requests into the new ticket queue','Improvement',600,555,NULL,'2026-10-20','2026-11-12',NULL,FALSE),
 (14,5,1,9,'Train support staff','Run training sessions on the new workflow','Meeting',240,0,NULL,'2026-11-01','2026-12-04',NULL,FALSE),
 (15,3,5,2,'Export legacy reports','Export reports before shutdown','Other',480,120,NULL,'2026-07-01','2026-10-01',NULL,FALSE),
 (16,6,2,3,'Gather intranet content owners','Identify an owner for every section','Documentation',300,240,NULL,'2026-10-19','2026-11-03',NULL,FALSE),
 (17,6,1,3,'Design intranet homepage','Design search, news, and quick links','Feature',720,0,NULL,'2026-10-25','2026-11-06',NULL,FALSE),
 (18,7,1,4,'Count warehouse stock','Complete a stock count for loading','Other',960,0,NULL,'2026-10-26','2026-11-25',NULL,FALSE),
 (19,7,2,4,'Choose barcode scanners','Test and select warehouse scanners','Research',480,420,NULL,'2026-10-26','2026-11-07',NULL,FALSE),
 (20,5,2,9,'Write ticket templates','Write responses for common support requests','Documentation',360,390,NULL,'2026-10-15','2026-11-02',NULL,FALSE),
 (21,1,4,3,'Draft old portal FAQ','Update the old portal FAQ','Documentation',180,60,NULL,'2026-08-15','2026-09-10',NULL,TRUE),
 (22,2,4,4,'Compare reporting vendors','Compare outside reporting tools','Research',600,570,NULL,'2026-09-01','2026-09-30','2026-09-29',TRUE),
 (23,5,4,9,'Survey shared inbox users','Ask support staff what slows them down','Research',240,210,NULL,'2026-09-15','2026-10-12','2026-10-09',TRUE),
 (24,6,4,3,'Audit old intranet pages','Flag outdated intranet pages','Documentation',480,450,NULL,'2026-09-20','2026-10-23','2026-10-23',TRUE),
 (25,7,4,4,'Update stock spreadsheet','Keep the legacy stock spreadsheet current','Other',120,90,NULL,'2026-09-15','2026-10-30',NULL,TRUE),
 (26,8,2,3,'Build mobile navigation','Implement responsive navigation and account shortcuts','Feature',780,720,NULL,'2026-11-01','2026-12-10',NULL,FALSE),
 (27,8,2,3,'Optimize mobile checkout','Reduce mobile checkout steps','Improvement',960,900,NULL,'2026-11-08','2026-12-18',NULL,FALSE),
 (28,9,2,3,'Implement multifactor sign-in','Add multifactor authentication','Feature',1080,1020,NULL,'2026-11-10','2027-01-12',NULL,FALSE),
 (29,9,2,3,'Document password recovery','Document and test account recovery','Documentation',420,390,NULL,'2026-11-15','2026-12-20',NULL,FALSE),
 (30,10,2,3,'Publish customer survey','Launch satisfaction survey and prepare reports','Other',540,510,NULL,'2026-12-01','2027-01-08',NULL,FALSE),
 (31,11,2,4,'Prepare regional workshop','Create workshop exercises and slides','Meeting',600,540,NULL,'2026-11-15','2026-12-15',NULL,FALSE),
 (32,11,1,4,'Schedule regional sessions','Schedule the first regional training sessions','Meeting',300,120,NULL,'2026-12-01','2027-01-05',NULL,FALSE),
 (33,12,2,9,'Build ticket auto-routing','Route tickets by category and priority','Feature',900,780,NULL,'2026-11-15','2027-01-20',NULL,FALSE),
 (34,12,1,9,'Create escalation rules','Define escalation thresholds and owners','Improvement',480,180,NULL,'2026-11-20','2027-01-10',NULL,FALSE),
 (35,8,3,3,'Test mobile account profile','Test profile editing on supported devices','Testing',420,410,NULL,'2026-11-01','2026-11-28','2026-11-27',FALSE),
 (36,9,3,3,'Review recovery security','Complete security review of password recovery','Testing',360,350,NULL,'2026-11-10','2026-11-30','2026-11-29',FALSE);

INSERT INTO task_assignment (task_id, assigned_to, assigned_by) VALUES
 (1,5,3),(2,5,3),(2,6,3),(3,6,3),(4,7,4),(5,7,4),(5,12,4),(6,5,2),(7,6,3),
 (8,6,3),(8,17,1),(9,5,3),(9,18,1),(10,7,4),(10,19,1),(11,7,4),(11,20,1),
 (12,7,9),(12,21,1),(13,5,9),(13,17,1),(14,6,9),(14,18,1),(15,6,2),(15,20,1),
 (16,11,3),(16,21,1),(17,13,3),(17,17,1),(18,12,4),(18,18,1),(19,14,4),(19,19,1),
 (20,13,9),(20,20,1),(21,6,3),(21,21,1),(22,7,4),(22,17,1),(23,5,9),(23,18,1),
 (24,11,3),(24,19,1),(25,12,4),(25,20,1),(26,5,3),(26,17,1),(27,6,3),(27,18,1),
 (28,11,3),(28,19,1),(29,15,3),(29,20,1),(30,17,1),(30,21,1),(31,7,4),(31,12,4),
 (32,14,4),(33,13,9),(33,21,1),(34,16,9),(35,18,1),(36,19,1);

INSERT INTO status_change_request
 (task_id, requested_by, requested_status_id, request_note, approval_status)
VALUES
 (2,5,3,'Dashboard feature work is ready for manager review.','Pending'),
 (5,12,3,'The director dashboard configuration is ready for testing.','Pending'),
 (8,6,3,'Billing, sign-in, and profile articles are written.','Pending'),
 (10,7,3,'All three regional feeds ran cleanly for a week.','Pending'),
 (13,5,3,'All open tickets are in the new queue and ready for review.','Pending'),
 (19,14,3,'Scanner recommendation is attached.','Pending'),
 (20,13,3,'All 10 reply templates are ready.','Pending'),
 (26,5,3,'Mobile navigation is complete and passes the responsive review.','Pending'),
 (27,6,3,'Mobile checkout changes are complete and usability-tested.','Pending'),
 (28,11,3,'Multifactor sign-in is configured and ready for approval.','Pending'),
 (29,15,3,'Password recovery steps and reset-link tests are documented.','Pending'),
 (30,17,3,'The customer survey is published and reporting is prepared.','Pending'),
 (31,7,3,'The workshop slides and exercises are ready.','Pending'),
 (33,13,3,'Auto-routing logic is implemented and tested.','Pending'),
 (34,16,3,'Escalation rules are documented and ready for review.','Pending');

INSERT INTO issue
 (project_id, task_id, reported_by, assigned_to, issue_type, issue_name, issue_description, priority, issue_status, start_time, completion_time)
VALUES
 (1,2,5,3,'Bug','Dashboard totals do not refresh','Totals remain cached after changes.','High','Resolved','2026-09-15 08:00:00','2026-09-15 18:00:00'),
 (1,2,6,3,'Issue','Incorrect timezone on activity log','Activity timestamps use the wrong timezone.','Medium','Resolved','2026-09-16 09:00:00','2026-09-17 11:00:00'),
 (1,3,6,3,'Blocker','Security scan cannot start','Scanner credentials are missing.','Critical','Resolved','2026-09-18 07:00:00','2026-09-19 03:00:00'),
 (1,2,5,3,'Bug','Kanban card order resets','Card order is lost after refresh.','Medium','In Progress','2026-09-21 10:00:00',NULL),
 (2,10,7,4,'Bug','North region feed sends duplicates','The regional feed repeats recent records.','High','Resolved','2026-10-27 08:00:00','2026-10-28 14:00:00'),
 (5,13,5,9,'Issue','Old tickets lose attachments','Migrated tickets sometimes omit attachments.','Medium','Resolved','2026-10-30 09:00:00','2026-11-02 10:00:00'),
 (6,16,11,3,'Blocker','No owner for HR pages','The HR content owners have not been identified.','High','Open','2026-11-02 09:00:00',NULL),
 (8,26,17,3,'Issue','Mobile navigation overflow','Some compact layouts overflow at narrow widths.','Medium','In Progress','2026-11-21 09:00:00',NULL),
 (9,28,11,3,'Blocker','MFA provider unavailable','The test provider rejected the callback URL.','Critical','Open','2026-11-23 10:00:00',NULL),
 (12,33,13,9,'Issue','Escalation labels unclear','Support users requested clearer priority labels.','Low','Open','2026-11-25 13:00:00',NULL);

INSERT INTO archive_record
 (project_id, task_id, archived_by, archive_reason, archived_date, restored_date)
VALUES
 (4,NULL,1,'Pilot project retained for reference','2026-04-02 10:00:00',NULL),
 (NULL,7,1,'Pilot feedback task archived','2026-04-02 10:05:00',NULL),
 (NULL,21,3,'Old portal work retained','2026-10-21 09:00:00',NULL),
 (NULL,22,4,'Reporting vendor comparison archived','2026-10-01 10:00:00',NULL),
 (NULL,23,9,'Shared inbox survey archived','2026-10-13 11:00:00',NULL),
 (NULL,24,3,'Old intranet audit archived','2026-10-26 09:30:00',NULL),
 (NULL,25,4,'Legacy stock spreadsheet archived','2026-10-30 12:00:00',NULL);

-- No example records are kept outside this database script.
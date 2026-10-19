/*

-- Reset by deleting user tester and database 
DROP USER IF EXISTS 'tester'@'localhost';
DROP DATABASE IF EXISTS php_mysql_sample_db;


CREATE DATABASE Project_Core;
USE Project_Core;

-- ============================================================
-- Tables with no foreign key dependencies
-- ============================================================

CREATE TABLE Role
(
RoleID INT UNIQUE auto_increment,
RName VARCHAR(255) NOT NULL,
AccessLevel VARCHAR(50) NOT NULL,
RDesc VARCHAR(255) NULL,
CONSTRAINT role_pk PRIMARY KEY (RoleID)
)
;

CREATE TABLE Location
(
LocationID INT UNIQUE auto_increment,
LType VARCHAR(50) NOT NULL,
LName VARCHAR(255) NOT NULL,
City VARCHAR(255) NOT NULL,
State VARCHAR(255) NULL,
Country VARCHAR(255) NOT NULL,
CONSTRAINT loc_pk PRIMARY KEY (LocationID)
)
;

CREATE TABLE Status
(
StatusID INT UNIQUE auto_increment,
SName VARCHAR(50) NOT NULL,
StatusDesc VARCHAR(255) NULL,
CONSTRAINT status_pk PRIMARY KEY (StatusID)
)
;

-- ============================================================
-- Department is created before User because User.DeptID is a
-- mandatory FK to Department, but Department.UserID (the dept
-- head) is an optional FK back to User. UserID is left nullable
-- here with no FK constraint yet -- the constraint is added
-- after the User table exists, once real head assignments are
-- made, avoiding a circular NOT NULL dependency.
-- ============================================================

CREATE TABLE Department
(
DeptID INT UNIQUE auto_increment,
DName VARCHAR(255) NOT NULL,
DeptDesc VARCHAR(255) NULL,
UserID INT NULL,
CONSTRAINT dept_pk PRIMARY KEY (DeptID)
)
;

-- ============================================================
-- User depends on Role, Location, and Department
-- ============================================================

CREATE TABLE User
(
UserID INT UNIQUE auto_increment,
FName VARCHAR(255) NOT NULL,
LName VARCHAR(255) NOT NULL,
Email VARCHAR(255) NOT NULL,
PasswordHash VARCHAR(255) NOT NULL,
UserStatus VARCHAR(50) NOT NULL,
LocationID INT NOT NULL,
RoleID INT NOT NULL,
DeptID INT NOT NULL,
CONSTRAINT user_pk PRIMARY KEY (UserID),
CONSTRAINT user_loc_fk FOREIGN KEY (LocationID) REFERENCES Location(LocationID),
CONSTRAINT user_role_fk FOREIGN KEY (RoleID) REFERENCES Role(RoleID),
CONSTRAINT user_dept_fk FOREIGN KEY (DeptID) REFERENCES Department(DeptID)
)
;

-- Now that User exists, attach the department-head FK on Department
ALTER TABLE Department
ADD CONSTRAINT dept_head_fk FOREIGN KEY (UserID) REFERENCES User(UserID)
;

-- ============================================================
-- Project depends on User (project leader)
-- ============================================================

CREATE TABLE Project
(
ProjectID INT UNIQUE auto_increment,
PName VARCHAR(255) NOT NULL,
PDesc VARCHAR(255) NULL,
Start_Date CHAR(10) NULL,
Due_date CHAR(10) NULL,
Creation_date CHAR(10) NOT NULL,
completed_date CHAR(10) NULL,
IsArchived BOOLEAN NOT NULL DEFAULT FALSE,
UserID INT NOT NULL,
CONSTRAINT proj_pk PRIMARY KEY (ProjectID),
CONSTRAINT proj_user_fk FOREIGN KEY (UserID) REFERENCES User(UserID)
)
;

-- ============================================================
-- Tasks depends on Status, Project, and User (task leader)
-- ============================================================

CREATE TABLE Tasks
(
TaskID INT UNIQUE auto_increment,
TName VARCHAR(255) NOT NULL,
TaskDesc VARCHAR(255) NULL,
Start_Date CHAR(10) NULL,
Due_date CHAR(10) NULL,
Creation_date CHAR(10) NOT NULL,
completed_date CHAR(10) NULL,
StatusID INT NOT NULL,
ProjectID INT NOT NULL,
UserID INT NOT NULL,
CONSTRAINT task_pk PRIMARY KEY (TaskID),
CONSTRAINT task_status_fk FOREIGN KEY (StatusID) REFERENCES Status(StatusID),
CONSTRAINT task_proj_fk FOREIGN KEY (ProjectID) REFERENCES Project(ProjectID),
CONSTRAINT task_user_fk FOREIGN KEY (UserID) REFERENCES User(UserID)
)
;

-- ============================================================
-- AssignedTasks resolves the User <-> Tasks many-to-many
-- ============================================================

CREATE TABLE AssignedTasks
(
UserID INT NOT NULL,
TaskID INT NOT NULL,
CONSTRAINT assigned_pk PRIMARY KEY (UserID, TaskID),
CONSTRAINT assigned_user_fk FOREIGN KEY (UserID) REFERENCES User(UserID),
CONSTRAINT assigned_task_fk FOREIGN KEY (TaskID) REFERENCES Tasks(TaskID)
)
;

-- ============================================================
-- Seed data
-- ============================================================

INSERT INTO Role (RoleID, RName, AccessLevel, RDesc) VALUES
(1, 'Administrator', 'Full', 'Full system access'),
(2, 'Manager', 'Elevated', 'Manages department staff and projects'),
(3, 'Project Lead', 'Elevated', 'Leads one or more projects'),
(4, 'Employee', 'Standard', 'Standard system user'),
(5, 'Contractor', 'Limited', 'Temporary limited access');

INSERT INTO Location (LocationID, LType, LName, City, State, Country) VALUES
(1, 'Office', 'HQ Tower', 'Colorado Springs', 'CO', 'USA'),
(2, 'Office', 'West Campus', 'Denver', 'CO', 'USA'),
(3, 'Remote', 'Remote - East', 'Chicago', 'IL', 'USA'),
(4, 'Office', 'North Branch', 'Seattle', 'WA', 'USA'),
(5, 'Remote', 'Remote - International', 'Toronto', 'ON', 'Canada');

INSERT INTO Status (StatusID, SName, StatusDesc) VALUES
(1, 'Not Started', 'Task has not begun'),
(2, 'In Progress', 'Task is actively being worked on'),
(3, 'Blocked', 'Task is stalled pending a dependency'),
(4, 'In Review', 'Task is complete and awaiting review'),
(5, 'Completed', 'Task is finished');

INSERT INTO Department (DeptID, DName, DeptDesc, UserID) VALUES
(1, 'Engineering', 'Builds and maintains core products', NULL),
(2, 'Marketing', 'Handles branding and outreach', NULL),
(3, 'Sales', 'Manages client accounts and revenue', NULL),
(4, 'Human Resources', 'Manages hiring and staff support', NULL),
(5, 'Finance', 'Handles budgeting and accounting', NULL);

INSERT INTO User (UserID, FName, LName, Email, PasswordHash, UserStatus, LocationID, RoleID, DeptID) VALUES
(1, 'John', 'Doe', 'johndoe@email.com', 'hashed_pw_1', 'Active', 1, 1, 1),
(2, 'Jane', 'Smith', 'janesmith@email.com', 'hashed_pw_2', 'Active', 2, 2, 2),
(3, 'Alice', 'Brown', 'alicebrown@email.com', 'hashed_pw_3', 'Active', 3, 3, 3),
(4, 'Bob', 'Johnson', 'bobjohnson@email.com', 'hashed_pw_4', 'Active', 4, 2, 4),
(5, 'Carol', 'Davis', 'caroldavis@email.com', 'hashed_pw_5', 'Active', 5, 4, 5);

-- Assign department heads now that User rows exist
UPDATE Department SET UserID = 1 WHERE DeptID = 1;
UPDATE Department SET UserID = 2 WHERE DeptID = 2;
UPDATE Department SET UserID = 3 WHERE DeptID = 3;
UPDATE Department SET UserID = 4 WHERE DeptID = 4;
UPDATE Department SET UserID = 5 WHERE DeptID = 5;

INSERT INTO Project (ProjectID, PName, PDesc, Start_Date, Due_date, Creation_date, completed_date, IsArchived, UserID) VALUES
(1, 'Platform Redesign', 'Revamp the core product UI', '2026-01-05', '2026-06-30', '2025-12-15', NULL, FALSE, 1),
(2, 'Q3 Marketing Push', 'Campaign for Q3 product launch', '2026-04-01', '2026-07-15', '2026-03-01', NULL, FALSE, 2),
(3, 'Client Onboarding Revamp', 'Streamline new client setup', '2026-02-10', '2026-05-01', '2026-01-20', '2026-04-28', TRUE, 3),
(4, 'HR Portal Update', 'Update internal HR self-service tools', '2026-03-15', '2026-08-01', '2026-03-01', NULL, FALSE, 4),
(5, 'Budget Forecast Tool', 'Internal tool for finance forecasting', '2026-05-01', '2026-09-30', '2026-04-15', NULL, FALSE, 5);

INSERT INTO Tasks (TaskID, TName, TaskDesc, Start_Date, Due_date, Creation_date, completed_date, StatusID, ProjectID, UserID) VALUES
(1, 'Wireframe review', 'Review updated UI wireframes', '2026-01-10', '2026-01-20', '2026-01-05', '2026-01-19', 5, 1, 1),
(2, 'Draft campaign copy', 'Write copy for Q3 campaign assets', '2026-04-05', '2026-04-20', '2026-04-01', NULL, 2, 2, 2),
(3, 'Migrate onboarding docs', 'Move onboarding materials to new system', '2026-02-15', '2026-03-01', '2026-02-10', '2026-02-28', 5, 3, 3),
(4, 'Build leave request form', 'New self-service leave request form', '2026-03-20', '2026-04-10', '2026-03-15', NULL, 2, 4, 4),
(5, 'Design forecast dashboard', 'Prototype the forecasting dashboard UI', '2026-05-05', '2026-05-25', '2026-05-01', NULL, 1, 5, 5);

INSERT INTO AssignedTasks (UserID, TaskID) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

-- Create the database user the app expects and grant access to the database.
-- This matches the credentials used in connection.inc:
-- mysqli_connect('127.0.0.1', 'tester', 'tester123', 'Project_Core')
CREATE USER IF NOT EXISTS 'tester'@'localhost' IDENTIFIED BY 'tester123';
CREATE USER IF NOT EXISTS 'tester'@'127.0.0.1' IDENTIFIED BY 'tester123';
GRANT ALL PRIVILEGES ON Project_Core.* TO 'tester'@'127.0.0.1';
GRANT ALL PRIVILEGES ON Project_Core.* TO 'tester'@'localhost';
FLUSH PRIVILEGES;
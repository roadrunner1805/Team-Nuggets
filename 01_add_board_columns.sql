-- Run once on a database made from an older 00_full_database.sql.
-- Adds the columns the boards save to: task type, planned and actual minutes, and the manager's note
-- ("Denied: ..." / "Sent back, due ...") on tasks and projects.
-- New databases made from 00_full_database.sql already have them.

USE capstone_pm;

ALTER TABLE task
    ADD COLUMN task_type        VARCHAR(30) NULL AFTER task_description,
    ADD COLUMN planned_minutes  INT UNSIGNED NOT NULL DEFAULT 0 AFTER task_type,
    ADD COLUMN actual_minutes   INT UNSIGNED NOT NULL DEFAULT 0 AFTER planned_minutes,
    ADD COLUMN manager_note     VARCHAR(500) NULL AFTER actual_minutes;

ALTER TABLE project
    ADD COLUMN manager_note     VARCHAR(500) NULL AFTER project_description;

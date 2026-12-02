-- Adds the System Admin login used for development.
--   Email:    admin@nuggets.test
--   Password: nuggetsadmin
-- The password is stored as plain text here so it's easy to read and change. handler.php accepts it
-- and replaces it with a hash the first time the account signs in.
-- Run after 00_full_database.sql. Safe to run more than once: if the account already exists,
-- its password, role and status are reset to the values below.

USE capstone_pm;

INSERT INTO user_account
 (role_id, manager_id, created_by, country_timezone_id, first_name, last_name, email, password_hash, account_status, forgot)
VALUES
 (4, NULL, NULL, 1, 'System', 'Admin', 'admin@nuggets.test', 'nuggetsadmin', 'Active', FALSE)
ON DUPLICATE KEY UPDATE
    role_id        = VALUES(role_id),
    password_hash  = VALUES(password_hash),
    account_status = VALUES(account_status),
    forgot         = VALUES(forgot);

-- =========================================================
-- UNIMASOne Sample / Demonstration Data
-- Run AFTER schema.sql on a NEW / EMPTY unimasone_db database.
-- These are fictional demonstration records, not live UNIMAS data.
-- =========================================================

USE unimasone_db;

START TRANSACTION;

-- 1. USERS
-- TEMPORARY_DEMO_VALUE is a placeholder, NOT a valid login password hash.
-- Real accounts should be created through register.php using password_hash().
INSERT INTO Users (
    user_id,
    user_name,
    user_email,
    user_password_hash,
    user_account_role,
    user_account_status
) VALUES
(1, 'Demo Student One', 'student1@unimas.edu.my', 'TEMPORARY_DEMO_VALUE', 'student', 'active'),
(2, 'Demo Student Two', 'student2@unimas.edu.my', 'TEMPORARY_DEMO_VALUE', 'student', 'active'),
(3, 'Demo Admin', 'admin@unimas.edu.my', 'TEMPORARY_DEMO_VALUE', 'admin', 'active');


-- 2. ORGANIZATIONS
INSERT INTO Organizations (
    organization_id,
    organization_name,
    organization_type,
    organization_status
) VALUES
(1, 'JPK UNIMAS', 'JPK', 'active'),
(2, 'JPF UNIMAS', 'JPF', 'active'),
(3, 'MPP UNIMAS', 'MPP', 'active'),
(4, 'Computer Science Club', 'Club', 'active');


-- 3. EVENTS
INSERT INTO Events (
    event_id,
    event_title,
    event_description,
    event_start_datetime,
    event_end_datetime,
    event_venue,
    event_max_capacity,
    event_fee_amount,
    event_status
) VALUES
(1, 'UNIMAS Technology Day',
 'A student technology and innovation programme.',
 '2026-12-05 09:00:00', '2026-12-05 17:00:00',
 'UNIMAS Main Hall', 200, 0.00, 'published'),

(2, 'Student Leadership Workshop',
 'A workshop to develop student leadership skills.',
 '2026-12-10 08:00:00', '2026-12-10 16:00:00',
 'UNIMAS Meeting Room', 100, 10.00, 'published'),

(3, 'Computer Science Exhibition',
 'An exhibition showcasing student projects.',
 '2026-12-15 09:00:00', '2026-12-15 15:00:00',
 'Faculty Exhibition Area', 150, 5.00, 'draft');


-- 4. ORGANIZATION_MEMBERS
INSERT INTO Organization_Members (
    organization_member_id,
    organization_member_user_id,
    organization_member_organization_id,
    organization_member_role,
    organization_member_membership_status
) VALUES
(1, 1, 1, 'President', 'active'),
(2, 2, 2, 'Secretary', 'active'),
(3, 2, 4, 'Committee Member', 'active');


-- 5. EVENT_ORGANIZATIONS
INSERT INTO Event_Organizations (
    event_organization_id,
    event_organization_event_id,
    event_organization_organization_id
) VALUES
(1, 1, 1),
(2, 1, 4),
(3, 2, 2),
(4, 3, 4);


-- 6. REGISTRATIONS
INSERT INTO Registrations (
    registration_id,
    registration_user_id,
    registration_event_id,
    registration_status
) VALUES
(1, 1, 1, 'confirmed'),
(2, 2, 2, 'pending'),
(3, 1, 2, 'confirmed');


-- 7. PAYMENTS
INSERT INTO Payments (
    payment_id,
    payment_registration_id,
    payment_amount,
    payment_method,
    payment_status,
    payment_transaction_ref,
    payment_date
) VALUES
(1, 2, 10.00, NULL, 'pending', NULL, NULL),
(2, 3, 10.00, 'Online Transfer', 'paid', 'DEMO-TXN-001', '2026-11-28 10:00:00');


-- 8. ANNOUNCEMENTS
INSERT INTO Announcements (
    announcement_id,
    announcement_organization_id,
    announcement_created_by_user_id,
    announcement_event_id,
    announcement_title,
    announcement_content,
    announcement_status,
    announcement_published_at
) VALUES
(1, 1, 1, 1,
 'Technology Day Registration',
 'Registration is now open for UNIMAS Technology Day.',
 'published', '2026-11-28 09:00:00'),

(2, 2, 2, 2,
 'Leadership Workshop Announcement',
 'Students are invited to join the Student Leadership Workshop.',
 'published', '2026-11-28 09:30:00'),

(3, 4, 2, NULL,
 'Club General Announcement',
 'Please check our upcoming club activities.',
 'draft', NULL);

COMMIT;

-- Expected sample record counts:
-- Users: 3
-- Organizations: 4
-- Events: 3
-- Organization_Members: 3
-- Event_Organizations: 4
-- Registrations: 3
-- Payments: 2
-- Announcements: 3
-- Total: 25


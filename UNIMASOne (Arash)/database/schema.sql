-- =========================================================
-- UNIMASOne Database Schema
-- Creates the eight relational tables used by UNIMASOne.
-- Intended for a NEW / EMPTY database.
-- Do not execute over an existing populated database.
-- =========================================================

CREATE DATABASE IF NOT EXISTS unimasone_db
    CHARACTER SET utf8mb4
    COLLATE utf8mb4_unicode_ci;

USE unimasone_db;

-- 1. USERS
CREATE TABLE Users (
    user_id INT UNSIGNED AUTO_INCREMENT,
    user_name VARCHAR(100) NOT NULL,
    user_email VARCHAR(100) NOT NULL UNIQUE,
    user_password_hash VARCHAR(255) NOT NULL,
    user_account_role ENUM('student', 'admin') NOT NULL DEFAULT 'student',
    user_account_status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    user_created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (user_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 2. ORGANIZATIONS
CREATE TABLE Organizations (
    organization_id INT UNSIGNED AUTO_INCREMENT,
    organization_name VARCHAR(100) NOT NULL UNIQUE,
    organization_type ENUM('JPK', 'JPF', 'Club', 'MPP') NOT NULL,
    organization_status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    PRIMARY KEY (organization_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 3. EVENTS
CREATE TABLE Events (
    event_id INT UNSIGNED AUTO_INCREMENT,
    event_title VARCHAR(150) NOT NULL,
    event_description TEXT NOT NULL,
    event_start_datetime DATETIME NOT NULL,
    event_end_datetime DATETIME NULL,
    event_venue VARCHAR(255) NOT NULL,
    event_max_capacity INT UNSIGNED NOT NULL,
    event_fee_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    event_status ENUM('draft', 'published', 'cancelled', 'completed') NOT NULL DEFAULT 'draft',
    event_created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    event_updated_at DATETIME NULL,
    PRIMARY KEY (event_id),
    CONSTRAINT chk_event_capacity CHECK (event_max_capacity > 0),
    CONSTRAINT chk_event_fee CHECK (event_fee_amount >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 4. ORGANIZATION_MEMBERS
-- A user may belong to more than one organization.
CREATE TABLE Organization_Members (
    organization_member_id INT UNSIGNED AUTO_INCREMENT,
    organization_member_user_id INT UNSIGNED NOT NULL,
    organization_member_organization_id INT UNSIGNED NOT NULL,
    organization_member_role VARCHAR(50) NOT NULL,
    organization_member_membership_status ENUM('active', 'inactive') NOT NULL DEFAULT 'active',
    organization_member_joined_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (organization_member_id),
    UNIQUE KEY uq_organization_member (
        organization_member_user_id,
        organization_member_organization_id
    ),
    CONSTRAINT fk_member_user
        FOREIGN KEY (organization_member_user_id)
        REFERENCES Users(user_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_member_organization
        FOREIGN KEY (organization_member_organization_id)
        REFERENCES Organizations(organization_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 5. EVENT_ORGANIZATIONS
-- Junction table for the many-to-many Events-Organizations relationship.
CREATE TABLE Event_Organizations (
    event_organization_id INT UNSIGNED AUTO_INCREMENT,
    event_organization_event_id INT UNSIGNED NOT NULL,
    event_organization_organization_id INT UNSIGNED NOT NULL,
    PRIMARY KEY (event_organization_id),
    UNIQUE KEY uq_event_organization (
        event_organization_event_id,
        event_organization_organization_id
    ),
    CONSTRAINT fk_event_org_event
        FOREIGN KEY (event_organization_event_id)
        REFERENCES Events(event_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE,
    CONSTRAINT fk_event_org_organization
        FOREIGN KEY (event_organization_organization_id)
        REFERENCES Organizations(organization_id)
        ON UPDATE CASCADE
        ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 6. REGISTRATIONS
-- A student can register only once for the same event.
CREATE TABLE Registrations (
    registration_id INT UNSIGNED AUTO_INCREMENT,
    registration_user_id INT UNSIGNED NOT NULL,
    registration_event_id INT UNSIGNED NOT NULL,
    registration_date DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    registration_status ENUM('pending', 'confirmed', 'cancelled') NOT NULL DEFAULT 'pending',
    PRIMARY KEY (registration_id),
    UNIQUE KEY uq_user_event (
        registration_user_id,
        registration_event_id
    ),
    CONSTRAINT fk_registration_user
        FOREIGN KEY (registration_user_id)
        REFERENCES Users(user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_registration_event
        FOREIGN KEY (registration_event_id)
        REFERENCES Events(event_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 7. PAYMENTS
-- One payment record at most per registration.
CREATE TABLE Payments (
    payment_id INT UNSIGNED AUTO_INCREMENT,
    payment_registration_id INT UNSIGNED NOT NULL,
    payment_amount DECIMAL(10,2) NOT NULL,
    payment_method VARCHAR(50) NULL,
    payment_status ENUM('pending', 'paid', 'failed') NOT NULL DEFAULT 'pending',
    payment_transaction_ref VARCHAR(100) NULL,
    payment_date DATETIME NULL,
    PRIMARY KEY (payment_id),
    UNIQUE KEY uq_payment_registration (payment_registration_id),
    UNIQUE KEY uq_payment_transaction_ref (payment_transaction_ref),
    CONSTRAINT fk_payment_registration
        FOREIGN KEY (payment_registration_id)
        REFERENCES Registrations(registration_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


-- 8. ANNOUNCEMENTS
CREATE TABLE Announcements (
    announcement_id INT UNSIGNED AUTO_INCREMENT,
    announcement_organization_id INT UNSIGNED NOT NULL,
    announcement_created_by_user_id INT UNSIGNED NOT NULL,
    announcement_event_id INT UNSIGNED NULL,
    announcement_title VARCHAR(150) NOT NULL,
    announcement_content TEXT NOT NULL,
    announcement_status ENUM('draft', 'published', 'archived') NOT NULL DEFAULT 'draft',
    announcement_published_at DATETIME NULL,
    announcement_created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    announcement_updated_at DATETIME NULL,
    PRIMARY KEY (announcement_id),
    CONSTRAINT fk_announcement_organization
        FOREIGN KEY (announcement_organization_id)
        REFERENCES Organizations(organization_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_announcement_user
        FOREIGN KEY (announcement_created_by_user_id)
        REFERENCES Users(user_id)
        ON UPDATE CASCADE
        ON DELETE RESTRICT,
    CONSTRAINT fk_announcement_event
        FOREIGN KEY (announcement_event_id)
        REFERENCES Events(event_id)
        ON UPDATE CASCADE
        ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- End of schema.
-- Expected tables: Users, Organizations, Events, Organization_Members,
-- Event_Organizations, Registrations, Payments, Announcements.

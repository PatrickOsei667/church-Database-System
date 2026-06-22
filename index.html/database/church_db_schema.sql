-- ============================================================
-- CHURCH MANAGEMENT DATABASE SCHEMA
-- Implements: BRANCH, MEMBER, PASTOR, SERVICE, DONATION,
--             DONATION_ITEM, DEPARTMENT
-- Engine: MySQL 8.0+
--
-- Run this FIRST. Then run seed_data.sql if you want sample
-- records, and refer to queries.sql for useful saved queries.
-- ============================================================

DROP DATABASE IF EXISTS church_db;
CREATE DATABASE church_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE church_db;

-- ------------------------------------------------------------
-- 1. BRANCH
-- ------------------------------------------------------------
CREATE TABLE BRANCH (
    Branch_ID     INT AUTO_INCREMENT PRIMARY KEY,
    Branch_Name   VARCHAR(100) NOT NULL,
    Location      VARCHAR(150) NOT NULL
);

-- ------------------------------------------------------------
-- 2. DEPARTMENT
-- (created before MEMBER since MEMBER references it)
-- ------------------------------------------------------------
CREATE TABLE DEPARTMENT (
    Department_ID    INT AUTO_INCREMENT PRIMARY KEY,
    Department_Name  VARCHAR(100) NOT NULL,
    Leader           VARCHAR(100)
);

-- ------------------------------------------------------------
-- 3. MEMBER
-- Relationship: BRANCH "has" MEMBER (1 branch -> many members, mandatory)
-- Relationship: DEPARTMENT "contains" MEMBER (1 department -> many members, optional)
-- ------------------------------------------------------------
CREATE TABLE MEMBER (
    Member_ID       INT AUTO_INCREMENT PRIMARY KEY,
    Member_Name     VARCHAR(100) NOT NULL,
    Phone           VARCHAR(20),
    Address         VARCHAR(150),
    Branch_ID       INT NOT NULL,
    Department_ID   INT NULL,
    CONSTRAINT fk_member_branch
        FOREIGN KEY (Branch_ID) REFERENCES BRANCH(Branch_ID)
        ON DELETE RESTRICT ON UPDATE CASCADE,
    CONSTRAINT fk_member_department
        FOREIGN KEY (Department_ID) REFERENCES DEPARTMENT(Department_ID)
        ON DELETE SET NULL ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 4. PASTOR
-- Relationship: BRANCH "has/employs" PASTOR (1 branch -> many pastors, mandatory)
-- ------------------------------------------------------------
CREATE TABLE PASTOR (
    Pastor_ID    INT AUTO_INCREMENT PRIMARY KEY,
    Pastor_Name  VARCHAR(100) NOT NULL,
    Phone        VARCHAR(20),
    Branch_ID    INT NOT NULL,
    CONSTRAINT fk_pastor_branch
        FOREIGN KEY (Branch_ID) REFERENCES BRANCH(Branch_ID)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 5. SERVICE
-- Relationship: BRANCH "holds" SERVICE (1 branch -> 0..many services)
-- ------------------------------------------------------------
CREATE TABLE SERVICE (
    Service_ID     INT AUTO_INCREMENT PRIMARY KEY,
    Service_Date   DATE NOT NULL,
    Service_Type   VARCHAR(50) NOT NULL,
    Branch_ID      INT NOT NULL,
    CONSTRAINT fk_service_branch
        FOREIGN KEY (Branch_ID) REFERENCES BRANCH(Branch_ID)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 6. DONATION
-- Relationship: MEMBER "makes" DONATION (1 member -> 0..many donations, optional member)
-- Relationship: BRANCH "records" DONATION (1 branch -> 0..many donations, mandatory branch)
-- ------------------------------------------------------------
CREATE TABLE DONATION (
    Donation_ID     INT AUTO_INCREMENT PRIMARY KEY,
    Donation_Date   DATE NOT NULL,
    Total_Amount    DECIMAL(12,2) NOT NULL DEFAULT 0.00,
    Member_ID       INT NULL,
    Branch_ID       INT NOT NULL,
    CONSTRAINT fk_donation_member
        FOREIGN KEY (Member_ID) REFERENCES MEMBER(Member_ID)
        ON DELETE SET NULL ON UPDATE CASCADE,
    CONSTRAINT fk_donation_branch
        FOREIGN KEY (Branch_ID) REFERENCES BRANCH(Branch_ID)
        ON DELETE RESTRICT ON UPDATE CASCADE
);

-- ------------------------------------------------------------
-- 7. DONATION_ITEM
-- Relationship: DONATION "contains" DONATION_ITEM (1 donation -> 1..many items, mandatory)
-- ------------------------------------------------------------
CREATE TABLE DONATION_ITEM (
    DonationItem_ID  INT AUTO_INCREMENT PRIMARY KEY,
    Donation_ID      INT NOT NULL,
    Donation_Type    VARCHAR(50) NOT NULL,   -- e.g. Tithe, Offering, Pledge, Building Fund
    Amount           DECIMAL(12,2) NOT NULL,
    CONSTRAINT fk_donationitem_donation
        FOREIGN KEY (Donation_ID) REFERENCES DONATION(Donation_ID)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- ============================================================
-- INDEXES (speed up common lookups/joins)
-- ============================================================
CREATE INDEX idx_member_branch         ON MEMBER(Branch_ID);
CREATE INDEX idx_member_department     ON MEMBER(Department_ID);
CREATE INDEX idx_pastor_branch         ON PASTOR(Branch_ID);
CREATE INDEX idx_service_branch        ON SERVICE(Branch_ID);
CREATE INDEX idx_donation_member       ON DONATION(Member_ID);
CREATE INDEX idx_donation_branch       ON DONATION(Branch_ID);
CREATE INDEX idx_donationitem_donation ON DONATION_ITEM(Donation_ID);

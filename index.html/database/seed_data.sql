-- ============================================================
-- SEED DATA — sample/test records for church_db
-- Run church_db_schema.sql FIRST, then run this file.
-- ============================================================

USE church_db;

INSERT INTO BRANCH (Branch_Name, Location) VALUES
('Kumasi Central', 'Adum, Kumasi'),
('Accra Branch', 'East Legon, Accra');

INSERT INTO DEPARTMENT (Department_Name, Leader) VALUES
('Choir', 'Sister Akosua Mensah'),
('Ushering', 'Brother Kwame Boateng'),
('Media', 'Brother Yaw Asante');

INSERT INTO MEMBER (Member_Name, Phone, Address, Branch_ID, Department_ID) VALUES
('Kofi Owusu', '0244123456', 'Asokwa, Kumasi', 1, 1),
('Ama Serwaa', '0201234567', 'Bantama, Kumasi', 1, 2),
('Yaw Darko', '0501122334', 'East Legon, Accra', 2, NULL);

INSERT INTO PASTOR (Pastor_Name, Phone, Branch_ID) VALUES
('Rev. Samuel Owusu', '0277001122', 1),
('Rev. Grace Adjei', '0245667788', 2);

INSERT INTO SERVICE (Service_Date, Service_Type, Branch_ID) VALUES
('2026-06-21', 'Sunday Service', 1),
('2026-06-21', 'Sunday Service', 2),
('2026-06-24', 'Midweek Service', 1);

INSERT INTO DONATION (Donation_Date, Total_Amount, Member_ID, Branch_ID) VALUES
('2026-06-21', 150.00, 1, 1),
('2026-06-21', 80.00, 2, 1),
('2026-06-21', 200.00, NULL, 2);  -- anonymous donation

INSERT INTO DONATION_ITEM (Donation_ID, Donation_Type, Amount) VALUES
(1, 'Tithe', 100.00),
(1, 'Offering', 50.00),
(2, 'Offering', 80.00),
(3, 'Building Fund', 200.00);

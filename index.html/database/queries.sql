-- ============================================================
-- USEFUL QUERIES — church_db
-- These are written as runnable statements (not commented out)
-- so you can highlight any block and run it directly in VS Code.
-- ============================================================

USE church_db;

-- 1. All members of a branch with their department
SELECT m.Member_Name, b.Branch_Name, d.Department_Name
FROM MEMBER m
JOIN BRANCH b ON m.Branch_ID = b.Branch_ID
LEFT JOIN DEPARTMENT d ON m.Department_ID = d.Department_ID;

-- 2. Total donations per branch
SELECT b.Branch_Name, SUM(don.Total_Amount) AS Total_Donations
FROM DONATION don
JOIN BRANCH b ON don.Branch_ID = b.Branch_ID
GROUP BY b.Branch_Name;

-- 3. Breakdown of donation items per donation
SELECT don.Donation_ID, m.Member_Name, di.Donation_Type, di.Amount
FROM DONATION_ITEM di
JOIN DONATION don ON di.Donation_ID = don.Donation_ID
LEFT JOIN MEMBER m ON don.Member_ID = m.Member_ID;

-- 4. All pastors and the branch they serve
SELECT p.Pastor_Name, p.Phone, b.Branch_Name
FROM PASTOR p
JOIN BRANCH b ON p.Branch_ID = b.Branch_ID;

-- 5. Upcoming services per branch (today onward)
SELECT b.Branch_Name, s.Service_Date, s.Service_Type
FROM SERVICE s
JOIN BRANCH b ON s.Branch_ID = b.Branch_ID
WHERE s.Service_Date >= CURDATE()
ORDER BY s.Service_Date;

-- 6. Member count per department
SELECT d.Department_Name, COUNT(m.Member_ID) AS Member_Count
FROM DEPARTMENT d
LEFT JOIN MEMBER m ON m.Department_ID = d.Department_ID
GROUP BY d.Department_Name;

-- 7. Members who have never made a donation
SELECT m.Member_Name, m.Phone
FROM MEMBER m
LEFT JOIN DONATION don ON don.Member_ID = m.Member_ID
WHERE don.Donation_ID IS NULL;

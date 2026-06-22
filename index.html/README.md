# Church Hub Suite — Database

## Folder structure
```
church-hub-suite/
├── database/
│   ├── church_db_schema.sql   <- Run this FIRST: creates the database, tables, indexes
│   ├── seed_data.sql          <- Run SECOND (optional): inserts sample/test records
│   └── queries.sql            <- Reference: useful queries, run any block individually
└── php/
    ├── config/
    │   └── db.php             <- PDO database connection (edit your MySQL password here)
    ├── test_connection.php    <- Open in browser to confirm PHP ↔ MySQL works
    ├── members/
    │   ├── list.php           <- READ: shows all members with branch/department
    │   └── add.php            <- CREATE: form to add a new member
    └── donations/
        ├── list.php           <- READ: all donations, with running grand total
        ├── view.php           <- READ: one donation's line-item breakdown
        └── add.php            <- CREATE: records donation + multiple line items in one transaction
```

## Donations module — how it works

This is the trickiest relationship in the schema, so it's worth explaining:

- A donation can be **anonymous** — the Member dropdown has a blank "Anonymous" option, which saves `Member_ID` as `NULL`.
- A donation always has **one or more line items** (`DONATION_ITEM`), e.g. Tithe + Offering in the same giving. The "+ Add another item" button lets you add as many as needed.
- `Total_Amount` on the `DONATION` row is **calculated automatically** by summing the line items — you never type it directly, so it can never go out of sync with the items.
- Saving uses a **database transaction**: the `DONATION` header and all its `DONATION_ITEM` rows are saved together, or if anything fails, nothing is saved (no orphaned/partial records).

## PHP setup

1. **Edit your DB password**: open `php/config/db.php` and set `$DB_PASS` to your MySQL root password.
2. **Serve the php folder** with a local server. Easiest option — PHP's built-in server:
   ```bash
   cd church-hub-suite/php
   php -S localhost:8000
   ```
3. **Test the connection**: open `http://localhost:8000/test_connection.php` in your browser. You should see "✅ Connection successful!".
4. **Try the members pages**:
   - `http://localhost:8000/members/list.php` — view all members
   - `http://localhost:8000/members/add.php` — add a new member
5. To add CRUD for other tables (Branch, Donation, Service, etc.), copy the pattern in `members/list.php` and `members/add.php` — same structure, just change the table name and fields.

If you're using XAMPP/WAMP/Laragon instead of the built-in PHP server, just place the `php` folder inside your `htdocs`/`www` directory and visit it via `http://localhost/church-hub-suite/php/...` instead.

## How to set up in VS Code

### Option A: Terminal
```bash
mysql -u root -p < database/church_db_schema.sql
mysql -u root -p < database/seed_data.sql
```

### Option B: VS Code MySQL extension
1. Open `database/church_db_schema.sql`, select all (Ctrl+A), right-click → **Run MySQL Query**
2. Then do the same for `database/seed_data.sql`

### Verify it worked
```bash
mysql -u root -p -e "USE church_db; SHOW TABLES;"
```

## Notes
- `Donation.Member_ID` is nullable — allows anonymous donations.
- `Member.Department_ID` is nullable — a member doesn't have to belong to a department.
- `DonationItem.Donation_ID` uses `ON DELETE CASCADE`; the rest use `RESTRICT` to prevent accidental deletion of branches still in use.

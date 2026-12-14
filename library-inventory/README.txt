PROJECT TITLE : Library Book Inventory
COURSE        : CCS112 - Application Development and Emerging Technologies
ACTIVITY      : Prelim Laboratory 2 (CREATE, READ, UPDATE, DELETE)
DOMAIN        : Library Book Inventory
DATABASE NAME : library_inventory   (table: books)
TECHNOLOGIES  : PHP (PDO), MySQL, HTML5, custom CSS3

This continues Laboratory 1. The same database and table are used, with no changes to the
table structure. CREATE and READ still work as before; UPDATE and DELETE were added.

FEATURES
- CREATE: add-book form with server-side validation and prepared INSERT
- READ  : responsive table (cards on mobile), empty-state message, escaped output
- UPDATE: Edit button on every record opens a pre-filled form; saved with a prepared UPDATE
- DELETE: Delete button opens a confirmation page; the deletion is sent by POST and uses a
          prepared DELETE

SETUP INSTRUCTIONS (XAMPP)
1. Start Apache and MySQL in the XAMPP Control Panel.
2. Copy the project folder "library-inventory" to C:\xampp\htdocs\
3. Open http://localhost/phpmyadmin
4. Click Import, choose database/library_inventory.sql, then click Import.
   (Skip this if the database from Laboratory 1 is already imported.)
5. If your MySQL root user has a password, update it in db.php.

RUNNING THE APPLICATION
- Book records page : http://localhost/library-inventory/index.php
- Add book form     : http://localhost/library-inventory/create.php

HOW THE SELECTED RECORD IS IDENTIFIED (UPDATE AND DELETE)
Each book has an auto-increment primary key called id. The Edit and Delete buttons pass it in
the link (edit.php?id=3). The page checks that it is a positive whole number, then fetches the
book with a prepared SELECT. If the id is invalid or no row matches, a "record not found"
message is shown instead of the form. When the form is submitted, the id is sent again in a
hidden field and used in the WHERE clause of the UPDATE or DELETE, so only that one row can be
changed or removed. The id is displayed on the edit form but cannot be edited.

HOW PREPARED STATEMENTS ARE USED
Every query that uses outside values is a PDO prepared statement with named placeholders, e.g.
  UPDATE books SET title = :title, ... WHERE id = :id
  DELETE FROM books WHERE id = :id
The values are given to execute() separately, so user input is never joined into the SQL text.
This prevents SQL injection. PDO emulated prepares are turned off, so MySQL binds the values.

OTHER SECURITY NOTES
- Server-side validation in PHP (same rules as Laboratory 1), including a duplicate ISBN check
  that ignores the book currently being edited.
- All displayed values are escaped with htmlspecialchars() through the e() helper.
- UPDATE and DELETE only run on POST requests. The delete link only opens the confirmation page.
- CSRF token on the create, edit, and delete forms.
- Database errors go to the PHP error log; users only see a friendly message.

VALIDATION RULES
- Title: required, max 150 characters
- Author: required, max 100 characters, letters and basic punctuation only
- ISBN: required, 10 or 13 characters (hyphens allowed), must be unique
- Category / Status: must be one of the dropdown options
- Publication year: whole number, 1000 up to the current year
- Copies: whole number, 1 to 1000

FILE STRUCTURE
index.php                        READ: list of saved books with Edit / Delete
create.php                       CREATE: form, validation, insertion
edit.php                         UPDATE: load record, pre-filled form, save changes
delete.php                       DELETE: confirmation page (GET) and deletion (POST)
db.php                           PDO database connection
functions.php                    helpers: escaping, flash messages, CSRF, validation
book_form.php                    form fields shared by create.php and edit.php
header.php / footer.php          shared page layout (footer.php also has the mobile menu script)
assets/css/style.css             styling and responsive layout
database/library_inventory.sql   database structure and sample data

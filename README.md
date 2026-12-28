Blog System: Final Release
---------------------------------------------------------------------------------------------------------------------------------------

A PHP & MySQL-based blog with user roles (Admin, Editor, User), authentication, CRUD operations, profile management, and responsive UI.

---------------------------------------------------------------------------------------------------------------------------------------

Key Features:<br/>
🔑 Authentication (login with username or mobile + password)<br/>
👤 Roles: Admin, Editor, User<br/>
Admin: Manage all posts & users<br/>
Editor: Add/edit/delete own posts (created by Admin)<br/>
User: View posts only, manage own account<br/>
📂 Account management (update username, name, mobile, password, profile pic)<br/>
📝 CRUD operations for posts<br/>
🔍 Search & pagination<br/>
🔒 Secure with prepared statements, password hashing<br/>
🎨 Responsive UI

---------------------------------------------------------------------------------------------------------------------------------------

Deployment (XAMPP):
Install XAMPP and start Apache & MySQL.

Extract Project:
Copy the project folder into C:/xampp/htdocs/<folder_name>.

Create Database:<br/>
Open http://localhost/phpmyadmin/<br/>
Create DB blog<br/>
Import database.sql (included)<br/>
Configure DB<br/>
Edit config.php if your MySQL credentials differ.

Login:
Visit http://localhost/<folder_name>/

---------------------------------------------------------------------------------------------------------------------------------------

Demo Accounts<br/>
Admin → SKA / SKA@2026<br/>
Editor → Editor1 / Editor@2026<br/>
Editor → Editor2 / Editor@2026<br/>
User → User1 / User@2026<br/>
User → User2 / User@2026<br/>

Roles
Admin creates Editors.
Users register themselves.

---------------------------------------------------------------------------------------------------------------------------------------

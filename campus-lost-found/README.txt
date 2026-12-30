CAMPUS LOST & FOUND

Admin login: admin@campus.test / Admin@123   (change it: register your own account, then in phpMyAdmin set its role to admin and delete this one)

RUN LOCALLY (XAMPP)
1. Drag the campus-lost-found folder into C:\xampp\htdocs
2. Start Apache and MySQL in the XAMPP Control Panel
3. Open http://localhost/phpmyadmin > New > create database campus_lost_found
4. Click that database > Import > choose database/campus_lost_found.sql > Go
5. Open http://localhost/campus-lost-found

DEPLOY (InfinityFree)
1. Create an account and a hosting account with a free subdomain
2. Control panel > MySQL Databases > create one. Note host, database name, username, password
3. Open phpMyAdmin for it > Import > the same SQL file
4. Edit config/db.php with those four values
5. File Manager > open htdocs > upload the CONTENTS of campus-lost-found (including .htaccess files)
6. Open your public URL

TEST CHECKLIST (local and live)
[ ] Register, log out, log in   [ ] Report with photo   [ ] Search and both filters
[ ] Edit, mark returned, delete   [ ] Second student cannot edit the first one's report
[ ] Admin counts, delete user/report   [ ] Phone screen

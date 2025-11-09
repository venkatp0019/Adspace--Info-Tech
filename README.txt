Instructions:
1. Extract to C:\xampp\htdocs\form_project
2. Import user_form.sql into phpMyAdmin (or run SQL)
3. Start Apache & MySQL
4. Open form: http://localhost/form_project/index.html
5. Admin login: http://localhost/form_project/admin_login.php (admin/admin123)
6. Files:
 - db_connect.php (DB credentials set to root/root123)
 - index.html (public form)
 - submit.php (saves data)
 - submit_success.php (success + redirect)
 - admin_login.php (admin auth)
 - admin_dashboard.php (dashboard with edit/save, duplicate, filters, toggle status)
 - update_user.php, duplicate.php, toggle_status.php (backend)

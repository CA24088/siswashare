# SiswaShare

A website for UMPSA students to pass on reusable items (SDG 12).

## Set up on your computer
1. Put this folder in `C:\xampp\htdocs\siswashare`.
2. In phpMyAdmin, create an empty database named `siswashare`, then import `database.sql` into it.
3. Copy `includes/config.example.php` and name the copy `includes/config.php`.
4. Start Apache and MySQL in XAMPP.

## Shared rules
- `includes/auth.php`, `includes/header.php` and `includes/footer.php` are temporary. Qis replaces auth.php. Aqila replaces the header and footer.
- Keep the function names `is_admin()`, `require_admin()` and `e()`.
- Keep the session names `user_id`, `name` and `role`.
- Every page sets `$base` and `$page_title` before it loads the header.
- `dev_login.php` is for testing on your own computer only. Never upload it.

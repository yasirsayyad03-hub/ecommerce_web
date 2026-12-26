# MediCare Hospital Management System

## Local installation (Laragon)
1. Extract this project into `C:\laragon\www\hospital`.
2. Start Apache and MySQL in Laragon.
3. Import `database.sql` through HeidiSQL or phpMyAdmin.
4. Check DB settings in `config.php` (defaults: host 127.0.0.1, database hospital_db, user root, blank password).
5. Visit `http://localhost/hospital/setup.php` and create the first administrator. Use a password of at least 12 characters.
6. Login at `http://localhost/hospital/login.php`.
7. Delete `setup.php` after creating the administrator.

## Modules
Dashboard, admin authentication, patient registration/search, doctor management, appointment booking/status, patient records, doctor schedules, billing, and prescriptions.

## Security note
Uses PDO prepared statements, password_hash/password_verify, session ID regeneration, CSRF tokens and HTML escaping. This is a learning/demo starter, not a production-ready clinical system. Do not use real patient information until you add role-based permissions, audit logs, backups, encryption, HTTPS, robust validation and a privacy/security review.

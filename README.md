# About this project
This project was created to showcase our knowledge databases to create an Animal Shelter System. \

## Connecting to a database
  - Database settings are read from the environment variables `DB_HOST`, `DB_USER`, `DB_PASS` and `DB_NAME`
    (defaults: `localhost`, `root`, `root`, `animal`), plus optional `DB_PORT` and `DB_SOCKET`. Set them in your web server / PHP-FPM environment instead of editing code.
    - **NOTE:** If you are using phpmyadmin all you have to do is add a database that is called animal.
  - Start the server

## Passwords
Passwords are stored with `password_hash()` (the `P_Password` column is `varchar(255)`). `data/load.sql` ships with bcrypt hashes.
If you have an existing database with plaintext passwords, run `ALTER TABLE PROFILE MODIFY P_Password varchar(255) NOT NULL;`.
Legacy plaintext rows are upgraded to a hash automatically the first time that user logs in.

## Getting started
  - Open `index.php` and happy managing! 

## As a user, what can I do?
As a user you can:
  - Like animals
  - Adopt animals
  - Donate to animals
  - View animals
  - Inquiry about animals

## What can admins do then?
Currently no admins can donate, like, adopt, or do anything to each animal. They only tasks they can do is:
  - Edit animal descriptions
  - Add animals to the database
  - Delete animals from the database
  - View all transactions
  - Answer user Inquiries
  - Grant admin privileges to existing users (`grant_admin.php`; regular users cannot self-promote to admin)
  

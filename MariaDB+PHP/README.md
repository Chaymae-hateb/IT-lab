# MariaDB Database Configuration 
In this section of my IT lab, I configured a MariaDB database to store and manage application data securely. The goal was to understand database installation, user and permission management, and how to connect a database to a PHP-based web application. This setup is part of a complete LAMP-style environment on Ubuntu Server.
## Database Installation and Service Management
MariaDB was installed using APT and managed with systemd. The service was enabled to start at boot and verified to ensure proper operation.

**Commands**
- sudo apt update
- sudo apt install mariadb-server -y
- sudo systemctl enable mariadb
- sudo systemctl start mariadb
- sudo systemctl status mariadb

![MariaDB Status](screenshots/mariadb-status.png)
## Database Hardening
After installation, basic security hardening was applied using the MariaDB secure installation process. This included setting a root password, removing anonymous users, disabling remote root login, and deleting test databases. 

**Commands**
- sudo mysql_secure_installation
## Database and User Creation
A dedicated database was created for the web application, along with a separate database user. This user was granted permissions only on the application database, following the principle of least privilege.

**Commands**
````
sudo mariadb 
CREATE DATABASE mydatabase;
CREATE USER 'CHAYMAE1'@'localhost' IDENTIFIED BY 'secure_password';
GRANT ALL PRIVILEGES ON my_app_db.* TO 'app_user'@'localhost';
FLUSH PRIVILEGES;
EXIT;
````
Note: Replace 'secure_password' with a strong password
## Table Structure
A users table was created to store registered users. The table includes unique fields for usernames ,as well as a password field designed to store hashed passwords. A timestamp column was added to track account creation time.

![Table Structure](screenshots/describe-users.png)
## PHP and MariaDB Integration
PHP was connected to MariaDB using the MySQLi extension. A dedicated database connection file was created and included in the application where needed.

 ![Login Page ](screenshots/Login-page.png)
## User Registration and Authentication
A simple registration and login system was implemented using PHP. User passwords are never stored in plain text; instead, they are securely hashed using PHP’s password_hash() function. During login, passwords are verified using password_verify(), ensuring secure authentication.

![Login Page ](screenshots/registration.png)
## Testing and Verification
The database connection and authentication system were tested by registering users through the web interface and verifying that login works correctly with valid credentials. Invalid login attempts were also tested to confirm proper error handling.

**Screenshots of successful registration and login tests**

![Users ](screenshots/users.png)
![Login Successful ](screenshots/Login-succesful.png)
![Login Failed ](screenshots/Login-failed.png)
## What I Learned
Through this section, I learned how to install and secure a MariaDB server, manage databases and users, and connect a database to a PHP application. I also gained practical experience with password hashing, prepared statements, and basic authentication logic. This helped me better understand how backend services work together in a real Linux server environment.
## NOTE !
**Full PHP scripts for login and Registration are available in the scripts/ directory**


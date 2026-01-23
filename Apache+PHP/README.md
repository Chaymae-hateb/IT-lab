# Apache Web Server
In this section, I configured the Apache web server on Ubuntu Server.
The goal was to host a basic website, understand Apache’s directory structure, manage permissions, and integrate PHP for dynamic content.
## Installation & Service Management
Apache was installed using the APT package manager.
The service was enabled and managed using systemd to ensure it starts automatically on boot.
**Commands**
- sudo apt install apache2
- sudo systemctl start apache2
- sudo systemctl enable apache2
## Testing Apache
After installation, Apache was tested by accessing the server from a browser using the virtual machine’s IP address.
The default Apache page confirmed that the service and network configuration were working correctly.
(U can change the script in /var/www/html/index.html just like i did)
![Apache Default Page](screenshots/Apache2-Default-Page.png)
## Check Apache activity command
- systemctl status apache2.service
![Apache Activity](screenshots/apache-activity.png)
## File Permissions 
File ownership and permissions were adjusted to follow best practices.
The web directory is owned by the www-data user and group, and permissions were set to allow safe read and execute access.
- sudo chown -R www-data:www-data /var/www/html (-R=  aplly to all files and subfolders)
- sudo chmod -R 755 /var/www/html
## Install PHP
PHP support was added to Apache to allow dynamic web content.

**Commands**
- sudo apt update
- sudo apt install php libapache2-mod-php php-mysql -y

**Restart Apache:**
- sudo systemctl restart apache2
A test PHP file was created to verify that PHP was correctly interpreted by the web server. 

**Test**
![PHP Test](screenshots/php-page.png)
## HTTPS Configuration (Self-Signed Certificate)
To secure web traffic, HTTPS was configured on the Apache web server using a self-signed SSL certificate.

**Certificate Creation**
- sudo openssl req -x509 -nodes -days 365  -keyout /etc/ssl/private/selfsigned.key -out /etc/ssl/certs/selfsigned.crt
This command created:
- A private key
- A public certificate valid for one year

**Apache SSL Configuration**
enables HTTPS
- sudo a2enmod ssl

**Apache restart**
- systemctl restart apache2.service

**Test**
![HTTPS Test](screenshots/https-php.png)
## Automatic HTTPS Redirection
- sudo a2enmod rewrite
- sudo systemctl restart apache2.service

**update Apache Site Configuration**
using VirtualHost redirect:
vi /etc/apache2/sites-available/000-default.conf

**Content**
````
<VirtualHost *:80>
    ServerName 192.168.174.128
    Redirect "/" "https://192.168.174.128/"
</VirtualHost>
````
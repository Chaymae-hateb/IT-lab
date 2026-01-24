# It-lab Chaymae Hateb
this lab demonstrates a IT lab project built on Ubuntu Server setup with DHCP/ Static IP configuration, Appache, PHP, MariaDB, Monitoring und Backup scripts and Glances  
The goal of this lab is to demonstrate practical skills in Linux system administration, networking, web services, databases, security, automation, and monitoring.
## LAB ARCHITECTURE 
![Network Diagram](Images/network-diagram.png)
The lab runs on a virtual machine using NAT networking, allowing internet access while keeping the system isolated from the host network.
- A static IP address was configured to ensure stable access to services such as Apache and MariaDB.
- Operating System: Ubuntu Server
- Virtualization: Virtual Machine (NAT mode)
- Gateway: 192.168.174.2
- Ubuntu Server IP: 192.168.174.128
## Repository Structure
The repository is organized into separate modules to keep the documentation clear and structured:
- Networking/ : Network configuration and troubleshooting
- Apache+PHP/ : Web server, PHP, and HTTPS configuration
- MariaDB +PHP/ : Database setup and authentication
- Monitoring+Automation/ : Monitoring, service checks, and automation
## Apache Web Server 
**Apache is used as the main web server in this lab.**
It serves static and dynamic web pages and acts as the entry point to the PHP application.
- Runs on port 80
- Serves files from /var/www/html
- Integrated with PHP for dynamic content
- Accessible via the VM IP address
## PHP
**PHP is used to build a simple authentication system that includes:**
- User registration
- Login and logout
- Session handling
- Secure password verification
- The application connects directly to MariaDB and validates users based on stored credentials.
## MariaDB Database 
**MariaDB is used as the database backend. It stores user information securely and separates database users from system users.**
- Dedicated database for the application
- Separate MariaDB user with limited privileges
- Passwords stored using hashing, not plain text
## Security Measures

**Security was an important part of this lab.The following practices were implemented:**
- Password hashing using password_hash() (bcrypt)
- Password verification using password_verify()
- No plain-text passwords stored
- Database access restricted by user privileges
- SSH access used for server administration
## Automation & Backups
**To ensure reliability, automatic database backups were configured using shell scripts and cron jobs.**
- Automated MariaDB backups
- Scheduled execution via cron
- Backup logs for tracking success or failure
- Backups stored in a dedicated directory
## Monitoring
**Basic system monitoring was implemented to track server health and performance.**
- CPU usage monitoring
- Disk usage monitoring
- Logging of system status
- Tools used: shell scripts and Glances
## Challenges & Lessons Learned
**During this lab, I faced multiple challenges, including:**
- Static IP and DNS issues: Learned how to troubleshoot network configuration
- MariaDB authentication: Learned the importance of user privileges, hashed passwords, and troubleshooting access errors.
- PHP and database integration: Learned how to connect PHP applications securely to MariaDB and handle login/registration logic.
- System automation: Implemented scripts for backups and monitoring, understanding cron jobs and logging.
- Version compatibility issues: Experienced package installation and update problems, learning to manage apt/dpkg properly.
These challenges helped me gain confidence in server administration, web service deployment, and problem-solving skills.
## Future Improvements
**This lab will continue to evolve. Planned improvements include:**
- Firewall configuration and hardening using UFW
- Additional security enhancements for Apache and MariaDB
- Containerization of services using Docker
Exploration of cloud-based deployment concepts

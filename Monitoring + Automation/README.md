# Monitoring and Automation
In this section of my IT lab, I implemented system monitoring and automation on an Ubuntu Server. The goal was to monitor system health, ensure critical services are running, and automate administrative tasks such as backups. This reflects real-world Linux system administration practices.
## Overview of the Monitoring Setup
The monitoring setup consists of three complementary components:
- Real-time system monitoring using Glances
- Automated backups using shell scripts and cron jobs
- Service monitoring to check the status of Apache and MariaDB

Together, these components provide visibility into system performance, service availability, and data protection.
## System Monitoring with Glances
Glances was used to monitor system resources in real time. It provides an overview of CPU usage, memory consumption, disk usage, network activity, and running processes. This allows quick detection of abnormal behavior or resource bottlenecks.
**Glances was tested directly in the terminal to verify that system metrics were displayed correctly.**

![Glances Interface](screenshots/glances-interface.png)
## Service Monitoring (Apache,MariaDB and System Resource )
In addition to system monitoring, a custom shell script was created to monitor the status of critical services. The script checks whether Apache and MariaDB are active and reports their status. This helps detect service failures early and ensures that the core components of the web stack remain available.

![Monitoring ](screenshots/monitoring.png)
**Monitoring and backup script are stored in scripts/ directory**
## Backup Automation
To automate backups, a shell script was created to back up both web server files and the MariaDB database. Automating backups reduces the risk of data loss and ensures data can be restored if necessary.
The backup script performs the following tasks:
- Creates a backup directory if it does not exist
- Archives web server files
- Creates a database dump
- Adds a timestamp to each backup file

![Backups](screenshots/backups.png)
## Task Scheduling with Cron
Cron jobs were configured to automate the execution of backup scripts at scheduled times. This ensures that backups are created regularly without manual intervention, even after system reboots.
## What I Learned
Through this section, I learned how to monitor a Linux server in real time, verify the status of critical services, automate backups using shell scripting, and schedule tasks with cron. This improved my understanding of proactive system maintenance and reliability.

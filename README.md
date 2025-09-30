# SSL Monitor 🛡️

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)  
[![GitHub issues](https://img.shields.io/github/issues/egidiomagno/ssl-monitor)](https://github.com/egidiomagno/ssl-monitor/issues)  
[![GitHub stars](https://img.shields.io/github/stars/egidiomagno/ssl-monitor)](https://github.com/egidiomagno/ssl-monitor/stargazers)

A **PHP & MySQL SSL certificate monitoring system**. Tracks SSL certificates for multiple websites, checks expiration dates, and sends alerts when certificates are about to expire.

---

## Features

- Store SSL certificate details in MySQL (`cert_status` table)  
- Track fields: `host`, `common_name`, `issuer`, `valid_from`, `valid_to`, `days_left`, `last_checked`, `last_alert_sent`  
- Automatically update `last_checked` timestamps  
- Calculate `days_left` until certificate expiry  
- Send alerts when certificates are about to expire  
- Extendable for multiple websites  

---

## Database Schema

Table: `cert_status`

| Column           | Type         | Description                        |
|-----------------|-------------|------------------------------------|
| id              | INT         | Primary key                         |
| site_id         | INT         | Related site ID                     |
| host            | VARCHAR     | Domain name                          |
| common_name     | VARCHAR     | Certificate common name             |
| issuer          | VARCHAR     | Certificate issuer                  |
| valid_from      | DATETIME    | Certificate start date              |
| valid_to        | DATETIME    | Certificate expiry date             |
| days_left       | INT         | Days remaining until expiry         |
| last_checked    | DATETIME    | Last time certificate was checked   |
| last_alert_sent | DATETIME    | Last alert sent                     |

---

## Installation

1. Clone the repository:

```bash
git clone https://github.com/yourusername/ssl-monitor.git
cd ssl-monitor
Create the database and table:

sql
Copy code
CREATE DATABASE ssl_monitor;
USE ssl_monitor;

CREATE TABLE cert_status (
    id INT AUTO_INCREMENT PRIMARY KEY,
    site_id INT,
    host VARCHAR(255),
    common_name VARCHAR(255),
    issuer VARCHAR(255),
    valid_from DATETIME,
    valid_to DATETIME,
    days_left INT,
    last_checked DATETIME,
    last_alert_sent DATETIME
);
Configuration
Edit config.php with your database credentials:

php
Copy code
<?php
$config = [
    'db_host' => 'localhost',
    'db_name' => 'ssl_monitor',
    'db_user' => 'root',
    'db_pass' => '',
    'db_charset' => 'utf8mb4'
];
?>
Usage
Add a certificate:

sql
Copy code
INSERT INTO cert_status 
(site_id, host, common_name, issuer, valid_from, valid_to, days_left, last_checked, last_alert_sent)
VALUES 
(9, 'example.com', 'R-TiMORCA', 'Your_CA_Name', '2025-09-30 15:00:00', '2027-09-29 09:21:07', 729, NOW(), NULL);
Update a certificate:

sql
Copy code
UPDATE cert_status
SET
    host = 'example.com',
    common_name = 'R-TiMORCA',
    issuer = 'Your_CA_Name',
    valid_from = '2025-09-30 15:00:00',
    valid_to = '2027-09-29 09:21:07',
    days_left = 729,
    last_checked = NOW(),
    last_alert_sent = NULL
WHERE id = 33;
Check expiring certificates:

sql
Copy code
SELECT * FROM cert_status WHERE days_left < 30;
Optional Enhancements
Automate daily checks using a cron job

Send email alerts for certificates nearing expiry

Build a dashboard using PHP/Chart.js for visualization

License
This project is licensed under the MIT License. See LICENSE file for details.







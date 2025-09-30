# SSL Monitor 🛡️

[![License: MIT](https://img.shields.io/badge/License-MIT-blue.svg)](LICENSE)  
[![GitHub issues](https://img.shields.io/github/issues/yourusername/ssl-monitor)](https://github.com/yourusername/ssl-monitor/issues)  
[![GitHub stars](https://img.shields.io/github/stars/yourusername/ssl-monitor)](https://github.com/yourusername/ssl-monitor/stargazers)

A simple **PHP & MySQL SSL certificate monitoring system**. Tracks SSL certificates for multiple websites, checks expiration dates, and sends alerts when a certificate is about to expire.

## Features

- Store SSL certificate details in MySQL (`cert_status` table)  
- Track fields: `host`, `common_name`, `issuer`, `valid_from`, `valid_to`, `days_left`, `last_checked`, `last_alert_sent`  
- Automatically update `last_checked` timestamps  
- Calculate `days_left` until certificate expiry  
- Send alerts for certificates that are about to expire  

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

## Installation

1. Clone the repository:

```bash
git clone https://github.com/yourusername/ssl-monitor.git
cd ssl-monitor

-- Create tables
CREATE TABLE sites (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    name TEXT NOT NULL,
    host TEXT NOT NULL,
    port INTEGER NOT NULL DEFAULT 443,
    notify_days INTEGER NOT NULL DEFAULT 30,
    active INTEGER NOT NULL DEFAULT 1
);

CREATE TABLE cert_status (
    id INTEGER PRIMARY KEY AUTOINCREMENT,
    site_id INTEGER NOT NULL,
    host TEXT,
    common_name TEXT,
    issuer TEXT,
    valid_from DATETIME,
    valid_to DATETIME,
    days_left INTEGER,
    last_checked DATETIME,
    last_alert_sent DATETIME,
    FOREIGN KEY (site_id) REFERENCES sites(id) ON DELETE CASCADE
);

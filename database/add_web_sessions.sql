-- Apply once to an existing database before enabling COFFEE_SESSION_STORE=database.
CREATE TABLE IF NOT EXISTS web_sessions (
    session_id VARBINARY(128) PRIMARY KEY,
    payload MEDIUMBLOB NOT NULL,
    expires_at DATETIME NOT NULL,
    INDEX (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE site_uploads (
    file_key VARCHAR(64) PRIMARY KEY,
    purpose VARCHAR(10) NOT NULL,
    mime VARCHAR(100) NOT NULL,
    content MEDIUMBLOB NOT NULL
) ENGINE=InnoDB;

CREATE TABLE admin_sessions (
    token_hash CHAR(64) PRIMARY KEY,
    user_id INT NOT NULL,
    expires_at DATETIME NOT NULL,
    INDEX (expires_at),
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
) ENGINE=InnoDB;

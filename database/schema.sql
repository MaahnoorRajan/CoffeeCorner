-- Import once into an empty coffee_corner database.
CREATE TABLE users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(254) NOT NULL UNIQUE,
    password_hash VARCHAR(255) NOT NULL,
    role ENUM('customer','staff') NOT NULL DEFAULT 'customer'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE web_sessions (
    session_id VARBINARY(128) PRIMARY KEY,
    payload MEDIUMBLOB NOT NULL,
    expires_at DATETIME NOT NULL,
    INDEX (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE menu_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(80) NOT NULL UNIQUE,
    category VARCHAR(40) NOT NULL,
    description VARCHAR(255) NOT NULL,
    base_price_kgs SMALLINT UNSIGNED NOT NULL,
    available BOOLEAN NOT NULL DEFAULT TRUE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    item_id INT UNSIGNED NOT NULL,
    item_name_snapshot VARCHAR(80) NOT NULL,
    size ENUM('small','medium','large') NOT NULL,
    milk ENUM('regular','oat','almond') NOT NULL,
    syrup ENUM('none','vanilla','caramel') NOT NULL,
    quantity TINYINT UNSIGNED NOT NULL CHECK (quantity BETWEEN 1 AND 5),
    unit_price_kgs INT UNSIGNED NOT NULL,
    total_kgs INT UNSIGNED NOT NULL,
    status ENUM('placed','preparing','ready','collected','cancelled') NOT NULL DEFAULT 'placed',
    reward_tokens SMALLINT UNSIGNED NOT NULL DEFAULT 0,
    spent_tokens INT UNSIGNED NOT NULL DEFAULT 0,
    pickup_at DATETIME NULL,
    preparation VARCHAR(200) NULL,
    request_key CHAR(64) NOT NULL UNIQUE,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (item_id) REFERENCES menu_items(id),
    CHECK (total_kgs = unit_price_kgs * quantity)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE cafe_tables (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    label VARCHAR(40) NOT NULL UNIQUE,
    seats TINYINT UNSIGNED NOT NULL CHECK (seats > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE reservations (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    table_id INT UNSIGNED NOT NULL,
    slot_start DATETIME NOT NULL,
    party_size TINYINT UNSIGNED NOT NULL CHECK (party_size > 0),
    UNIQUE (table_id, slot_start),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (table_id) REFERENCES cafe_tables(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO menu_items (name, category, description, base_price_kgs, available) VALUES
('Cappuccino','Coffee','Espresso, steamed milk and foam.',190,1),
('Latte','Coffee','Espresso with a generous pour of milk.',230,1),
('Masala Chai','Tea','Spiced black tea brewed with milk.',100,1),
('Mocha','Coffee','Espresso and chocolate.',165,0);

INSERT IGNORE INTO menu_items (name,category,description,base_price_kgs,available) VALUES
('Americano','Coffee','Espresso lengthened with water.',150,1),
('Flat White','Coffee','Double espresso with silky microfoam.',210,1),
('Espresso','Coffee','A short concentrated espresso.',120,1),
('Cortado','Coffee','Equal parts espresso and steamed milk.',180,1),
('Caramel Macchiato','Coffee','Layered milk and espresso with caramel.',250,1),
('Matcha Latte','Tea','Whisked matcha with milk.',240,1),
('Earl Grey','Tea','Black tea scented with bergamot.',110,1),
('Mint Tea','Tea','A refreshing mint infusion.',100,1),
('Ginger Lemon Tea','Tea','A warming ginger and lemon infusion.',130,1);

INSERT INTO cafe_tables (label, seats) VALUES ('Window',2),('Corner',4),('Shared',6);

INSERT IGNORE INTO cafe_tables (label,seats) VALUES ('Fern',2),('Roaster',4),('Atrium',6),('Bistro',2),('Garden',4),('Booth',6);

CREATE TABLE IF NOT EXISTS events_event (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(120) NOT NULL,
    description LONGTEXT NOT NULL,
    starts_at DATETIME(6) NOT NULL,
    capacity SMALLINT UNSIGNED NOT NULL,
    published BOOLEAN NOT NULL DEFAULT FALSE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS events_rsvp (
    id BIGINT AUTO_INCREMENT PRIMARY KEY,
    event_id BIGINT NOT NULL,
    name VARCHAR(80) NOT NULL,
    email VARCHAR(254) NOT NULL,
    created_at DATETIME(6) NOT NULL,
    UNIQUE (event_id,email),
    FOREIGN KEY (event_id) REFERENCES events_event(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

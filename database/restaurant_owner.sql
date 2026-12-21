USE foodexpress;

CREATE TABLE IF NOT EXISTS restaurant_owner (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ownername VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL UNIQUE,
    phone VARCHAR(20) NOT NULL,
    nid VARCHAR(20) NOT NULL,
    restaurant_name VARCHAR(100) NOT NULL,
    cuisine VARCHAR(30) NOT NULL,
    services VARCHAR(100) NOT NULL,
    area VARCHAR(30) NOT NULL,
    open_time TIME NOT NULL,
    close_time TIME NOT NULL,
    min_order INT NOT NULL DEFAULT 0,
    logo VARCHAR(255) NOT NULL,
    payout_method VARCHAR(20) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

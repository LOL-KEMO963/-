CREATE DATABASE IF NOT EXISTS csit_test
CHARACTER SET utf8mb4
COLLATE utf8mb4_general_ci;

USE csit_test;

CREATE TABLE users (
    id INT(11) NOT NULL AUTO_INCREMENT,
    full_name VARCHAR(100) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY email (email)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE tests (
    id INT(11) NOT NULL AUTO_INCREMENT,
    user_id INT(11) NOT NULL,

    specialization VARCHAR(100) DEFAULT NULL,
    total_questions INT(11) DEFAULT NULL,
    correct_answers INT(11) DEFAULT NULL,
    score INT(11) DEFAULT NULL,

    cs_percent INT(11) DEFAULT NULL,
    is_percent INT(11) DEFAULT NULL,
    cyber_percent INT(11) DEFAULT NULL,
    medical_percent INT(11) DEFAULT NULL,

    time_spent_seconds INT(11) DEFAULT NULL,

    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,

    PRIMARY KEY (id),
    KEY user_id (user_id),

    CONSTRAINT fk_tests_user
        FOREIGN KEY (user_id)
        REFERENCES users(id)
        ON DELETE CASCADE
        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Pig Bank. Import into an empty MySQL/MariaDB database selected in phpMyAdmin.
SET NAMES utf8mb4;

CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    phone VARCHAR(12) NOT NULL UNIQUE,
    full_name VARCHAR(120) NOT NULL,
    role VARCHAR(20) NOT NULL,
    code_hash VARCHAR(255) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    CHECK (phone REGEXP '^[+]7[0-9]{10}$'),
    CHECK (CHAR_LENGTH(TRIM(full_name)) > 0),
    CHECK (role IN ('CLIENT', 'EMPLOYEE'))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE deposits (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(64) NOT NULL UNIQUE,
    name VARCHAR(120) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE deposit_terms (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    deposit_id BIGINT UNSIGNED NOT NULL,
    version INT UNSIGNED NOT NULL,
    rate_bps INT UNSIGNED NOT NULL,
    min_amount_kopecks BIGINT UNSIGNED NOT NULL,
    max_amount_kopecks BIGINT UNSIGNED NOT NULL,
    min_term_months INT UNSIGNED NOT NULL,
    max_term_months INT UNSIGNED NOT NULL,
    published_by BIGINT UNSIGNED NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE (deposit_id, version),
    FOREIGN KEY (deposit_id) REFERENCES deposits(id),
    FOREIGN KEY (published_by) REFERENCES users(id),
    CHECK (version >= 1),
    CHECK (rate_bps BETWEEN 0 AND 10000),
    CHECK (min_amount_kopecks >= 1 AND max_amount_kopecks BETWEEN min_amount_kopecks AND 1000000000),
    CHECK (min_term_months >= 1 AND max_term_months BETWEEN min_term_months AND 36)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE applications (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    terms_id BIGINT UNSIGNED NOT NULL,
    amount_kopecks BIGINT UNSIGNED NOT NULL,
    term_months INT UNSIGNED NOT NULL,
    income_kopecks BIGINT UNSIGNED NOT NULL,
    total_kopecks BIGINT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX applications_owner (user_id, id),
    FOREIGN KEY (user_id) REFERENCES users(id),
    FOREIGN KEY (terms_id) REFERENCES deposit_terms(id),
    CHECK (amount_kopecks BETWEEN 1 AND 1000000000),
    CHECK (term_months BETWEEN 1 AND 36),
    CHECK (income_kopecks <= 3000000000),
    CHECK (total_kopecks = amount_kopecks + income_kopecks)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE application_status_events (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    application_id BIGINT UNSIGNED NOT NULL,
    actor_user_id BIGINT UNSIGNED NOT NULL,
    status VARCHAR(20) NOT NULL,
    reason VARCHAR(500) NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX application_events_latest (application_id, id),
    FOREIGN KEY (application_id) REFERENCES applications(id),
    FOREIGN KEY (actor_user_id) REFERENCES users(id),
    CHECK (status IN ('NEW', 'IN_WORK', 'APPROVED', 'REJECTED', 'CANCELLED')),
    CHECK (status <> 'REJECTED' OR COALESCE(CHAR_LENGTH(TRIM(reason)), 0) > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE SQL SECURITY INVOKER VIEW v_applications_current AS
SELECT a.*, t.deposit_id, t.version AS terms_version, t.rate_bps,
    (SELECT e.status FROM application_status_events AS e
        WHERE e.application_id = a.id ORDER BY e.id DESC LIMIT 1) AS status,
    (SELECT e.actor_user_id FROM application_status_events AS e
        WHERE e.application_id = a.id AND e.status = 'IN_WORK'
        ORDER BY e.id DESC LIMIT 1) AS employee_id
FROM applications AS a
JOIN deposit_terms AS t ON t.id = a.terms_id;

INSERT INTO deposits (id, code, name) VALUES (1, 'standard', 'Стандартный вклад');
INSERT INTO deposit_terms (
    deposit_id, version, rate_bps, min_amount_kopecks, max_amount_kopecks,
    min_term_months, max_term_months
) VALUES (1, 1, 1500, 100000, 1000000000, 1, 36);

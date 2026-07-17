-- ============================================================
-- Neon Festival — schema additions to support real ticket booking
-- Run this against the-- ============================================================
-- Neon Festival — additive schema (v2)
-- Built to match the ACTUAL `the_concert` database structure:
--   users(user_id), artists(artist_id), concerts(concert_id),
--   venues(venue_id), zones(zone_id), orders(order_id),
--   order_items(item_id)
-- Adds: tickets, payments, ticket_transfers, queue_sessions
-- Safe to re-run (column adds are guarded; tables use IF NOT EXISTS).
-- ============================================================

DELIMITER $$

DROP PROCEDURE IF EXISTS neon_add_column_if_missing $$
CREATE PROCEDURE neon_add_column_if_missing(
  IN p_table  VARCHAR(64),
  IN p_column VARCHAR(64),
  IN p_ddl    VARCHAR(512)
)
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = p_table
      AND COLUMN_NAME  = p_column
  ) THEN
    SET @ddl = CONCAT('ALTER TABLE `', p_table, '` ADD COLUMN ', p_ddl);
    PREPARE stmt FROM @ddl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END $$

DELIMITER ;

-- ------------------------------------------------------------
-- 1) Payments — one row per payment attempt on an order
--    (Booking Payment / Booking Success flows)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS payments (
  payment_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  order_id     INT UNSIGNED NOT NULL,
  method       ENUM('credit_card','promptpay','truemoney','bank_transfer') NOT NULL,
  amount       DECIMAL(12,2) NOT NULL,
  status       ENUM('pending','success','failed') NOT NULL DEFAULT 'pending',
  paid_at      TIMESTAMP NULL DEFAULT NULL,
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  KEY idx_payment_order (order_id),
  CONSTRAINT fk_payment_order FOREIGN KEY (order_id) REFERENCES orders(order_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='การชำระเงินของแต่ละ order';

-- ------------------------------------------------------------
-- 2) Tickets — one row per physical ticket generated from an order_item
--    (Booking Success / Ticket Management flows)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS tickets (
  ticket_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  item_id       INT UNSIGNED NOT NULL COMMENT 'ref order_items.item_id (which order+zone this ticket belongs to)',
  ticket_code   VARCHAR(20) NOT NULL,
  seat_label    VARCHAR(20) DEFAULT NULL COMMENT 'e.g. GA-A1, optional if zone has no fixed seating',
  owner_user_id INT UNSIGNED NOT NULL COMMENT 'current holder — changes when a transfer is accepted',
  status        ENUM('valid','transferred','used','cancelled') NOT NULL DEFAULT 'valid',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  UNIQUE KEY uq_ticket_code (ticket_code),
  KEY idx_ticket_item (item_id),
  KEY idx_ticket_owner (owner_user_id),
  CONSTRAINT fk_ticket_item  FOREIGN KEY (item_id)       REFERENCES order_items(item_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_ticket_owner FOREIGN KEY (owner_user_id) REFERENCES users(user_id)        ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ตั๋วรายใบ ต่อจาก order_items';

-- ------------------------------------------------------------
-- 3) Ticket transfers — "ส่งตั๋วให้เพื่อน" (Receiver Flow)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS ticket_transfers (
  transfer_id   INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ticket_id     INT UNSIGNED NOT NULL,
  from_user_id  INT UNSIGNED NOT NULL,
  to_email      VARCHAR(255) NOT NULL,
  status        ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  responded_at  TIMESTAMP NULL DEFAULT NULL,
  KEY idx_transfer_ticket (ticket_id),
  KEY idx_transfer_from (from_user_id),
  CONSTRAINT fk_transfer_ticket FOREIGN KEY (ticket_id)    REFERENCES tickets(ticket_id) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_transfer_from   FOREIGN KEY (from_user_id) REFERENCES users(user_id)     ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='คำขอโอนตั๋ว';

-- ------------------------------------------------------------
-- 4) Queue sessions — Queue Simulation flow
--    (virtual waiting room before a concert goes on sale)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS queue_sessions (
  queue_id     INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  user_id      INT UNSIGNED NOT NULL,
  concert_id   INT UNSIGNED NOT NULL,
  position     INT UNSIGNED NOT NULL,
  status       ENUM('waiting','active','expired','completed') NOT NULL DEFAULT 'waiting',
  joined_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  activated_at TIMESTAMP NULL DEFAULT NULL,
  UNIQUE KEY uq_queue_user_concert (user_id, concert_id),
  KEY idx_queue_concert (concert_id),
  CONSTRAINT fk_queue_user    FOREIGN KEY (user_id)    REFERENCES users(user_id)       ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT fk_queue_concert FOREIGN KEY (concert_id) REFERENCES concerts(concert_id) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci COMMENT='ห้องรอคิวก่อนเปิดขายบัตร';

-- ------------------------------------------------------------
-- 5) orders — add payment_method snapshot for quick lookup
--    (optional convenience column, actual detail lives in `payments`)
-- ------------------------------------------------------------
CALL neon_add_column_if_missing('orders', 'payment_method', "`payment_method` VARCHAR(20) DEFAULT NULL");

DROP PROCEDURE IF EXISTS neon_add_column_if_missing; existing `the_concert` database.
-- Safe to re-run: column additions are guarded via INFORMATION_SCHEMA
-- checks inside a stored procedure (works on MySQL 5.7+/8.x and MariaDB,
-- unlike "ADD COLUMN IF NOT EXISTS" which needs MySQL 8.0.29+).
-- ============================================================

DELIMITER $$

DROP PROCEDURE IF EXISTS neon_add_column_if_missing $$
CREATE PROCEDURE neon_add_column_if_missing(
  IN p_table  VARCHAR(64),
  IN p_column VARCHAR(64),
  IN p_ddl    VARCHAR(512)
)
BEGIN
  IF NOT EXISTS (
    SELECT 1 FROM INFORMATION_SCHEMA.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME   = p_table
      AND COLUMN_NAME  = p_column
  ) THEN
    SET @ddl = CONCAT('ALTER TABLE `', p_table, '` ADD COLUMN ', p_ddl);
    PREPARE stmt FROM @ddl;
    EXECUTE stmt;
    DEALLOCATE PREPARE stmt;
  END IF;
END $$

DELIMITER ;

-- Extend the existing `artists` table with the fields the ticket app needs
-- (landing.php already expects: id, name, tag, genre, color)
CALL neon_add_column_if_missing('artists', 'tour',        "`tour` VARCHAR(120) NOT NULL DEFAULT ''");
CALL neon_add_column_if_missing('artists', 'venue',       "`venue` VARCHAR(120) NOT NULL DEFAULT ''");
CALL neon_add_column_if_missing('artists', 'base_price',  "`base_price` INT UNSIGNED NOT NULL DEFAULT 3000");
CALL neon_add_column_if_missing('artists', 'highlight',   "`highlight` VARCHAR(120) NOT NULL DEFAULT ''");
CALL neon_add_column_if_missing('artists', 'description', "`description` TEXT NULL");
CALL neon_add_column_if_missing('artists', 'setlist',     "`setlist` JSON NULL");

DROP PROCEDURE IF EXISTS neon_add_column_if_missing;

-- Users (replaces the simulated in-memory profile in ticket-app.php)
CREATE TABLE IF NOT EXISTS users (
  id            INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  name          VARCHAR(100) NOT NULL,
  email         VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  coins         INT UNSIGNED NOT NULL DEFAULT 100000,
  cash          INT UNSIGNED NOT NULL DEFAULT 1000,
  created_at    TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- One row per confirmed booking (a booking can cover several seats in one zone)
CREATE TABLE IF NOT EXISTS bookings (
  id             INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  ticket_code    VARCHAR(20) NOT NULL UNIQUE,
  user_id        INT UNSIGNED NOT NULL,
  artist_id      INT UNSIGNED NOT NULL,
  round_id       TINYINT UNSIGNED NOT NULL,
  zone           VARCHAR(10) NOT NULL,
  seats          VARCHAR(255) NOT NULL,        -- comma-separated seat labels, e.g. "GA-A1,GA-A2"
  unit_price     INT UNSIGNED NOT NULL,
  total_price    INT UNSIGNED NOT NULL,
  payment_method VARCHAR(20) NOT NULL,
  status         ENUM('confirmed','pending_transfer','transferred') NOT NULL DEFAULT 'confirmed',
  created_at     TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (user_id)   REFERENCES users(id)   ON DELETE CASCADE,
  FOREIGN KEY (artist_id) REFERENCES artists(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Individual seat rows, used only to check "is this seat already taken" fast
CREATE TABLE IF NOT EXISTS booking_seats (
  id          INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id  INT UNSIGNED NOT NULL,
  artist_id   INT UNSIGNED NOT NULL,
  round_id    TINYINT UNSIGNED NOT NULL,
  seat_label  VARCHAR(20) NOT NULL,
  UNIQUE KEY uniq_seat (artist_id, round_id, seat_label),
  FOREIGN KEY (booking_id) REFERENCES bookings(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Ticket transfer requests ("ส่งตั๋วให้เพื่อน" flow)
CREATE TABLE IF NOT EXISTS ticket_transfers (
  id           INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  booking_id   INT UNSIGNED NOT NULL,
  from_user_id INT UNSIGNED NOT NULL,
  to_email     VARCHAR(190) NOT NULL,
  status       ENUM('pending','accepted','rejected') NOT NULL DEFAULT 'pending',
  created_at   TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (booking_id)   REFERENCES bookings(id) ON DELETE CASCADE,
  FOREIGN KEY (from_user_id) REFERENCES users(id)    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Optional: seed base_price / tour / venue / highlight onto existing artist rows
-- so ticket-app.php has real numbers instead of the 3000 default. Adjust to match
-- your actual artist rows / ids.
-- UPDATE artists SET
--   base_price  = 5000,
--   tour        = 'Cyber Orchestral Journey',
--   venue       = 'Grand Dome Hall',
--   highlight   = 'สีสันตระการตา 🌈',
--   description = 'ก่อตั้งขึ้นในปี 2021 โดยกลุ่มนักแต่งเพลงภาพยนตร์และนักไวโอลิน Neon Symphonica เริ่มต้นจากโปรเจกต์ทดลองผสมเสียง analog synth กับวงเครื่องสาย 12 ชิ้น ก่อนจะกลายเป็นหนึ่งในวงที่ถูกพูดถึงมากที่สุดในซีน Synthwave เอเชีย',
--   setlist     = JSON_ARRAY(
--                   JSON_OBJECT('title','Chrome Skyline','duration','04:12'),
--                   JSON_OBJECT('title','Midnight Strings','duration','03:47'),
--                   JSON_OBJECT('title','Analog Heart','duration','05:03'),
--                   JSON_OBJECT('title','Violet Circuit (Live Cut)','duration','06:21')
--                 )
-- WHERE name = 'Neon Symphonica';
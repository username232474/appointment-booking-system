<?php
/**
 * Migration: Create appointment slots table
 * Stores available time slots created by admins
 */
return new class {
    public function up(\PDO $pdo): void
    {
        $pdo->exec("
CREATE TABLE IF NOT EXISTS lnt_appointment_slots (
    id INT AUTO_INCREMENT PRIMARY KEY,
    slot_date DATE NOT NULL,
    start_time TIME NOT NULL,
    end_time TIME NOT NULL,
    capacity INT DEFAULT 1,
    is_active TINYINT(1) DEFAULT 1,
    created_by_user_id INT NULL,
    created_at DATETIME NOT NULL,
    updated_at DATETIME NOT NULL,
    INDEX idx_date_active (slot_date, is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec("DROP TABLE IF EXISTS lnt_appointment_slots");
    }
};
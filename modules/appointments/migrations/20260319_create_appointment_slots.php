<?php

declare(strict_types=1);

return new class {
    public function up(\PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS lnt_appointment_slots (
    id                  INT AUTO_INCREMENT PRIMARY KEY,
    slot_date           DATE         NOT NULL,
    start_time          TIME         NOT NULL,
    end_time            TIME         NOT NULL,
    capacity            INT          NOT NULL DEFAULT 1,
    is_active           TINYINT(1)   NOT NULL DEFAULT 1,
    created_by_user_id  INT          NULL,
    created_at          DATETIME     NOT NULL,
    updated_at          DATETIME     NOT NULL,
    INDEX idx_slot_date  (slot_date),
    INDEX idx_is_active  (is_active),
    CONSTRAINT fk_appt_slot_creator
        FOREIGN KEY (created_by_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec('DROP TABLE IF EXISTS lnt_appointment_slots');
    }
};

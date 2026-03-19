<?php

declare(strict_types=1);

return new class {
    public function up(\PDO $pdo): void
    {
        $pdo->exec(<<<'SQL'
CREATE TABLE IF NOT EXISTS lnt_appointment_bookings (
    id                   INT AUTO_INCREMENT PRIMARY KEY,
    slot_id              INT          NOT NULL,
    user_id              INT          NOT NULL,
    status               VARCHAR(20)  NOT NULL DEFAULT 'pending',
    note                 TEXT         NULL,
    approved_by_user_id  INT          NULL,
    approved_at          DATETIME     NULL,
    completed_at         DATETIME     NULL,
    created_at           DATETIME     NOT NULL,
    updated_at           DATETIME     NOT NULL,
    INDEX idx_appt_slot_id  (slot_id),
    INDEX idx_appt_user_id  (user_id),
    INDEX idx_appt_status   (status),
    CONSTRAINT fk_appt_booking_slot
        FOREIGN KEY (slot_id) REFERENCES lnt_appointment_slots(id) ON DELETE CASCADE,
    CONSTRAINT fk_appt_booking_user
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_appt_booking_approver
        FOREIGN KEY (approved_by_user_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
SQL);
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec('DROP TABLE IF EXISTS lnt_appointment_bookings');
    }
};

<?php

declare(strict_types=1);

return new class {
    public function up(\PDO $pdo): void
    {
        // Add composite index for better sorting performance on admin bookings page
        $pdo->exec('CREATE INDEX idx_slot_date_time ON lnt_appointment_slots (slot_date DESC, start_time DESC)');

        // Add index for status filtering
        $pdo->exec('CREATE INDEX idx_booking_status ON lnt_appointment_bookings (status)');

        // Add index for user bookings lookup
        $pdo->exec('CREATE INDEX idx_booking_user_status ON lnt_appointment_bookings (user_id, status)');
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec('DROP INDEX idx_slot_date_time ON lnt_appointment_slots');
        $pdo->exec('DROP INDEX idx_booking_status ON lnt_appointment_bookings');
        $pdo->exec('DROP INDEX idx_booking_user_status ON lnt_appointment_bookings');
    }
};
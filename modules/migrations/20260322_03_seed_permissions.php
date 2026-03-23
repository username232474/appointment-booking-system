<?php
/**
 * Migration: Seed permissions for appointment module
 */
return new class {
    public function up(\PDO $pdo): void
    {
        $permissions = [
            ['View Appointments', 'appointments.view', 'View own bookings'],
            ['Book Appointment', 'appointments.book', 'Book an appointment'],
            ['Cancel Appointment', 'appointments.cancel', 'Cancel own appointment'],
            ['Manage Slots', 'appointments.manage_slots', 'Create/edit time slots'],
            ['Approve Bookings', 'appointments.approve', 'Approve/reject bookings'],
            ['Mark Completed', 'appointments.mark_completed', 'Mark as completed'],
            ['View Schedule', 'appointments.view_schedule', 'View daily schedule'],
        ];

        foreach ($permissions as $perm) {
            $check = $pdo->prepare("SELECT id FROM permissions WHERE slug = ?");
            $check->execute([$perm[1]]);
            
            if (!$check->fetch()) {
                $stmt = $pdo->prepare("
                    INSERT INTO permissions (name, slug, description, created_at, updated_at)
                    VALUES (?, ?, ?, NOW(), NOW())
                ");
                $stmt->execute([$perm[0], $perm[1], $perm[2]]);
            }
        }

        // Assign to admin role (role_id = 1)
        $stmt = $pdo->query("SELECT id FROM permissions WHERE slug LIKE 'appointments.%'");
        $permIds = $stmt->fetchAll(\PDO::FETCH_COLUMN);

        foreach ($permIds as $permId) {
            $check = $pdo->prepare("SELECT id FROM role_permissions WHERE role_id = 1 AND permission_id = ?");
            $check->execute([$permId]);
            
            if (!$check->fetch()) {
                $pdo->prepare("INSERT INTO role_permissions (role_id, permission_id) VALUES (1, ?)")
                    ->execute([$permId]);
            }
        }
    }

    public function down(\PDO $pdo): void
    {
        $pdo->exec("DELETE FROM role_permissions WHERE permission_id IN 
                   (SELECT id FROM permissions WHERE slug LIKE 'appointments.%')");
        $pdo->exec("DELETE FROM permissions WHERE slug LIKE 'appointments.%'");
    }
};
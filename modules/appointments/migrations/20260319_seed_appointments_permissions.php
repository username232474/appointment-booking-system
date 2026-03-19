<?php

declare(strict_types=1);

return new class {
    private array $permissions = [
        'appointments.view'            => 'View appointment slots and booking history',
        'appointments.book'            => 'Book an appointment slot',
        'appointments.cancel'          => 'Cancel own appointment booking',
        'appointments.manage_slots'    => 'Create and manage appointment time slots',
        'appointments.approve'         => 'Approve or reject appointment bookings',
        'appointments.mark_completed'  => 'Mark appointments as completed',
        'appointments.view_schedule'   => 'View the daily appointment schedule',
        'appointments.manage_settings' => 'Manage appointment module settings',
    ];

    public function up(\PDO $pdo): void
    {
        // Check if permissions table exists before seeding
        $tables = $pdo->query("SHOW TABLES LIKE 'permissions'")->fetchAll(\PDO::FETCH_COLUMN);
        if (empty($tables)) {
            return;
        }

        $check  = $pdo->prepare('SELECT COUNT(*) FROM permissions WHERE slug = :slug');
        $insert = $pdo->prepare(
            'INSERT INTO permissions (slug, name, module, created_at, updated_at)
             VALUES (:slug, :name, :module, NOW(), NOW())'
        );

        foreach ($this->permissions as $slug => $name) {
            $check->execute([':slug' => $slug]);
            if ((int) $check->fetchColumn() === 0) {
                $insert->execute([
                    ':slug'   => $slug,
                    ':name'   => $name,
                    ':module' => 'appointments',
                ]);
            }
        }
    }

    public function down(\PDO $pdo): void
    {
        $tables = $pdo->query("SHOW TABLES LIKE 'permissions'")->fetchAll(\PDO::FETCH_COLUMN);
        if (empty($tables)) {
            return;
        }
        $slugs = implode(',', array_fill(0, count($this->permissions), '?'));
        $stmt  = $pdo->prepare("DELETE FROM permissions WHERE slug IN ($slugs)");
        $stmt->execute(array_keys($this->permissions));
    }
};

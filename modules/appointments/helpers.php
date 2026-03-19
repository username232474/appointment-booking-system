<?php

declare(strict_types=1);

/**
 * Appointment Booking Module – shared helper functions.
 * Included by route files via require_once.
 */

if (!function_exists('apptApprovedCount')) {
    /**
     * Returns the count of approved bookings for a given slot.
     */
    function apptApprovedCount(\PDO $pdo, int $slotId): int
    {
        $stmt = $pdo->prepare(
            "SELECT COUNT(*) FROM lnt_appointment_bookings
             WHERE slot_id = :slot_id AND status = 'approved'"
        );
        $stmt->execute([':slot_id' => $slotId]);
        return (int) $stmt->fetchColumn();
    }
}

if (!function_exists('apptSlotAvailability')) {
    /**
     * Returns remaining capacity for a slot (capacity − approved count).
     * Result is always >= 0.
     */
    function apptSlotAvailability(\PDO $pdo, int $slotId, int $capacity): int
    {
        $approved = apptApprovedCount($pdo, $slotId);
        return max(0, $capacity - $approved);
    }
}

if (!function_exists('apptIsValidTransition')) {
    /**
     * Returns true if the status transition from → to is permitted.
     *
     * Valid transitions:
     *   pending  → approved   (admin approve)
     *   pending  → rejected   (admin reject)
     *   pending  → cancelled  (user or admin cancel)
     *   approved → completed  (admin mark_completed)
     *   approved → cancelled  (user or admin cancel)
     */
    function apptIsValidTransition(string $from, string $to): bool
    {
        $allowed = [
            'pending'  => ['approved', 'rejected', 'cancelled'],
            'approved' => ['completed', 'cancelled'],
        ];
        return isset($allowed[$from]) && in_array($to, $allowed[$from], true);
    }
}

if (!function_exists('e')) {
    /**
     * Escapes a value for safe HTML output.
     */
    function e(mixed $value): string
    {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('apptRenderLayout')) {
    /**
     * Renders a view inside the core admin layout with C2 theme wrapper.
     *
     * @param string $viewFile  Absolute path to the view file.
     * @param array  $data      Variables to extract into the view scope.
     * @param string $base      Project root path.
     * @param string $moduleSlug
     */
    function apptRenderLayout(string $viewFile, array $data, string $base, string $moduleSlug): void
    {
        // Resolve C2 theme
        $c2Theme = $_COOKIE['lnt_c2_theme'] ?? 'light';
        if (!in_array($c2Theme, ['dark', 'system', 'light'], true)) {
            $c2Theme = 'light';
        }

        // Load theme partial if available
        $themePartial = $base . '/modules/components/views/partials/theme.php';

        extract($data, EXTR_SKIP);

        ob_start();

        if (is_file($themePartial)) {
            require $themePartial;
        }

        echo '<div class="lnt-c2" data-theme="' . htmlspecialchars($c2Theme, ENT_QUOTES, 'UTF-8') . '">';
        require $viewFile;
        echo '</div>';

        $content = ob_get_clean();
        require $base . '/core/views/layout-admin.php';
    }
}

if (!function_exists('apptFlashError')) {
    function apptFlashError(string $msg): void
    {
        $_SESSION['appt_error'] = $msg;
    }
}

if (!function_exists('apptFlashSuccess')) {
    function apptFlashSuccess(string $msg): void
    {
        $_SESSION['appt_success'] = $msg;
    }
}

if (!function_exists('apptGetFlash')) {
    /**
     * Returns and clears flash messages. Returns ['error' => ..., 'success' => ...].
     */
    function apptGetFlash(): array
    {
        $flash = [
            'error'   => $_SESSION['appt_error']   ?? null,
            'success' => $_SESSION['appt_success'] ?? null,
        ];
        unset($_SESSION['appt_error'], $_SESSION['appt_success']);
        return $flash;
    }
}

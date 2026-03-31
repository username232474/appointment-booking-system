<?php
requireAdmin($isLoggedIn, $isAdmin);

// ============================================
// HANDLE POST ACTIONS (Approve, Reject, Complete)
// ============================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    validateCsrf($_POST['csrf_token'] ?? '');
    
    $bookingId = (int)$_POST['booking_id'];
    $action = $_POST['action'] ?? '';
    
    // ============================================
    // APPROVE BOOKING - Check capacity first
    // ============================================
    if ($action === 'approve') {
        // Check if slot still has capacity
        $checkStmt = $pdo->prepare("
            SELECT 
                s.id as slot_id,
                s.capacity,
                (SELECT COUNT(*) FROM lnt_appointment_bookings b2 
                 WHERE b2.slot_id = s.id 
                 AND b2.status = 'approved') as approved_count
            FROM lnt_appointment_bookings b
            JOIN lnt_appointment_slots s ON b.slot_id = s.id
            WHERE b.id = ?
        ");
        $checkStmt->execute([$bookingId]);
        $check = $checkStmt->fetch(PDO::FETCH_ASSOC);
        
        if ($check['approved_count'] >= $check['capacity']) {
            header('Location: ?module=appointments&page=admin_bookings&error=Slot is already at capacity');
            exit;
        }
        
        $stmt = $pdo->prepare("
            UPDATE lnt_appointment_bookings 
            SET status = 'approved', 
                approved_by_user_id = ?, 
                approved_at = NOW(), 
                updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$_SESSION['user_id'], $bookingId]);
        
        header('Location: ?module=appointments&page=admin_bookings&success=Booking approved');
        exit;
    }
    
    // ============================================
    // REJECT BOOKING
    // ============================================
    if ($action === 'reject') {
        $stmt = $pdo->prepare("
            UPDATE lnt_appointment_bookings 
            SET status = 'rejected', 
                updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$bookingId]);
        
        header('Location: ?module=appointments&page=admin_bookings&success=Booking rejected');
        exit;
    }
    
    // ============================================
    // COMPLETE BOOKING
    // ============================================
    if ($action === 'complete') {
        $stmt = $pdo->prepare("
            UPDATE lnt_appointment_bookings 
            SET status = 'completed', 
                completed_at = NOW(), 
                updated_at = NOW() 
            WHERE id = ?
        ");
        $stmt->execute([$bookingId]);
        
        header('Location: ?module=appointments&page=admin_bookings&success=Booking completed');
        exit;
    }
}

// ============================================
// GET ALL BOOKINGS FOR DISPLAY (with pagination)
// ============================================
$statusFilter = $_GET['status'] ?? '';
$dateFilter = $_GET['date'] ?? '';
$page = max(1, (int)($_GET['page_num'] ?? 1));
$perPage = 20; // Show 20 bookings per page
$offset = ($page - 1) * $perPage;

// Get total count for pagination
$countSql = "
    SELECT COUNT(*) as total
    FROM lnt_appointment_bookings b
    JOIN lnt_appointment_slots s ON b.slot_id = s.id
    JOIN users u ON b.user_id = u.id
    WHERE 1=1
";

$countParams = [];
if ($statusFilter) {
    $countSql .= " AND b.status = ?";
    $countParams[] = $statusFilter;
}
if ($dateFilter) {
    $countSql .= " AND s.slot_date = ?";
    $countParams[] = $dateFilter;
}

$countStmt = $pdo->prepare($countSql);
$countStmt->execute($countParams);
$result = $countStmt->fetch(PDO::FETCH_ASSOC);
$totalBookings = $result ? $result['total'] : 0;
$totalPages = $totalBookings > 0 ? ceil($totalBookings / $perPage) : 0;

$sql = "
    SELECT
        b.*,
        s.slot_date,
        s.start_time,
        s.end_time,
        s.capacity,
        u.username,
        u.display_name,
        COALESCE(approved_counts.approved_count, 0) as approved_count
    FROM lnt_appointment_bookings b
    JOIN lnt_appointment_slots s ON b.slot_id = s.id
    JOIN users u ON b.user_id = u.id
    LEFT JOIN (
        SELECT
            slot_id,
            COUNT(*) as approved_count
        FROM lnt_appointment_bookings
        WHERE status = 'approved'
        GROUP BY slot_id
    ) approved_counts ON approved_counts.slot_id = s.id
    WHERE 1=1
";

$params = [];

if ($statusFilter) {
    $sql .= " AND b.status = ?";
    $params[] = $statusFilter;
}

if ($dateFilter) {
    $sql .= " AND s.slot_date = ?";
    $params[] = $dateFilter;
}

$sql .= " ORDER BY s.slot_date DESC, s.start_time DESC, b.created_at DESC";
$sql .= " LIMIT $perPage OFFSET $offset";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$bookings = $stmt->fetchAll(PDO::FETCH_ASSOC);

require $modulePath . '/views/bookings/admin-list.php';
?>
<?php
require_once ROOT_PATH . '/models/User.php';
require_once ROOT_PATH . '/models/Tenant.php';
require_once ROOT_PATH . '/models/Event.php';
require_once ROOT_PATH . '/models/Venue.php';
require_once ROOT_PATH . '/models/VenueBooking.php';
require_once ROOT_PATH . '/models/EventOrganizer.php';
require_once ROOT_PATH . '/models/EventRegistration.php';
require_once ROOT_PATH . '/models/RegistrationAttendance.php';
require_once ROOT_PATH . '/models/Notification.php';

class AdminDashboardController {
    public function index(): void {
        Auth::requireRole(ROLE_ADMIN);

        // ── Stats ────────────────────────────────────────────
        $stats = [
            'total_events'       => (int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE deleted_at IS NULL")['c'] ?? 0),
            'ongoing_events'     => (int)(Database::fetch("SELECT COUNT(*) as c FROM events WHERE status='ONGOING' AND deleted_at IS NULL")['c'] ?? 0),
            'total_tenants'      => (int)(Database::fetch("SELECT COUNT(*) as c FROM tenants WHERE deleted_at IS NULL")['c'] ?? 0),
            'pending_tenants'    => (int)(Database::fetch("SELECT COUNT(*) as c FROM tenants WHERE registration_status='PENDING' AND deleted_at IS NULL")['c'] ?? 0),
            'total_registrations'=> (int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE deleted_at IS NULL")['c'] ?? 0),
            'pending_regs'       => (int)(Database::fetch("SELECT COUNT(*) as c FROM event_registrations WHERE registration_status='PENDING' AND deleted_at IS NULL")['c'] ?? 0),
            'total_venues'       => (int)(Database::fetch("SELECT COUNT(*) as c FROM venues WHERE deleted_at IS NULL")['c'] ?? 0),
            'pending_bookings'   => (int)(Database::fetch("SELECT COUNT(*) as c FROM venue_bookings WHERE status='PENDING' AND deleted_at IS NULL")['c'] ?? 0),
            'total_organizers'   => (int)(Database::fetch("SELECT COUNT(*) as c FROM event_organizers WHERE deleted_at IS NULL")['c'] ?? 0),
            'pending_docs'       => (int)(Database::fetch("SELECT COUNT(*) as c FROM registration_documents WHERE verified_status='PENDING' AND deleted_at IS NULL")['c'] ?? 0),
        ];

        // ── Recent Events ────────────────────────────────────
        $recentEvents = Database::fetchAll(
            "SELECT e.*,eo.organization_name as organizer_name FROM events e
             LEFT JOIN event_organizers eo ON e.organizer_id=eo.id
             WHERE e.deleted_at IS NULL ORDER BY e.created_at DESC LIMIT 5"
        );

        // ── Pending Items ────────────────────────────────────
        $pendingTenants = Database::fetchAll(
            "SELECT t.*,u.name,u.email FROM tenants t JOIN users u ON t.user_id=u.id
             WHERE t.registration_status='PENDING' AND t.deleted_at IS NULL ORDER BY t.registered_at DESC LIMIT 5"
        );

        $pendingBookings = Database::fetchAll(
            "SELECT vb.*,v.name as venue_name,eo.organization_name FROM venue_bookings vb
             LEFT JOIN venues v ON vb.venue_id=v.id
             LEFT JOIN event_organizers eo ON vb.organizer_id=eo.id
             WHERE vb.status='PENDING' AND vb.deleted_at IS NULL ORDER BY vb.requested_at DESC LIMIT 5"
        );

        // ── Event Stats for Chart (last 6 months) ───────────
        $chartData = Database::fetchAll(
            "SELECT DATE_FORMAT(created_at,'%Y-%m') as month, COUNT(*) as count
             FROM events WHERE deleted_at IS NULL AND created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
             GROUP BY month ORDER BY month ASC"
        );

        // ── Recent Activity Logs ─────────────────────────────
        $activityLogs = Database::fetchAll(
            "SELECT al.*,u.name as user_name FROM activity_logs al
             JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 8"
        );

        $pageTitle   = 'Dashboard';
        $currentPage = 'dashboard';
        require ROOT_PATH . '/views/admin/dashboard.php';
    }
}

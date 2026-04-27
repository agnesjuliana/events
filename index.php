<?php
// ============================================================
// Front Controller — index.php
// ============================================================

define('ROOT_PATH', __DIR__);

// Load core config
require_once ROOT_PATH . '/config/database.php';
require_once ROOT_PATH . '/config/constants.php';
require_once ROOT_PATH . '/config/helpers.php';
require_once ROOT_PATH . '/core/Auth.php';
require_once ROOT_PATH . '/core/Router.php';
require_once ROOT_PATH . '/core/Response.php';

// Start session
Auth::start();

// Autoload controllers
spl_autoload_register(function (string $class) {
    $paths = [
        ROOT_PATH . '/controllers/',
        ROOT_PATH . '/controllers/admin/',
        ROOT_PATH . '/controllers/pic/',
        ROOT_PATH . '/controllers/tenant/',
        ROOT_PATH . '/models/',
    ];
    foreach ($paths as $path) {
        $file = $path . $class . '.php';
        if (file_exists($file)) {
            require_once $file;
            return;
        }
    }
    // Classes bundled in multi-class files
    $bundles = [
        ROOT_PATH . '/controllers/admin/AdminMiscControllers.php',
        ROOT_PATH . '/controllers/pic/PicControllers.php',
        ROOT_PATH . '/controllers/pic/PicMiscControllers.php',
        ROOT_PATH . '/controllers/tenant/TenantControllers.php',
    ];
    foreach ($bundles as $bundle) {
        if (file_exists($bundle)) require_once $bundle;
    }

});


// ============================================================
// Router
// ============================================================
$router = new Router(BASE_URL);

// -- Auth routes -----------------------------------------------
$router->get('/auth/login',    ['AuthController', 'loginPage']);
$router->post('/auth/login',   ['AuthController', 'login']);
$router->get('/auth/register', ['AuthController', 'registerPage']);
$router->post('/auth/register',['AuthController', 'register']);
$router->get('/auth/logout',   ['AuthController', 'logout']);

// Root redirect
$router->get('', function() { Auth::check() ? Auth::redirectToDashboard() : Response::redirect('/auth/login'); });
$router->get('/', function() { Auth::check() ? Auth::redirectToDashboard() : Response::redirect('/auth/login'); });

// ================================================================
// ADMIN ROUTES
// ================================================================

// Dashboard
$router->get('/admin/dashboard', ['AdminDashboardController', 'index']);

// Users
$router->get('/admin/users',              ['AdminUsersController', 'index']);
$router->get('/admin/users/create',       ['AdminUsersController', 'create']);
$router->post('/admin/users/store',       ['AdminUsersController', 'store']);
$router->get('/admin/users/{id}',         ['AdminUsersController', 'show']);
$router->get('/admin/users/{id}/edit',    ['AdminUsersController', 'edit']);
$router->post('/admin/users/{id}/update', ['AdminUsersController', 'update']);
$router->post('/admin/users/{id}/toggle-status', ['AdminUsersController', 'toggleStatus']);
$router->post('/admin/users/{id}/delete', ['AdminUsersController', 'delete']);

// Tenants
$router->get('/admin/tenants',                   ['AdminTenantsController', 'index']);
$router->get('/admin/tenants/{id}',              ['AdminTenantsController', 'show']);
$router->post('/admin/tenants/{id}/approve',     ['AdminTenantsController', 'approve']);
$router->post('/admin/tenants/{id}/reject',      ['AdminTenantsController', 'reject']);
$router->post('/admin/tenants/{id}/delete',      ['AdminTenantsController', 'delete']);

// Event Organizers (PIC)
$router->get('/admin/organizers',              ['AdminOrganizersController', 'index']);
$router->get('/admin/organizers/create',       ['AdminOrganizersController', 'create']);
$router->post('/admin/organizers/store',       ['AdminOrganizersController', 'store']);
$router->get('/admin/organizers/{id}',         ['AdminOrganizersController', 'show']);
$router->get('/admin/organizers/{id}/edit',    ['AdminOrganizersController', 'edit']);
$router->post('/admin/organizers/{id}/update', ['AdminOrganizersController', 'update']);
$router->post('/admin/organizers/{id}/delete', ['AdminOrganizersController', 'delete']);

// Venues
$router->get('/admin/venues',              ['AdminVenuesController', 'index']);
$router->get('/admin/venues/create',       ['AdminVenuesController', 'create']);
$router->post('/admin/venues/store',       ['AdminVenuesController', 'store']);
$router->get('/admin/venues/{id}',         ['AdminVenuesController', 'show']);
$router->get('/admin/venues/{id}/edit',    ['AdminVenuesController', 'edit']);
$router->post('/admin/venues/{id}/update', ['AdminVenuesController', 'update']);
$router->post('/admin/venues/{id}/delete', ['AdminVenuesController', 'delete']);

// Venue Bookings
$router->get('/admin/venue-bookings',                   ['AdminVenueBookingsController', 'index']);
$router->get('/admin/venue-bookings/{id}',              ['AdminVenueBookingsController', 'show']);
$router->post('/admin/venue-bookings/{id}/approve',     ['AdminVenueBookingsController', 'approve']);
$router->post('/admin/venue-bookings/{id}/reject',      ['AdminVenueBookingsController', 'reject']);

// Events
$router->get('/admin/events',                   ['AdminEventsController', 'index']);
$router->get('/admin/events/{id}',              ['AdminEventsController', 'show']);
$router->post('/admin/events/{id}/approve',     ['AdminEventsController', 'approve']);
$router->post('/admin/events/{id}/reject',      ['AdminEventsController', 'reject']);
$router->post('/admin/events/{id}/delete',      ['AdminEventsController', 'delete']);

// Event Slots
$router->get('/admin/event-slots',               ['AdminEventSlotsController', 'index']);
$router->get('/admin/event-slots/{eventId}',     ['AdminEventSlotsController', 'byEvent']);

// Registrations
$router->get('/admin/registrations',                  ['AdminRegistrationsController', 'index']);
$router->get('/admin/registrations/{id}',             ['AdminRegistrationsController', 'show']);
$router->post('/admin/registrations/{id}/approve',    ['AdminRegistrationsController', 'approve']);
$router->post('/admin/registrations/{id}/reject',     ['AdminRegistrationsController', 'reject']);

// Documents
$router->get('/admin/documents',              ['AdminDocumentsController', 'index']);
$router->get('/admin/documents/{id}',         ['AdminDocumentsController', 'show']);
$router->post('/admin/documents/{id}/verify', ['AdminDocumentsController', 'verify']);
$router->post('/admin/documents/{id}/reject', ['AdminDocumentsController', 'reject']);

// Slot Assignments
$router->get('/admin/slot-assignments',               ['AdminSlotAssignmentsController', 'index']);
$router->get('/admin/slot-assignments/{regId}',       ['AdminSlotAssignmentsController', 'show']);
$router->post('/admin/slot-assignments/assign',       ['AdminSlotAssignmentsController', 'assign']);
$router->post('/admin/slot-assignments/{id}/cancel',  ['AdminSlotAssignmentsController', 'cancel']);

// Attendance
$router->get('/admin/attendance',                        ['AdminAttendanceController', 'index']);
$router->get('/admin/attendance/{eventId}',              ['AdminAttendanceController', 'byEvent']);
$router->post('/admin/attendance/{regId}/checkin',       ['AdminAttendanceController', 'checkin']);

// Reports
$router->get('/admin/reports',          ['AdminReportsController', 'index']);
$router->get('/admin/reports/events',   ['AdminReportsController', 'events']);
$router->get('/admin/reports/tenants',  ['AdminReportsController', 'tenants']);
$router->get('/admin/reports/attendance', ['AdminReportsController', 'attendance']);
$router->get('/admin/reports/export',   ['AdminReportsController', 'export']);

// Archive
$router->get('/admin/archive',                   ['AdminArchiveController', 'index']);
$router->post('/admin/archive/{module}/{id}/restore', ['AdminArchiveController', 'restore']);
$router->post('/admin/archive/{module}/{id}/purge',   ['AdminArchiveController', 'purge']);

// Notifications (admin)
$router->get('/admin/notifications',              ['AdminNotificationsController', 'index']);
$router->post('/admin/notifications/{id}/read',   ['AdminNotificationsController', 'markRead']);
$router->post('/admin/notifications/read-all',    ['AdminNotificationsController', 'markAllRead']);

// Activity Logs (admin)
$router->get('/admin/activity-logs', ['AdminActivityLogsController', 'index']);

// Settings
$router->get('/admin/settings',        ['AdminSettingsController', 'index']);
$router->post('/admin/settings/save',  ['AdminSettingsController', 'save']);

// ================================================================
// PIC EVENT ROUTES
// ================================================================

$router->get('/pic/dashboard', ['PicDashboardController', 'index']);

// Events
$router->get('/pic/events',              ['PicEventsController', 'index']);
$router->get('/pic/events/create',       ['PicEventsController', 'create']);
$router->post('/pic/events/store',       ['PicEventsController', 'store']);
$router->get('/pic/events/{id}',         ['PicEventsController', 'show']);
$router->get('/pic/events/{id}/edit',    ['PicEventsController', 'edit']);
$router->post('/pic/events/{id}/update', ['PicEventsController', 'update']);
$router->post('/pic/events/{id}/submit', ['PicEventsController', 'submitForApproval']);
$router->post('/pic/events/{id}/cancel', ['PicEventsController', 'cancel']);

// Venue Bookings
$router->get('/pic/venue-bookings',                    ['PicVenueBookingsController', 'index']);
$router->get('/pic/venue-bookings/create',             ['PicVenueBookingsController', 'create']);
$router->post('/pic/venue-bookings/store',             ['PicVenueBookingsController', 'store']);
$router->get('/pic/venue-bookings/{id}',               ['PicVenueBookingsController', 'show']);
$router->post('/pic/venue-bookings/{id}/cancel',       ['PicVenueBookingsController', 'cancel']);

// Event Slots
$router->get('/pic/event-slots',                       ['PicEventSlotsController', 'selectEvent']);
$router->get('/pic/event-slots/{eventId}',             ['PicEventSlotsController', 'index']);
$router->post('/pic/event-slots/{eventId}/store',      ['PicEventSlotsController', 'store']);
$router->post('/pic/event-slots/{id}/update',          ['PicEventSlotsController', 'update']);
$router->post('/pic/event-slots/{id}/delete',          ['PicEventSlotsController', 'delete']);

// Registrations
$router->get('/pic/registrations',                     ['PicRegistrationsController', 'index']);
$router->get('/pic/registrations/{id}',                ['PicRegistrationsController', 'show']);
$router->post('/pic/registrations/{id}/approve',       ['PicRegistrationsController', 'approve']);
$router->post('/pic/registrations/{id}/reject',        ['PicRegistrationsController', 'reject']);

// Slot Assignments
$router->get('/pic/slot-assignments',                  ['PicSlotAssignmentsController', 'index']);
$router->get('/pic/slot-assignments/{regId}',          ['PicSlotAssignmentsController', 'show']);
$router->post('/pic/slot-assignments/assign',          ['PicSlotAssignmentsController', 'assign']);
$router->post('/pic/slot-assignments/{id}/cancel',     ['PicSlotAssignmentsController', 'cancel']);

// Attendance
$router->get('/pic/attendance',                        ['PicAttendanceController', 'index']);
$router->get('/pic/attendance/{eventId}',              ['PicAttendanceController', 'byEvent']);
$router->post('/pic/attendance/{regId}/checkin',       ['PicAttendanceController', 'checkin']);

// Reports
$router->get('/pic/reports',          ['PicReportsController', 'index']);
$router->get('/pic/reports/export',   ['PicReportsController', 'export']);

// Notifications (PIC)
$router->get('/pic/notifications',              ['PicNotificationsController', 'index']);
$router->post('/pic/notifications/{id}/read',   ['PicNotificationsController', 'markRead']);
$router->post('/pic/notifications/read-all',    ['PicNotificationsController', 'markAllRead']);

// ================================================================
// TENANT ROUTES
// ================================================================

$router->get('/tenant/dashboard', ['TenantDashboardController', 'index']);

// Profile
$router->get('/tenant/profile',        ['TenantProfileController', 'index']);
$router->post('/tenant/profile/update',['TenantProfileController', 'update']);

// Documents
$router->get('/tenant/documents',              ['TenantDocumentsController', 'index']);
$router->post('/tenant/documents/upload',      ['TenantDocumentsController', 'upload']);
$router->post('/tenant/documents/{id}/delete', ['TenantDocumentsController', 'delete']);

// Events
$router->get('/tenant/events',     ['TenantEventsController', 'index']);
$router->get('/tenant/events/{id}',['TenantEventsController', 'show']);

// Registrations
$router->get('/tenant/registrations',              ['TenantRegistrationsController', 'index']);
$router->get('/tenant/registrations/create/{eventId}', ['TenantRegistrationsController', 'create']);
$router->post('/tenant/registrations/store',       ['TenantRegistrationsController', 'store']);
$router->get('/tenant/registrations/{id}',         ['TenantRegistrationsController', 'show']);
$router->post('/tenant/registrations/{id}/cancel', ['TenantRegistrationsController', 'cancel']);

// Slots
$router->get('/tenant/slots',      ['TenantSlotsController', 'index']);
$router->get('/tenant/slots/{id}', ['TenantSlotsController', 'show']);

// Attendance
$router->get('/tenant/attendance', ['TenantAttendanceController', 'index']);

// History
$router->get('/tenant/history', ['TenantHistoryController', 'index']);

// Notifications (Tenant)
$router->get('/tenant/notifications',              ['TenantNotificationsController', 'index']);
$router->post('/tenant/notifications/{id}/read',   ['TenantNotificationsController', 'markRead']);
$router->post('/tenant/notifications/read-all',    ['TenantNotificationsController', 'markAllRead']);

// Dispatch
$router->dispatch();

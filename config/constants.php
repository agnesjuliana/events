<?php
// ============================================================
// Application Constants
// ============================================================

// -- Roles -------------------------------------------------------
define('ROLE_ADMIN',    'ADMIN');
define('ROLE_PIC',      'EVENT_ORGANIZER');
define('ROLE_TENANT',   'TENANT');

// -- User Status -------------------------------------------------
define('STATUS_ACTIVE',    'ACTIVE');
define('STATUS_INACTIVE',  'INACTIVE');
define('STATUS_SUSPENDED', 'SUSPENDED');

// -- Tenant Registration Status ----------------------------------
define('TENANT_PENDING',  'PENDING');
define('TENANT_APPROVED', 'APPROVED');
define('TENANT_REJECTED', 'REJECTED');

// -- Event Status ------------------------------------------------
define('EVENT_DRAFT',             'DRAFT');
define('EVENT_PENDING_APPROVAL',  'PENDING_APPROVAL');
define('EVENT_APPROVED',          'APPROVED');
define('EVENT_REJECTED',          'REJECTED');
define('EVENT_ONGOING',           'ONGOING');
define('EVENT_COMPLETED',         'COMPLETED');
define('EVENT_CANCELLED',         'CANCELLED');

// -- Venue Type --------------------------------------------------
define('VENUE_INTERNAL', 'INTERNAL');
define('VENUE_EXTERNAL', 'EXTERNAL');

// -- Venue Booking Status ----------------------------------------
define('BOOKING_PENDING',   'PENDING');
define('BOOKING_APPROVED',  'APPROVED');
define('BOOKING_REJECTED',  'REJECTED');
define('BOOKING_CANCELLED', 'CANCELLED');

// -- Registration Status -----------------------------------------
define('REG_PENDING',   'PENDING');
define('REG_APPROVED',  'APPROVED');
define('REG_REJECTED',  'REJECTED');
define('REG_CANCELLED', 'CANCELLED');

// -- Slot Status -------------------------------------------------
define('SLOT_PENDING',   'PENDING');
define('SLOT_CONFIRMED', 'CONFIRMED');
define('SLOT_CANCELLED', 'CANCELLED');

// -- Attendance Status -------------------------------------------
define('ATTEND_PRESENT', 'PRESENT');
define('ATTEND_ABSENT',  'ABSENT');
define('ATTEND_LATE',    'LATE');
define('ATTEND_EXCUSED', 'EXCUSED');

// -- Document Type -----------------------------------------------
define('DOC_KTP',         'KTP');
define('DOC_NIB',         'NIB');
define('DOC_SIUP',        'SIUP');
define('DOC_NPWP',        'NPWP');
define('DOC_SURAT_IZIN',  'SURAT_IZIN');
define('DOC_OTHER',       'OTHER');

// -- Document Verified Status ------------------------------------
define('DOC_PENDING',   'PENDING');
define('DOC_VERIFIED',  'VERIFIED');
define('DOC_DOC_REJECTED', 'REJECTED');

// -- Notification Types ------------------------------------------
define('NOTIF_INFO',    'INFO');
define('NOTIF_SUCCESS', 'SUCCESS');
define('NOTIF_WARNING', 'WARNING');
define('NOTIF_ERROR',   'ERROR');

// -- Pagination --------------------------------------------------
define('PER_PAGE', 15);

// -- File Upload -------------------------------------------------
define('UPLOAD_DIR',      __DIR__ . '/../assets/uploads/');
define('UPLOAD_URL',      '/web-disporapar/assets/uploads/');
define('MAX_FILE_SIZE',   5 * 1024 * 1024); // 5 MB
define('ALLOWED_TYPES',   ['pdf', 'jpg', 'jpeg', 'png']);

// -- App -------------------------------------------------------
define('APP_NAME',    'Disporapar');
define('APP_TAGLINE', 'Event & Venue Management System');
define('BASE_URL',    '/web-disporapar');

// -- Label Maps ------------------------------------------------
define('EVENT_STATUS_LABELS', [
    EVENT_DRAFT            => 'Draft',
    EVENT_PENDING_APPROVAL => 'Menunggu Persetujuan',
    EVENT_APPROVED         => 'Disetujui',
    EVENT_REJECTED         => 'Ditolak',
    EVENT_ONGOING          => 'Berlangsung',
    EVENT_COMPLETED        => 'Selesai',
    EVENT_CANCELLED        => 'Dibatalkan',
]);

define('BOOKING_STATUS_LABELS', [
    BOOKING_PENDING   => 'Menunggu',
    BOOKING_APPROVED  => 'Disetujui',
    BOOKING_REJECTED  => 'Ditolak',
    BOOKING_CANCELLED => 'Dibatalkan',
]);

define('REG_STATUS_LABELS', [
    REG_PENDING   => 'Menunggu',
    REG_APPROVED  => 'Disetujui',
    REG_REJECTED  => 'Ditolak',
    REG_CANCELLED => 'Dibatalkan',
]);

define('TENANT_STATUS_LABELS', [
    TENANT_PENDING  => 'Menunggu Verifikasi',
    TENANT_APPROVED => 'Terverifikasi',
    TENANT_REJECTED => 'Ditolak',
]);

define('DOC_TYPE_LABELS', [
    DOC_KTP        => 'KTP',
    DOC_NIB        => 'NIB',
    DOC_SIUP       => 'SIUP',
    DOC_NPWP       => 'NPWP',
    DOC_SURAT_IZIN => 'Surat Izin',
    DOC_OTHER      => 'Lainnya',
]);

define('ATTEND_STATUS_LABELS', [
    ATTEND_PRESENT => 'Hadir',
    ATTEND_ABSENT  => 'Tidak Hadir',
    ATTEND_LATE    => 'Terlambat',
    ATTEND_EXCUSED => 'Izin',
]);

define('ROLE_LABELS', [
    ROLE_ADMIN  => 'Admin',
    ROLE_PIC    => 'PIC Event',
    ROLE_TENANT => 'Tenant',
]);

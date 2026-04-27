CREATE TABLE `users` (
  `id` string PRIMARY KEY,
  `name` string,
  `email` string,
  `password_hash` string,
  `role` enum,
  `status` ENUM ('ADMIN', 'EVENT_ORGANIZER', 'TENANT'),
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `tenants` (
  `id` string PRIMARY KEY,
  `user_id` string,
  `organization_name` string,
  `contact_person` string,
  `contact_phone` string,
  `address` string,
  `registration_status` enum,
  `registered_at` timestamp,
  `approved_by` string,
  `approved_at` timestamp,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `event_organizers` (
  `id` string PRIMARY KEY,
  `user_id` string,
  `organization_name` string,
  `contact_person` string,
  `contact_phone` string,
  `address` string,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `venues` (
  `id` string PRIMARY KEY,
  `name` string,
  `address` string,
  `capacity` int,
  `description` string,
  `lowest_price` decimal,
  `highest_price` decimal,
  `available_from` timestamp,
  `available_to` timestamp,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `events` (
  `id` string PRIMARY KEY,
  `name` string,
  `description` string,
  `organizer_id` string,
  `venue_type` enum,
  `venue_id` string,
  `external_venue_name` string,
  `external_venue_address` string,
  `external_venue_capacity` int,
  `event_start` timestamp,
  `event_end` timestamp,
  `slot_size` int,
  `capacity` int,
  `status` enum,
  `approved_by` string,
  `approved_at` timestamp,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `venue_bookings` (
  `id` string PRIMARY KEY,
  `venue_id` string,
  `organizer_id` string,
  `event_id` string,
  `booking_start` timestamp,
  `booking_end` timestamp,
  `status` enum,
  `requested_at` timestamp,
  `approved_by` string,
  `approved_at` timestamp,
  `final_price` decimal,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `event_slots` (
  `id` string PRIMARY KEY,
  `event_id` string,
  `slot_number` int,
  `date_start` timestamp,
  `date_end` timestamp,
  `slot_width` int,
  `slot_long` int,
  `price` decimal,
  `is_booked` bool,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `event_registrations` (
  `id` string PRIMARY KEY,
  `event_id` string,
  `tenant_id` string,
  `registration_status` enum,
  `registered_at` timestamp,
  `approved_by` string,
  `approved_at` timestamp,
  `rejection_reason` text,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `registration_documents` (
  `id` string PRIMARY KEY,
  `event_registration_id` string,
  `document_type` enum,
  `file_url` text,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `registration_slots` (
  `id` string PRIMARY KEY,
  `event_registration_id` string,
  `slot_id` string,
  `status` enum,
  `assigned_at` timestamp,
  `created_at` timestamp,
  `updated_at` timestamp,
  `deleted_at` timestamp
);

CREATE TABLE `registration_attendances` (
  `id` string PRIMARY KEY,
  `event_registration_id` string,
  `attendance_status` enum,
  `checked_in_at` timestamp,
  `notes` text,
  `created_at` timestamp,
  `updated_at` timestamp
);

ALTER TABLE `tenants` ADD FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `event_organizers` ADD FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

ALTER TABLE `events` ADD FOREIGN KEY (`organizer_id`) REFERENCES `event_organizers` (`id`);

ALTER TABLE `events` ADD FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`);

ALTER TABLE `venue_bookings` ADD FOREIGN KEY (`venue_id`) REFERENCES `venues` (`id`);

ALTER TABLE `venue_bookings` ADD FOREIGN KEY (`organizer_id`) REFERENCES `event_organizers` (`id`);

ALTER TABLE `venue_bookings` ADD FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

ALTER TABLE `event_slots` ADD FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

ALTER TABLE `event_registrations` ADD FOREIGN KEY (`event_id`) REFERENCES `events` (`id`);

ALTER TABLE `event_registrations` ADD FOREIGN KEY (`tenant_id`) REFERENCES `tenants` (`id`);

ALTER TABLE `event_registrations` ADD FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`);

ALTER TABLE `registration_documents` ADD FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations` (`id`);

ALTER TABLE `registration_slots` ADD FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations` (`id`);

ALTER TABLE `registration_slots` ADD FOREIGN KEY (`slot_id`) REFERENCES `event_slots` (`id`);

ALTER TABLE `registration_attendances` ADD FOREIGN KEY (`event_registration_id`) REFERENCES `event_registrations` (`id`);

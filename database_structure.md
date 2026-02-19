# Database Structure: Farm Management System with IoT Integration

This document details the database schema of the Laravel project, derived from its migration files.

## Core Application Tables

### 1. `users` table

Stores user authentication and profile information.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`name`**: `VARCHAR(255)`
*   **`email`**: `VARCHAR(255)` (Unique)
*   **`email_verified_at`**: `TIMESTAMP` (Nullable)
*   **`password`**: `VARCHAR(255)`
*   **`remember_token`**: `VARCHAR(100)` (Nullable)
*   **`current_team_id`**: `BIGINT` (Foreign Key to `teams.id`, Nullable)
*   **`profile_photo_path`**: `VARCHAR(2048)` (Nullable)
*   **`two_factor_secret`**: `TEXT` (Nullable)
*   **`two_factor_recovery_codes`**: `TEXT` (Nullable)
*   **`two_factor_confirmed_at`**: `TIMESTAMP` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 2. `teams` table

Stores information about user teams, allowing for collaborative farm management.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`user_id`**: `BIGINT` (Foreign Key to `users.id`, Indexed) - Owner of the team
*   **`name`**: `VARCHAR(255)`
*   **`personal_team`**: `BOOLEAN`
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 3. `team_user` table (Pivot Table)

Represents the many-to-many relationship between users and teams, including roles within a team.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`team_id`**: `BIGINT` (Foreign Key to `teams.id`)
*   **`user_id`**: `BIGINT` (Foreign Key to `users.id`)
*   **`role`**: `VARCHAR(255)` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`
*   **Unique Constraint**: `team_id`, `user_id`

### 4. `team_invitations` table

Stores invitations for users to join teams.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`team_id`**: `BIGINT` (Foreign Key to `teams.id`, `ON DELETE CASCADE`)
*   **`email`**: `VARCHAR(255)`
*   **`role`**: `VARCHAR(255)` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`
*   **Unique Constraint**: `team_id`, `email`

### 5. `farms` table

Stores details about agricultural farms.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`name`**: `VARCHAR(255)`
*   **`team_id`**: `BIGINT` (Foreign Key to `teams.id`, `ON DELETE CASCADE`)
*   **`longitude`**: `DECIMAL(10,7)` (Nullable)
*   **`latitude`**: `DECIMAL(10,7)` (Nullable)
*   **`crop_id`**: `BIGINT` (Foreign Key to `crops.id`, `ON DELETE CASCADE`, Nullable)
*   **`description`**: `TEXT` (Nullable)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 6. `crops` table

Stores information about different crop types.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`name`**: `VARCHAR(255)`
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 7. `farm_sizes` table

Stores geographical points to define the boundaries (polygon) of a farm.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`farm_id`**: `BIGINT` (Foreign Key to `farms.id`, `ON DELETE CASCADE`)
*   **`latitude`**: `DECIMAL(10,7)`
*   **`longitude`**: `DECIMAL(10,7)`
*   **`order`**: `INT` (Order of the point in the polygon)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 8. `devices` table

Stores details about IoT devices deployed on farms.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`farm_id`**: `BIGINT` (Foreign Key to `farms.id`, `ON DELETE CASCADE`)
*   **`name`**: `VARCHAR(255)`
*   **`device_id`**: `VARCHAR(255)` (Unique) - Hardware identifier
*   **`description`**: `TEXT` (Nullable)
*   **`status`**: `VARCHAR(255)` (Default: 'active')
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`

### 9. `telemetry_readings` table

Stores sensor data readings from IoT devices.

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`device_id`**: `BIGINT` (Foreign Key to `devices.id`, `ON DELETE CASCADE`)
*   **`type`**: `VARCHAR(255)` (e.g., 'temperature', 'humidity')
*   **`value`**: `DECIMAL(10,2)`
*   **`unit`**: `VARCHAR(255)` (Nullable, e.g., 'C', '%')
*   **`recorded_at`**: `TIMESTAMP` (Default: current timestamp, Indexed)
*   **`created_at`**: `TIMESTAMP`
*   **`updated_at`**: `TIMESTAMP`
*   **Index**: `device_id`, `recorded_at`

## Supporting Laravel Framework Tables

These tables are standard Laravel components for various functionalities.

### 10. `password_reset_tokens` table

*   **`email`**: `VARCHAR(255)` (Primary Key)
*   **`token`**: `VARCHAR(255)`
*   **`created_at`**: `TIMESTAMP` (Nullable)

### 11. `sessions` table

*   **`id`**: `VARCHAR(255)` (Primary Key)
*   **`user_id`**: `BIGINT` (Foreign Key to `users.id`, Nullable, Indexed)
*   **`ip_address`**: `VARCHAR(45)` (Nullable)
*   **`user_agent`**: `TEXT` (Nullable)
*   **`payload`**: `LONGTEXT`
*   **`last_activity`**: `INT` (Indexed)

### 12. `cache` table

*   **`key`**: `VARCHAR(255)` (Primary Key)
*   **`value`**: `MEDIUMTEXT`
*   **`expiration`**: `INT`

### 13. `cache_locks` table

*   **`key`**: `VARCHAR(255)` (Primary Key)
*   **`owner`**: `VARCHAR(255)`
*   **`expiration`**: `INT`

### 14. `jobs` table

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`queue`**: `VARCHAR(255)` (Indexed)
*   **`payload`**: `LONGTEXT`
*   **`attempts`**: `TINYINT UNSIGNED`
*   **`reserved_at`**: `INT UNSIGNED` (Nullable)
*   **`available_at`**: `INT UNSIGNED`
*   **`created_at`**: `INT UNSIGNED`

### 15. `job_batches` table

*   **`id`**: `VARCHAR(255)` (Primary Key)
*   **`name`**: `VARCHAR(255)`
*   **`total_jobs`**: `INT`
*   **`pending_jobs`**: `INT`
*   **`failed_jobs`**: `INT`
*   **`failed_job_ids`**: `LONGTEXT`
*   **`options`**: `MEDIUMTEXT` (Nullable)
*   **`cancelled_at`**: `INT` (Nullable)
*   **`created_at`**: `INT`
*   **`finished_at`**: `INT` (Nullable)

### 16. `failed_jobs` table

*   **`id`**: `BIGINT` (Primary Key, Auto-increment)
*   **`uuid`**: `VARCHAR(255)` (Unique)
*   **`connection`**: `TEXT`
*   **`queue`**: `TEXT`
*   **`payload`**: `LONGTEXT`
*   **`exception`**: `LONGTEXT`
*   **`failed_at`**: `TIMESTAMP` (Default: current timestamp)

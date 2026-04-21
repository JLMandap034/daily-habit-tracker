# Database Schema

## users

- `id`
- `name`
- `email` unique
- `provider` nullable
- `provider_id` nullable
- `email_verified_at` nullable
- `password`
- `remember_token`
- `timestamps`

Indexes:
- `email`
- composite index on `provider`, `provider_id`

## habits

- `id`
- `user_id` foreign key
- `name`
- `description` nullable
- `color` nullable
- `icon` nullable
- `frequency_type`
- `frequency_days` JSON nullable
- `target_count` unsigned integer default `1`
- `active` boolean default `true`
- `archived_at` nullable
- `timestamps`

Indexes:
- `user_id`, `active`
- `user_id`, `archived_at`

## habit_logs

- `id`
- `habit_id` foreign key
- `user_id` foreign key
- `log_date`
- `completed` boolean default `false`
- `progress_count` unsigned integer default `0`
- `notes` nullable
- `timestamps`

Constraints:
- unique `user_id`, `habit_id`, `log_date`

Indexes:
- `user_id`, `log_date`
- `habit_id`, `log_date`

## personal_access_tokens

Standard Sanctum table used for mobile-ready bearer token authentication.

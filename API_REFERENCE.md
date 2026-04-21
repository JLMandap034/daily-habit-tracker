# API Reference

Base path: `/api`

Authenticated routes use Sanctum bearer tokens.

## Authentication

### POST `/api/login`

Request:

```json
{
  "email": "demo@habittracker.test",
  "password": "password",
  "device_name": "expo-ios"
}
```

Response:

```json
{
  "data": {
    "token": "plain-text-token",
    "token_type": "Bearer",
    "user": {
      "id": 1,
      "name": "Demo Habit User",
      "email": "demo@habittracker.test",
      "provider": null
    }
  }
}
```

### POST `/api/logout`

Response:

```json
{
  "message": "Logged out successfully."
}
```

### GET `/api/user`

Response:

```json
{
  "data": {
    "id": 1,
    "name": "Demo Habit User",
    "email": "demo@habittracker.test",
    "provider": null
  }
}
```

## Habits

### GET `/api/habits`

Returns all habits for the authenticated user.

### POST `/api/habits`

Request:

```json
{
  "name": "Read 10 Pages",
  "description": "Read before bed",
  "color": "#D97706",
  "icon": "book-open",
  "frequency_type": "specific_days",
  "frequency_days": [1, 2, 3, 4, 5],
  "target_count": 10,
  "active": true
}
```

### GET `/api/habits/{id}`

Returns a single habit.

### PUT `/api/habits/{id}`

Accepts the same payload as create.

### DELETE `/api/habits/{id}`

Response:

```json
{
  "message": "Habit deleted successfully."
}
```

## Check-ins

### GET `/api/checkins/today`

Returns today’s scheduled habits and current log state.

### POST `/api/checkins`

Request:

```json
{
  "habit_id": 3,
  "progress_count": 8,
  "completed": true,
  "log_date": "2026-04-20"
}
```

### PUT `/api/checkins/{id}`

Request:

```json
{
  "progress_count": 5,
  "completed": false,
  "notes": "Busy afternoon"
}
```

## Analytics

### GET `/api/analytics/overview`

Returns:
- summary cards
- today payload
- weekly chart payload
- monthly chart payload
- per-habit completion breakdown

### GET `/api/analytics/habits/{id}`

Returns:
- current streak
- longest streak
- overall completion rate
- weekly chart data
- monthly chart data
- recent log history

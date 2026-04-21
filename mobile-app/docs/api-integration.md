# API Integration

## Base URL

Use the Laravel app domain and append `/api`.

Examples:
- local: `http://daily-habit-tracker.test/api`
- production: `https://your-domain.com/api`

## Token Usage

After login:

```http
Authorization: Bearer {token}
Accept: application/json
Content-Type: application/json
```

## Core Calls

### Login

`POST /login`

### Current User

`GET /user`

### Habit List

`GET /habits`

### Create Habit

`POST /habits`

### Today Check-ins

`GET /checkins/today`

### Update Check-in

`POST /checkins`
`PUT /checkins/{id}`

### Overview Analytics

`GET /analytics/overview`

### Per-habit Analytics

`GET /analytics/habits/{id}`

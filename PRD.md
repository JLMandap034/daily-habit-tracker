# Product Requirements Document

## Product

Daily Habit Tracker helps users consistently complete recurring activities such as gym sessions, hydration, reading, coding, sleep, and meditation.

## Goals

- Make daily check-ins extremely fast
- Keep streaks fair by respecting habit schedules
- Surface useful weekly and monthly progress analytics
- Ship a Laravel-first web product with a future-friendly mobile API

## Target User

- Individuals building personal routines
- Knowledge workers tracking deep work or learning habits
- Fitness and wellness users tracking recovery and consistency

## Core Features

### Authentication

- Register, login, logout
- Forgot password and reset password
- Profile management
- Session auth for the web app
- Sanctum token auth for mobile-ready API usage

### Habit Management

- Create, edit, delete
- Archive and restore
- Configure daily or specific-day schedules
- Configure target counts for count-based habits

### Check-ins

- One log per habit per day
- Boolean completion support
- Count-based progress support
- Safe updates without duplicate records

### Streaks

- Current streak
- Longest streak
- Schedule-aware streak handling

### Analytics

- Daily summary
- Weekly summary
- Monthly summary
- Per-habit completion rate
- Streak leaderboard

### Mobile Readiness

- Clean JSON APIs
- Token authentication strategy
- Separate `mobile-app/` planning docs

## Non-Goals

- Social features
- Teams and sharing
- Push notifications
- Real-time collaboration

## Quality Bar

- Portfolio-quality UI
- Thin controllers and modular business logic
- Consistent API contracts
- Good test coverage across critical flows

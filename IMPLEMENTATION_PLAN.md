# Implementation Plan

## Phase 1

- Scaffold Laravel 12
- Install Breeze with Vue 3 + Inertia
- Install Sanctum and API routes
- Configure MySQL
- Create users, habits, and habit logs schema
- Add factories and demo seeding

## Phase 2

- Add habit policies and validation requests
- Build `HabitService`
- Implement habit CRUD controllers
- Build habit index, create, edit, and show pages

## Phase 3

- Add `HabitCheckInService`
- Add `UpsertHabitLogAction`
- Prevent duplicate daily logs
- Add `StreakCalculationService`
- Cover web check-in flows and streak rules with tests

## Phase 4

- Add `HabitAnalyticsService`
- Build dashboard analytics cards and charts
- Build analytics page
- Expose habit analytics on habit detail pages

## Phase 5

- Ship mobile-ready API controllers and resources
- Add API auth and analytics endpoints
- Create docs for database, auth, streak logic, Inertia architecture, and mobile usage
- Final polish and verification

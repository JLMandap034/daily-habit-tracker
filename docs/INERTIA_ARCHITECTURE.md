# Inertia Architecture

## Principle

This project is Laravel-first.

Vue lives inside the Laravel app under `resources/js`. There is no separate SPA frontend repository or standalone client folder.

## Web Request Flow

1. Laravel route matches a web URL.
2. Controller resolves domain data through services.
3. Controller renders an Inertia page.
4. Vue page receives minimal props and renders the UI.

## Frontend Organization

```text
resources/js/
  Components/
    Habits/
    Ui/
  Charts/
  Composables/
  Layouts/
  Pages/
    Analytics/
    Auth/
    Habits/
    Profile/
  Utils/
```

## Shared Rules

- Controllers stay thin
- Business logic stays in PHP services and actions
- Form validation stays in Laravel Form Requests
- Vue pages remain page-focused
- Reusable UI is extracted into components and composables

## Why This Matters

This keeps the web app productive now while still allowing the backend to serve a future mobile client cleanly.

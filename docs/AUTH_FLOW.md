# Auth Flow

## Web App

- Laravel Breeze handles registration, login, logout, password reset, and profile management.
- The web app uses session-based authentication and CSRF protection.
- Inertia pages rely on shared authenticated user props from `HandleInertiaRequests`.

## API / Mobile

- The API uses Sanctum personal access tokens.
- Mobile clients authenticate with `POST /api/login`.
- The backend returns a bearer token and user payload.
- Clients send `Authorization: Bearer {token}` on authenticated requests.
- Logout invalidates the current access token with `POST /api/logout`.

## Why This Split Works

- Session auth keeps the Laravel + Inertia web app simple and secure.
- Token auth avoids a future backend rewrite when a React Native or Flutter app is introduced.
- Both surfaces share the same policies, services, models, and validation rules.

## Optional Google Login

Google login was left as a documented extension point because it requires OAuth credentials and callback configuration that are environment-specific.

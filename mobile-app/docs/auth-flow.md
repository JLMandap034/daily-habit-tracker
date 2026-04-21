# Mobile Auth Flow

## Recommended Flow

1. User enters email and password.
2. App calls `POST /api/login`.
3. Backend returns bearer token and user object.
4. App stores token in secure storage.
5. App requests `/api/user` on app start to validate the session.
6. App clears token and local user state on logout.

## Storage Recommendation

- Expo SecureStore for Expo apps
- Keychain / Keystore wrappers for bare React Native

## Refresh Strategy

Sanctum personal access tokens do not require refresh tokens by default.

Recommended approach:
- keep the token until logout
- if a request returns `401`, redirect to login and clear the stored token

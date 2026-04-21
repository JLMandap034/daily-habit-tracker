# Mobile Ready Guide

## Current Strategy

The backend already exposes JSON endpoints for:
- authentication
- habits
- check-ins
- analytics

## Recommended Mobile Stack

- Expo
- React Native
- TypeScript
- React Navigation
- TanStack Query
- React Hook Form
- Zod
- SecureStore for token persistence

Flutter is also viable if the team prefers Dart.

## Auth Strategy

- Use `POST /api/login` with `device_name`
- Store the returned Sanctum token securely
- Send `Authorization: Bearer {token}` on each request
- Clear token on logout

## Endpoint Shape

Responses follow a predictable structure:
- `data` for resource payloads
- `message` for simple mutation confirmations

## Migration Safety

Because web and API both use the same services and policies, adding mobile screens later should mostly be a frontend effort.

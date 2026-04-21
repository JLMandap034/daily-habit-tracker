# Suggested Mobile Folder Structure

```text
mobile/
  src/
    api/
      client.ts
      auth.ts
      habits.ts
      checkins.ts
      analytics.ts
    components/
    features/
      auth/
      dashboard/
      habits/
      analytics/
      profile/
    hooks/
    navigation/
    screens/
    store/
    types/
    utils/
```

## Notes

- Keep API modules small and endpoint-focused.
- Store server payload types under `types/`.
- Use feature folders for screen logic and state.
- Prefer TanStack Query for server state and caching.

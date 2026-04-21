# Streak Logic

## Rules

1. Only scheduled days count toward a streak.
2. Unscheduled days do not break a streak.
3. Missing a scheduled day breaks the current streak.
4. The longest streak is the largest consecutive run of completed scheduled days.

## Supported Schedules

- `daily`
- `specific_days`

`frequency_days` stores ISO weekday numbers:
- `1` Monday
- `7` Sunday

## Current Streak

The service walks backward from the requested date:
- skip unscheduled days
- increment when a scheduled day is completed
- stop when a scheduled day is missing or incomplete

## Longest Streak

The service walks forward from habit creation:
- skip unscheduled days
- increment on completed scheduled days
- reset on missed scheduled days
- store the highest run

## Count-based Completion

A count-based habit is considered complete when:

`progress_count >= target_count`

Boolean habits are effectively target `1`.

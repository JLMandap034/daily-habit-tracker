function parseDateValue(value) {
    if (!value) {
        return null;
    }

    if (value instanceof Date) {
        return Number.isNaN(value.getTime()) ? null : value;
    }

    if (typeof value === 'string' && /^\d{4}-\d{2}-\d{2}$/.test(value)) {
        const [year, month, day] = value.split('-').map(Number);
        const localDate = new Date(year, month - 1, day);

        return Number.isNaN(localDate.getTime()) ? null : localDate;
    }

    const parsed = new Date(value);

    return Number.isNaN(parsed.getTime()) ? null : parsed;
}

export function formatReadableDate(value, options = {}) {
    const date = parseDateValue(value);

    if (!date) {
        return value || '';
    }

    return new Intl.DateTimeFormat('en-PH', {
        month: 'long',
        day: 'numeric',
        year: 'numeric',
        ...options,
    }).format(date);
}

export function formatReadableWeekdayDate(value) {
    return formatReadableDate(value, {
        weekday: 'short',
    });
}

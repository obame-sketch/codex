export function useDateFormat() {
  function formatDate(date: string | null, includeYear = true): string {
    if (!date) return '—'

    return new Intl.DateTimeFormat(
      'fr-FR',
      includeYear
        ? { day: 'numeric', month: 'short', year: 'numeric' }
        : { day: 'numeric', month: 'short' },
    ).format(new Date(`${date}T00:00:00`))
  }

  return { formatDate }
}

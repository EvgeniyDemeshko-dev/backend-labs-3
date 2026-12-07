const API_URL = '/php/api';

export async function fetchSubscriptions({ page = 1, perPage = 5, sort = 'service' } = {}) {
  const params = new URLSearchParams({
    page: String(page),
    per_page: String(perPage),
    sort,
  });
  const response = await fetch(`${API_URL}/subscriptions?${params}`, {
    headers: { Accept: 'application/json' },
  });
  if (!response.ok) {
    throw new Error('Не вдалося завантажити підписки');
  }
  return response.json();
}

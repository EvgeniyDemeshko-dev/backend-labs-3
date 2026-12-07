const API_URL = '/php/api';

export async function fetchSubscribers({ page = 1, perPage = 5, sort = 'name' } = {}) {
  const params = new URLSearchParams({
    page: String(page),
    per_page: String(perPage),
    sort,
  });
  const response = await fetch(`${API_URL}/subscribers?${params}`, {
    headers: { Accept: 'application/json' },
  });
  if (!response.ok) {
    throw new Error('Не вдалося завантажити підписників');
  }
  return response.json();
}

export async function createSubscriber(payload) {
  const response = await fetch(`${API_URL}/subscribers`, {
    method: 'POST',
    headers: {
      Accept: 'application/json',
      'Content-Type': 'application/json',
    },
    body: JSON.stringify(payload),
  });
  const data = await response.json().catch(() => ({}));
  return { ok: response.ok, status: response.status, data };
}

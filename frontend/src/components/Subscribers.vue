<template>
  <div class="page">
    <h1>Підписники</h1>
    <p class="lead">
      Дані йдуть через Nginx за адресою <code>/php/api</code>.
      Сортування: <code>sort</code>, розмір сторінки: <code>per_page</code>.
    </p>

    <form class="panel" @submit.prevent="submitSubscriber">
      <h2>Новий підписник</h2>
      <label>
        Ім'я
        <input v-model="form.name" type="text" name="name" />
      </label>
      <label>
        Email
        <input v-model="form.email" type="text" name="email" />
      </label>
      <div class="actions">
        <button type="submit">Створити</button>
        <button type="button" class="secondary" @click="sendInvalid">
          Надіслати невалідні дані
        </button>
      </div>
      <p v-if="formMessage" class="ok">{{ formMessage }}</p>
      <ul v-if="formErrors.length" class="errors">
        <li v-for="error in formErrors" :key="error">{{ error }}</li>
      </ul>
    </form>

    <div class="toolbar">
      <label>
        Сортування
        <select v-model="sort" @change="load(1)">
          <option value="name">Ім'я А-Я</option>
          <option value="-name">Ім'я Я-А</option>
          <option value="email">Email А-Я</option>
          <option value="-email">Email Я-А</option>
        </select>
      </label>
      <span v-if="meta">Сторінка {{ meta.current_page }} з {{ meta.last_page }}, усього {{ meta.total }}</span>
    </div>

    <div v-if="error" class="errors">{{ error }}</div>
    <div v-else-if="!subscribers.length" class="muted">Немає підписників</div>
    <div v-else class="cards">
      <article v-for="subscriber in subscribers" :key="subscriber.id" class="card">
        <h3>{{ subscriber.name }}</h3>
        <p>{{ subscriber.email }}</p>
        <p class="muted">Підписок: {{ subscriber.subscriptions?.length || 0 }}</p>
        <ul v-if="subscriber.subscriptions?.length">
          <li v-for="item in subscriber.subscriptions" :key="item.id">
            {{ item.service }} — {{ item.topic }}
          </li>
        </ul>
      </article>
    </div>

    <div class="pager">
      <button type="button" :disabled="!links.prev" @click="load(meta.current_page - 1)">Назад</button>
      <button type="button" :disabled="!links.next" @click="load(meta.current_page + 1)">Далі</button>
    </div>

    <h2>Підписки</h2>
    <p class="muted" v-if="subscriptionMeta">
      Сортування за сервісом, сторінка {{ subscriptionMeta.current_page }} з {{ subscriptionMeta.last_page }}
    </p>
    <table v-if="subscriptions.length">
      <thead>
        <tr>
          <th>Сервіс</th>
          <th>Тема</th>
          <th>Діє до</th>
        </tr>
      </thead>
      <tbody>
        <tr v-for="item in subscriptions" :key="item.id">
          <td>{{ item.service }}</td>
          <td>{{ item.topic }}</td>
          <td>{{ item.expired_at || '—' }}</td>
        </tr>
      </tbody>
    </table>
  </div>
</template>

<script>
import { createSubscriber, fetchSubscribers } from '@/services/subscribers.service.js'
import { fetchSubscriptions } from '@/services/subscriptions.service.js'

export default {
  data() {
    return {
      subscribers: [],
      subscriptions: [],
      meta: null,
      links: {},
      subscriptionMeta: null,
      sort: 'name',
      error: '',
      form: { name: '', email: '' },
      formErrors: [],
      formMessage: '',
    }
  },
  async created() {
    await this.load(1)
    await this.loadSubscriptions()
  },
  methods: {
    async load(page) {
      this.error = ''
      try {
        const payload = await fetchSubscribers({ page, perPage: 5, sort: this.sort })
        this.subscribers = payload.data
        this.meta = payload.meta
        this.links = payload.links
      } catch (error) {
        this.error = error.message
      }
    },
    async loadSubscriptions() {
      const payload = await fetchSubscriptions({ page: 1, perPage: 5, sort: 'service' })
      this.subscriptions = payload.data
      this.subscriptionMeta = payload.meta
    },
    async submitSubscriber() {
      this.formErrors = []
      this.formMessage = ''
      const result = await createSubscriber(this.form)
      if (!result.ok) {
        this.formErrors = this.flattenErrors(result.data)
        return
      }
      this.formMessage = `Створено: ${result.data.name}`
      this.form = { name: '', email: '' }
      await this.load(1)
    },
    async sendInvalid() {
      this.formErrors = []
      this.formMessage = ''
      const result = await createSubscriber({ name: '', email: 'не-email' })
      this.formErrors = this.flattenErrors(result.data)
    },
    flattenErrors(payload) {
      const errors = payload?.errors
      if (!errors) {
        return [payload?.message || 'Помилка запиту']
      }
      return Object.values(errors).flat()
    },
  },
}
</script>

<style scoped>
.page {
  text-align: left;
}

.lead,
.muted {
  color: var(--color-text);
}

.panel,
.card {
  border: 1px solid var(--color-border);
  border-radius: 8px;
  padding: 16px;
  margin: 16px 0;
}

.panel label,
.toolbar label {
  display: flex;
  flex-direction: column;
  gap: 6px;
  margin-bottom: 12px;
}

input,
select,
button {
  font: inherit;
  padding: 8px 10px;
}

.actions,
.pager,
.toolbar {
  display: flex;
  gap: 12px;
  align-items: center;
  flex-wrap: wrap;
}

button {
  background: hsla(160, 100%, 37%, 1);
  color: #fff;
  border: 0;
  border-radius: 4px;
  cursor: pointer;
}

button.secondary {
  background: #8a4b08;
}

button:disabled {
  opacity: 0.45;
  cursor: default;
}

.cards {
  display: grid;
  grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
  gap: 12px;
}

.errors {
  color: #b42318;
  padding-left: 18px;
}

.ok {
  color: hsla(160, 100%, 30%, 1);
}

table {
  width: 100%;
  border-collapse: collapse;
  margin-top: 8px;
}

th,
td {
  border-bottom: 1px solid var(--color-border);
  text-align: left;
  padding: 8px 6px;
}
</style>

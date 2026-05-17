<script setup lang="ts">
import { computed } from 'vue'
import { RouterLink, RouterView, useRoute } from 'vue-router'

type Breadcrumb = {
  title: string
  to?: string
}

const route = useRoute()

const navigationItems = [
  {
    title: 'Склад',
    to: '/warehouse',
  },
]

const pageTitle = computed(() => route.meta.title?.toString() || 'Stock Flow')

const breadcrumbs = computed<Breadcrumb[]>(() => {
  const items = route.meta.breadcrumbs

  if (Array.isArray(items)) {
    return items as Breadcrumb[]
  }

  return [{ title: 'Главная', to: '/' }, { title: pageTitle.value }]
})
</script>

<template>
  <div class="app-shell">
    <aside class="app-aside" aria-label="Основная навигация">
      <RouterLink class="brand" to="/warehouse">
        <span class="brand-mark">SF</span>
        <span>
          <span class="brand-name">Stock Flow</span>
          <span class="brand-caption">Складской учет</span>
        </span>
      </RouterLink>

      <nav class="aside-nav">
        <RouterLink
          v-for="item in navigationItems"
          :key="item.to"
          class="nav-link"
          active-class="nav-link--active"
          :to="item.to"
        >
          {{ item.title }}
        </RouterLink>
      </nav>
    </aside>

    <div class="app-frame">
      <header class="app-header">
        <div>
          <p class="header-caption">Панель управления</p>
          <h1>{{ pageTitle }}</h1>
        </div>

        <div class="header-actions">
          <button class="icon-button" type="button" aria-label="Поиск">⌕</button>
          <button class="icon-button" type="button" aria-label="Уведомления">!</button>
        </div>
      </header>

      <main class="app-main">
        <nav class="breadcrumbs" aria-label="Хлебные крошки">
          <ol>
            <li v-for="(item, index) in breadcrumbs" :key="`${item.title}-${index}`">
              <RouterLink v-if="item.to && index < breadcrumbs.length - 1" :to="item.to">
                {{ item.title }}
              </RouterLink>
              <span v-else>{{ item.title }}</span>
            </li>
          </ol>
        </nav>

        <section class="content-surface">
          <RouterView />
        </section>
      </main>

      <footer class="app-footer">
        <span>Stock Flow</span>
        <span>Складской учет и контроль остатков</span>
      </footer>
    </div>
  </div>
</template>

<style scoped>
.app-shell {
  display: grid;
  min-height: 100vh;
  grid-template-columns: 264px minmax(0, 1fr);
  color: #111827;
  background: #f4f6f8;
}

.app-aside {
  display: flex;
  flex-direction: column;
  gap: 24px;
  padding: 20px 16px;
  border-right: 1px solid #e5e7eb;
  background: #ffffff;
}

.brand {
  display: flex;
  align-items: center;
  gap: 12px;
  color: inherit;
  text-decoration: none;
}

.brand-mark {
  display: grid;
  width: 42px;
  height: 42px;
  color: #ffffff;
  background: #1f2937;
  border-radius: 8px;
  font-size: 0.9rem;
  font-weight: 700;
  place-items: center;
}

.brand-name,
.brand-caption {
  display: block;
}

.brand-name {
  font-weight: 700;
  line-height: 1.2;
}

.brand-caption,
.header-caption {
  color: #6b7280;
  font-size: 0.78rem;
  line-height: 1.4;
}

.aside-nav {
  display: grid;
  gap: 6px;
}

.nav-link {
  display: flex;
  min-height: 40px;
  align-items: center;
  padding: 0 12px;
  color: #4b5563;
  border-radius: 8px;
  font-weight: 600;
  text-decoration: none;
}

.nav-link:hover,
.nav-link--active {
  color: #111827;
  background: #eef2ff;
}

.app-frame {
  display: grid;
  min-width: 0;
  min-height: 100vh;
  grid-template-rows: auto 1fr auto;
}

.app-header {
  display: flex;
  min-height: 72px;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 0 28px;
  border-bottom: 1px solid #e5e7eb;
  background: #ffffff;
}

.app-header h1 {
  margin: 2px 0 0;
  font-size: 1.35rem;
  line-height: 1.2;
}

.header-caption {
  margin: 0;
}

.header-actions {
  display: flex;
  gap: 8px;
}

.icon-button {
  width: 38px;
  height: 38px;
  color: #4b5563;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  background: #ffffff;
  cursor: pointer;
}

.icon-button:hover {
  color: #111827;
  background: #f9fafb;
}

.app-main {
  display: grid;
  align-content: start;
  gap: 14px;
  padding: 22px 28px;
}

.breadcrumbs ol {
  display: flex;
  flex-wrap: wrap;
  gap: 8px;
  margin: 0;
  padding: 0;
  color: #6b7280;
  font-size: 0.88rem;
  list-style: none;
}

.breadcrumbs li:not(:last-child)::after {
  margin-left: 8px;
  color: #9ca3af;
  content: '/';
}

.breadcrumbs a {
  color: #4b5563;
  text-decoration: none;
}

.breadcrumbs a:hover {
  color: #111827;
}

.content-surface {
  min-height: 420px;
  padding: 24px;
  border: 1px solid #e5e7eb;
  border-radius: 8px;
  background: #ffffff;
}

.app-footer {
  display: flex;
  min-height: 56px;
  align-items: center;
  justify-content: space-between;
  gap: 16px;
  padding: 0 28px;
  color: #6b7280;
  border-top: 1px solid #e5e7eb;
  background: #ffffff;
  font-size: 0.86rem;
}

@media (max-width: 860px) {
  .app-shell {
    grid-template-columns: 1fr;
  }

  .app-aside {
    position: sticky;
    top: 0;
    z-index: 10;
    gap: 14px;
    border-right: 0;
    border-bottom: 1px solid #e5e7eb;
  }

  .aside-nav {
    grid-auto-flow: column;
    grid-auto-columns: max-content;
    overflow-x: auto;
  }

  .app-header,
  .app-main,
  .app-footer {
    padding-inline: 18px;
  }

  .app-footer {
    align-items: flex-start;
    flex-direction: column;
    justify-content: center;
    padding-block: 12px;
  }
}
</style>

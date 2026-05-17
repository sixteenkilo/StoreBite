import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      component: () => import('@/layouts/AppLayout.vue'),
      children: [
        {
          path: '',
          redirect: { name: 'warehouse' },
        },
        {
          path: 'warehouse',
          name: 'warehouse',
          component: () => import('@/views/WarehouseView.vue'),
          meta: {
            title: 'Склад',
            breadcrumbs: [
              { title: 'Главная', to: '/' },
              { title: 'Склад' },
            ],
          },
        },
      ],
    },
  ],
})

export default router

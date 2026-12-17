import { createRouter, createWebHistory } from 'vue-router';
import Login from './components/Login.vue';
import Register from './components/Register.vue';
import Dashboard from './components/Dashboard.vue';
import Obras from './components/Obras.vue';
import Empresas from './components/Empresas.vue';
import Alertas from './components/Alertas.vue';
import PublicObras from './components/PublicObras.vue';

const routes = [
  { path: '/login', component: Login },
  { path: '/register', component: Register },
  { path: '/', component: Dashboard, meta: { requiresAuth: true } },
  { path: '/obras', component: Obras, meta: { requiresAuth: true } },
  { path: '/empresas', component: Empresas, meta: { requiresAuth: true } },
  { path: '/alertas', component: Alertas, meta: { requiresAuth: true } },
  { path: '/public', component: PublicObras },
];

const router = createRouter({
  history: createWebHistory(),
  routes,
});

router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token');
  if (to.meta.requiresAuth && !token) {
    next('/login');
  } else if ((to.path === '/login' || to.path === '/register') && token) {
    next('/');
  } else {
    next();
  }
});

export default router;
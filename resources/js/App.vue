<template>
  <div id="app" class="min-h-screen bg-gray-100">
    <nav class="bg-white shadow-lg">
      <div class="max-w-7xl mx-auto px-4">
        <div class="flex justify-between h-16">
          <div class="flex items-center">
            <h1 class="text-xl font-bold text-gray-800">SIGOP - Sistema de Gestão de Obras Públicas</h1>
          </div>
          <div class="flex items-center space-x-4" v-if="isAuthenticated">
            <router-link to="/" class="text-gray-700 hover:text-gray-900">Dashboard</router-link>
            <router-link to="/obras" class="text-gray-700 hover:text-gray-900">Obras</router-link>
            <router-link to="/empresas" class="text-gray-700 hover:text-gray-900">Empresas</router-link>
            <router-link to="/alertas" class="text-gray-700 hover:text-gray-900">Alertas</router-link>
            <button @click="logout" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
              Logout
            </button>
          </div>
          <div v-else>
            <router-link to="/login" class="text-indigo-600 hover:text-indigo-500 mr-4">Login</router-link>
            <router-link to="/register" class="text-indigo-600 hover:text-indigo-500">Register</router-link>
          </div>
        </div>
      </div>
    </nav>

    <main class="max-w-7xl mx-auto py-6 sm:px-6 lg:px-8">
      <router-view />
    </main>
  </div>
</template>

<script>
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
  name: 'App',
  setup() {
    const user = ref(null);
    const isAuthenticated = ref(false);

    const checkAuth = async () => {
      const token = localStorage.getItem('token');
      if (token) {
        axios.defaults.headers.common['Authorization'] = `Bearer ${token}`;
        try {
          const response = await axios.get('/api/me');
          user.value = response.data;
          isAuthenticated.value = true;
        } catch (error) {
          localStorage.removeItem('token');
          delete axios.defaults.headers.common['Authorization'];
        }
      }
    };

    const logout = () => {
      localStorage.removeItem('token');
      delete axios.defaults.headers.common['Authorization'];
      user.value = null;
      isAuthenticated.value = false;
      window.location.href = '/login';
    };

    onMounted(checkAuth);

    return {
      user,
      isAuthenticated,
      logout
    };
  }
}
</script>
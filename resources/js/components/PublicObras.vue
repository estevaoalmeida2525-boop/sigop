<template>
  <div class="px-4 py-6 sm:px-0">
    <div class="border-4 border-dashed border-gray-200 rounded-lg p-6">
      <h1 class="text-2xl font-bold text-gray-900 mb-6">Obras Públicas - Acesso Público</h1>

      <div class="mb-6">
        <input
          v-model="search"
          type="text"
          placeholder="Buscar por nome ou província..."
          class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
        />
      </div>

      <div v-if="loading" class="text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="obra in filteredObras" :key="obra.id" class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">{{ obra.nome }}</h3>
            <p class="text-sm text-gray-600 mb-2">{{ obra.descricao }}</p>
            <div class="space-y-1 text-sm">
              <p><strong>Província:</strong> {{ obra.provincia }}</p>
              <p><strong>Estado:</strong> {{ obra.estado }}</p>
              <p v-if="obra.data_inicio"><strong>Data Início:</strong> {{ formatDate(obra.data_inicio) }}</p>
              <p v-if="obra.data_fim"><strong>Data Fim:</strong> {{ formatDate(obra.data_fim) }}</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';

export default {
  name: 'PublicObras',
  setup() {
    const obras = ref([]);
    const loading = ref(true);
    const search = ref('');

    const fetchObras = async () => {
      try {
        const response = await axios.get('/api/public/obras');
        obras.value = response.data;
      } catch (error) {
        console.error('Erro ao carregar obras:', error);
      } finally {
        loading.value = false;
      }
    };

    const filteredObras = computed(() => {
      if (!search.value) return obras.value;
      return obras.value.filter(obra =>
        obra.nome.toLowerCase().includes(search.value.toLowerCase()) ||
        obra.provincia.toLowerCase().includes(search.value.toLowerCase())
      );
    });

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('pt-BR');
    };

    onMounted(fetchObras);

    return {
      obras,
      loading,
      search,
      filteredObras,
      formatDate
    };
  }
}
</script>
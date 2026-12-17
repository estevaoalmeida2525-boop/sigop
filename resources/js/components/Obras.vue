<template>
  <div class="px-4 py-6 sm:px-0">
    <div class="border-4 border-dashed border-gray-200 rounded-lg p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Gestão de Obras</h1>
        <button
          @click="showCreateModal = true"
          class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded"
        >
          Nova Obra
        </button>
      </div>

      <!-- Filters -->
      <div class="mb-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <select
          v-model="filters.provincia"
          class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
        >
          <option value="">Todas as Províncias</option>
          <option v-for="provincia in provincias" :key="provincia" :value="provincia">{{ provincia }}</option>
        </select>
        <select
          v-model="filters.estado"
          class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
        >
          <option value="">Todos os Estados</option>
          <option value="planejada">Planejada</option>
          <option value="em_andamento">Em Andamento</option>
          <option value="concluida">Concluída</option>
          <option value="suspensa">Suspensa</option>
          <option value="cancelada">Cancelada</option>
        </select>
        <select
          v-model="filters.empresa_id"
          class="border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
        >
          <option value="">Todas as Empresas</option>
          <option v-for="empresa in empresas" :key="empresa.id" :value="empresa.id">{{ empresa.nome }}</option>
        </select>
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
              <p><strong>Empresa:</strong> {{ obra.empresa?.nome }}</p>
              <p v-if="obra.data_inicio"><strong>Data Início:</strong> {{ formatDate(obra.data_inicio) }}</p>
              <p v-if="obra.data_fim"><strong>Data Fim:</strong> {{ formatDate(obra.data_fim) }}</p>
            </div>
            <div class="mt-4 flex space-x-2">
              <button
                @click="editObra(obra)"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded text-sm"
              >
                Editar
              </button>
              <button
                @click="viewMonitoramento(obra)"
                class="bg-green-500 hover:bg-green-700 text-white font-bold py-1 px-2 rounded text-sm"
              >
                Monitoramento
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <div v-if="showCreateModal || editingObra" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full" @click="closeModal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white" @click.stop>
          <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              {{ editingObra ? 'Editar Obra' : 'Nova Obra' }}
            </h3>
            <form @submit.prevent="saveObra">
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Nome</label>
                <input
                  v-model="form.nome"
                  type="text"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Descrição</label>
                <textarea
                  v-model="form.descricao"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                ></textarea>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Província</label>
                <input
                  v-model="form.provincia"
                  type="text"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Estado</label>
                <select
                  v-model="form.estado"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                  <option value="planejada">Planejada</option>
                  <option value="em_andamento">Em Andamento</option>
                  <option value="concluida">Concluída</option>
                  <option value="suspensa">Suspensa</option>
                  <option value="cancelada">Cancelada</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Empresa</label>
                <select
                  v-model="form.empresa_id"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                  <option value="">Selecione uma empresa</option>
                  <option v-for="empresa in empresas" :key="empresa.id" :value="empresa.id">{{ empresa.nome }}</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Data Início</label>
                <input
                  v-model="form.data_inicio"
                  type="date"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Data Fim</label>
                <input
                  v-model="form.data_fim"
                  type="date"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>
              <div class="flex justify-end space-x-2">
                <button
                  type="button"
                  @click="closeModal"
                  class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded"
                >
                  Cancelar
                </button>
                <button
                  type="submit"
                  :disabled="saving"
                  class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded disabled:opacity-50"
                >
                  <span v-if="saving">Salvando...</span>
                  <span v-else>Salvar</span>
                </button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import { ref, onMounted, computed } from 'vue';
import axios from 'axios';
import { useRouter } from 'vue-router';

export default {
  name: 'Obras',
  setup() {
    const obras = ref([]);
    const empresas = ref([]);
    const loading = ref(true);
    const showCreateModal = ref(false);
    const editingObra = ref(null);
    const saving = ref(false);
    const router = useRouter();

    const filters = ref({
      provincia: '',
      estado: '',
      empresa_id: ''
    });

    const form = ref({
      nome: '',
      descricao: '',
      provincia: '',
      estado: 'planejada',
      empresa_id: '',
      data_inicio: '',
      data_fim: ''
    });

    const fetchObras = async () => {
      try {
        const params = {};
        if (filters.value.provincia) params.provincia = filters.value.provincia;
        if (filters.value.estado) params.estado = filters.value.estado;
        if (filters.value.empresa_id) params.empresa_id = filters.value.empresa_id;

        const response = await axios.get('/api/obras', { params });
        obras.value = response.data;
      } catch (error) {
        console.error('Erro ao carregar obras:', error);
      } finally {
        loading.value = false;
      }
    };

    const fetchEmpresas = async () => {
      try {
        const response = await axios.get('/api/empresas');
        empresas.value = response.data;
      } catch (error) {
        console.error('Erro ao carregar empresas:', error);
      }
    };

    const filteredObras = computed(() => obras.value);

    const saveObra = async () => {
      saving.value = true;
      try {
        if (editingObra.value) {
          await axios.put(`/api/obras/${editingObra.value.id}`, form.value);
        } else {
          await axios.post('/api/obras', form.value);
        }
        await fetchObras();
        closeModal();
      } catch (error) {
        console.error('Erro ao salvar obra:', error);
      } finally {
        saving.value = false;
      }
    };

    const editObra = (obra) => {
      editingObra.value = obra;
      form.value = {
        ...obra,
        empresa_id: obra.empresa_id,
        data_inicio: obra.data_inicio ? obra.data_inicio.split('T')[0] : '',
        data_fim: obra.data_fim ? obra.data_fim.split('T')[0] : ''
      };
      showCreateModal.value = false;
    };

    const viewMonitoramento = (obra) => {
      router.push(`/obras/${obra.id}/monitoramento`);
    };

    const closeModal = () => {
      showCreateModal.value = false;
      editingObra.value = null;
      form.value = {
        nome: '',
        descricao: '',
        provincia: '',
        estado: 'planejada',
        empresa_id: '',
        data_inicio: '',
        data_fim: ''
      };
    };

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('pt-BR');
    };

    const provincias = ['Luanda', 'Benguela', 'Huambo', 'Huíla', 'Cunene', 'Namibe', 'Cuando Cubango', 'Moxico', 'Bié', 'Uíge', 'Zaire', 'Bengo', 'Cuanza Norte', 'Cuanza Sul', 'Malanje', 'Lunda Norte', 'Lunda Sul', 'Cabinda'];

    onMounted(async () => {
      await Promise.all([fetchObras(), fetchEmpresas()]);
    });

    return {
      obras,
      empresas,
      loading,
      showCreateModal,
      editingObra,
      saving,
      filters,
      form,
      filteredObras,
      saveObra,
      editObra,
      viewMonitoramento,
      closeModal,
      formatDate,
      provincias
    };
  }
}
</script>
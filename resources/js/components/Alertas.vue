<template>
  <div class="px-4 py-6 sm:px-0">
    <div class="border-4 border-dashed border-gray-200 rounded-lg p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Sistema de Alertas</h1>
        <button
          @click="showCreateModal = true"
          class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded"
        >
          Novo Alerta
        </button>
      </div>

      <div v-if="loading" class="text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
      </div>

      <div v-else class="space-y-4">
        <div v-for="alerta in alertas" :key="alerta.id" class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-6">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="text-lg font-medium text-gray-900 mb-2">{{ alerta.obra?.nome }}</h3>
                <p class="text-sm text-gray-600 mb-2">{{ alerta.mensagem }}</p>
                <div class="space-y-1 text-sm">
                  <p><strong>Tipo:</strong> {{ alerta.tipo }}</p>
                  <p><strong>Status:</strong>
                    <span :class="alerta.status === 'ativo' ? 'text-red-600' : 'text-green-600'">
                      {{ alerta.status }}
                    </span>
                  </p>
                  <p><strong>Data:</strong> {{ formatDate(alerta.data) }}</p>
                </div>
              </div>
              <div class="ml-4">
                <button
                  @click="editAlerta(alerta)"
                  class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded text-sm"
                >
                  Editar
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <div v-if="showCreateModal || editingAlerta" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full" @click="closeModal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white" @click.stop>
          <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              {{ editingAlerta ? 'Editar Alerta' : 'Novo Alerta' }}
            </h3>
            <form @submit.prevent="saveAlerta">
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Obra</label>
                <select
                  v-model="form.obra_id"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                  <option value="">Selecione uma obra</option>
                  <option v-for="obra in obras" :key="obra.id" :value="obra.id">{{ obra.nome }}</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Tipo</label>
                <select
                  v-model="form.tipo"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                  <option value="atraso">Atraso</option>
                  <option value="degradacao">Degradação</option>
                  <option value="garantia">Garantia</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Mensagem</label>
                <textarea
                  v-model="form.mensagem"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                ></textarea>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Status</label>
                <select
                  v-model="form.status"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                >
                  <option value="ativo">Ativo</option>
                  <option value="resolvido">Resolvido</option>
                </select>
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Data</label>
                <input
                  v-model="form.data"
                  type="date"
                  required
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
import { ref, onMounted } from 'vue';
import axios from 'axios';

export default {
  name: 'Alertas',
  setup() {
    const alertas = ref([]);
    const obras = ref([]);
    const loading = ref(true);
    const showCreateModal = ref(false);
    const editingAlerta = ref(null);
    const saving = ref(false);

    const form = ref({
      obra_id: '',
      tipo: 'atraso',
      mensagem: '',
      status: 'ativo',
      data: new Date().toISOString().split('T')[0]
    });

    const fetchAlertas = async () => {
      try {
        const response = await axios.get('/api/alertas');
        alertas.value = response.data;
      } catch (error) {
        console.error('Erro ao carregar alertas:', error);
      } finally {
        loading.value = false;
      }
    };

    const fetchObras = async () => {
      try {
        const response = await axios.get('/api/obras');
        obras.value = response.data;
      } catch (error) {
        console.error('Erro ao carregar obras:', error);
      }
    };

    const saveAlerta = async () => {
      saving.value = true;
      try {
        if (editingAlerta.value) {
          await axios.put(`/api/alertas/${editingAlerta.value.id}`, form.value);
        } else {
          await axios.post('/api/alertas', form.value);
        }
        await fetchAlertas();
        closeModal();
      } catch (error) {
        console.error('Erro ao salvar alerta:', error);
      } finally {
        saving.value = false;
      }
    };

    const editAlerta = (alerta) => {
      editingAlerta.value = alerta;
      form.value = {
        ...alerta,
        data: alerta.data.split('T')[0]
      };
      showCreateModal.value = false;
    };

    const closeModal = () => {
      showCreateModal.value = false;
      editingAlerta.value = null;
      form.value = {
        obra_id: '',
        tipo: 'atraso',
        mensagem: '',
        status: 'ativo',
        data: new Date().toISOString().split('T')[0]
      };
    };

    const formatDate = (date) => {
      return new Date(date).toLocaleDateString('pt-BR');
    };

    onMounted(async () => {
      await Promise.all([fetchAlertas(), fetchObras()]);
    });

    return {
      alertas,
      obras,
      loading,
      showCreateModal,
      editingAlerta,
      saving,
      form,
      saveAlerta,
      editAlerta,
      closeModal,
      formatDate
    };
  }
}
</script>
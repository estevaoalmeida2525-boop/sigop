<template>
  <div class="px-4 py-6 sm:px-0">
    <div class="border-4 border-dashed border-gray-200 rounded-lg p-6">
      <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Gestão de Empresas</h1>
        <button
          @click="showCreateModal = true"
          class="bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded"
        >
          Nova Empresa
        </button>
      </div>

      <div v-if="loading" class="text-center">
        <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-indigo-600 mx-auto"></div>
      </div>

      <div v-else class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <div v-for="empresa in empresas" :key="empresa.id" class="bg-white overflow-hidden shadow rounded-lg">
          <div class="p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-2">{{ empresa.nome }}</h3>
            <div class="space-y-1 text-sm">
              <p><strong>Email:</strong> {{ empresa.email }}</p>
              <p v-if="empresa.telefone"><strong>Telefone:</strong> {{ empresa.telefone }}</p>
              <p><strong>Status:</strong>
                <span :class="empresa.status === 'ativo' ? 'text-green-600' : 'text-red-600'">
                  {{ empresa.status }}
                </span>
              </p>
            </div>
            <div class="mt-4 flex space-x-2">
              <button
                @click="editEmpresa(empresa)"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-2 rounded text-sm"
              >
                Editar
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Create/Edit Modal -->
      <div v-if="showCreateModal || editingEmpresa" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full" @click="closeModal">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white" @click.stop>
          <div class="mt-3">
            <h3 class="text-lg font-medium text-gray-900 mb-4">
              {{ editingEmpresa ? 'Editar Empresa' : 'Nova Empresa' }}
            </h3>
            <form @submit.prevent="saveEmpresa">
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
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input
                  v-model="form.email"
                  type="email"
                  required
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Telefone</label>
                <input
                  v-model="form.telefone"
                  type="text"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Endereço</label>
                <textarea
                  v-model="form.endereco"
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
                  <option value="suspenso">Suspenso</option>
                </select>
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
  name: 'Empresas',
  setup() {
    const empresas = ref([]);
    const loading = ref(true);
    const showCreateModal = ref(false);
    const editingEmpresa = ref(null);
    const saving = ref(false);

    const form = ref({
      nome: '',
      email: '',
      telefone: '',
      endereco: '',
      status: 'ativo'
    });

    const fetchEmpresas = async () => {
      try {
        const response = await axios.get('/api/empresas');
        empresas.value = response.data;
      } catch (error) {
        console.error('Erro ao carregar empresas:', error);
      } finally {
        loading.value = false;
      }
    };

    const saveEmpresa = async () => {
      saving.value = true;
      try {
        if (editingEmpresa.value) {
          await axios.put(`/api/empresas/${editingEmpresa.value.id}`, form.value);
        } else {
          await axios.post('/api/empresas', form.value);
        }
        await fetchEmpresas();
        closeModal();
      } catch (error) {
        console.error('Erro ao salvar empresa:', error);
      } finally {
        saving.value = false;
      }
    };

    const editEmpresa = (empresa) => {
      editingEmpresa.value = empresa;
      form.value = { ...empresa };
      showCreateModal.value = false;
    };

    const closeModal = () => {
      showCreateModal.value = false;
      editingEmpresa.value = null;
      form.value = {
        nome: '',
        email: '',
        telefone: '',
        endereco: '',
        status: 'ativo'
      };
    };

    onMounted(fetchEmpresas);

    return {
      empresas,
      loading,
      showCreateModal,
      editingEmpresa,
      saving,
      form,
      saveEmpresa,
      editEmpresa,
      closeModal
    };
  }
}
</script>
<template>
  <AuthenticatedLayout>
    <div class="py-6">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Success/Error Messages -->
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ $page.props.flash.success }}
        </div>
        <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
          {{ $page.props.flash.error }}
        </div>

        <!-- Page Header -->
        <div class="mb-6">
          <h1 class="text-2xl font-bold text-gray-900">User Dashboard</h1>
          <p class="text-gray-600">Manage your users efficiently</p>
        </div>

        <!-- Search and Add User -->
        <div class="mb-6 flex justify-between items-center">
          <div class="flex-1 max-w-md">
            <input
              type="text"
              v-model="searchQuery"
              @input="performSearch"
              placeholder="Search users by name, email, or address..."
              class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
            />
          </div>
          <button
            @click="showAddModal = true"
            class="ml-4 px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
          >
            Add User
          </button>
        </div>

        <!-- Users Table -->
        <div class="bg-white rounded-lg shadow overflow-hidden">
          <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
              <tr>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Name
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Email
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Address
                </th>
                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Actions
                </th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <tr 
                v-for="user in users?.data || []" 
                :key="user.id"
                class="hover:bg-gray-50"
              >
                <!-- Name -->
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm font-medium text-gray-900">
                    {{ user.first_name }} {{ user.last_name }}
                  </div>
                </td>

                <!-- Email -->
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900">{{ user.email }}</div>
                </td>

                <!-- Address -->
                <td class="px-6 py-4 whitespace-nowrap">
                  <div class="text-sm text-gray-900" v-if="user.address && user.address.street">
                    {{ user.address.street }}, {{ user.address.city }}, {{ user.address.country }}
                  </div>
                  <div class="text-sm text-gray-400" v-else>
                    No address
                  </div>
                </td>

                <!-- Actions -->
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  <div class="flex space-x-2">
                    <!-- View Icon Button -->
                    <button
                      @click="viewUser(user.id)"
                      class="p-2 text-green-600 hover:text-green-900 rounded hover:bg-green-50"
                      title="View"
                    >
                      <!-- Heroicons Eye -->
                     <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                      </svg>
                    </button>
                    <!-- Edit Icon Button -->
                    <button
                      @click="editUser(user)"
                      class="p-2 text-blue-600 hover:text-blue-900 rounded hover:bg-blue-50"
                      title="Edit"
                    >
                      <!-- Heroicons Pencil -->
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l6 6L21 9l-6-6-6 6z" />
                      </svg>
                    </button>

                    <!-- Delete Icon Button -->
                    <button
                      @click="confirmDelete(user)"
                      class="p-2 text-red-600 hover:text-red-900 rounded hover:bg-red-50"
                      title="Delete"
                    >
                      <!-- Heroicons Trash -->
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5-4h4m-4 0a2 2 0 00-2 2v0a2 2 0 002-2zm4 0a2 2 0 012 2v0a2 2 0 00-2-2z" />
                      </svg>
                    </button>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
          </div>
          <!-- Pagination -->
          <div v-if="users?.data?.length > 0" class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
            <div class="flex justify-between items-center">
              <div class="text-sm text-gray-700">
                Showing {{ users?.from || 0 }} to {{ users?.to || 0 }} of {{ users?.total || 0 }} results
              </div>
              <div class="flex space-x-2">
                <a
                  v-for="link in users?.links || []"
                  :key="link.label"
                  :href="link.url || '#'"
                  @click.prevent="handlePagination(link.url)"
                  class="px-3 py-1 rounded border cursor-pointer"
                  :class="{
                    'bg-blue-600 text-white border-blue-600': link.active,
                    'text-gray-700 border-gray-300 hover:bg-gray-50': !link.active && link.url,
                    'text-gray-400 border-gray-200 cursor-not-allowed': !link.url
                  }"
                  v-html="link.label"
                />
              </div>
            </div>
          </div>
          <div v-else class="bg-white px-4 py-8 text-center">
            <p class="text-gray-500">No users found.</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Add User Modal -->
    <div v-if="showAddModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-lg w-full sm:w-3/4 md:w-1/2 lg:w-3/5 max-h-screen overflow-y-auto shadow-lg">
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
          <h2 class="text-xl font-bold">Add New User</h2>
          <button @click="showAddModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">
            &times;
          </button>
        </div>
        <div class="p-6">
          <UserForm 
            @submit="handleUserAdded" 
            @cancel="showAddModal = false" 
          />
        </div>
      </div>
    </div>


    <!-- Edit User Modal -->
    <div v-if="showEditModal && userToEdit" class="fixed inset-0 bg-/40  flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-lg w-full sm:w-3/4 md:w-1/2 lg:w-3/5 max-h-screen overflow-y-auto shadow-lg">
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
          <h2 class="text-xl font-bold">Edit User: {{ userToEdit.first_name }} {{ userToEdit.last_name }}</h2>
          <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">
            &times;
          </button>
        </div>
        <div class="p-6">
          <UserForm 
            :user="userToEdit" 
            @submit="handleUserUpdated" 
            @cancel="showEditModal = false" 
          />
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="userToDelete" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-lg max-w-md w-full p-6">
        <h2 class="text-xl font-bold text-red-600 mb-4">Confirm Deletion</h2>
        <p class="mb-6 text-gray-700">
          Are you sure you want to delete user 
          <strong>{{ userToDelete.first_name }} {{ userToDelete.last_name }}</strong>?
          This action cannot be undone.
        </p>
        <div class="flex justify-end space-x-3">
          <button
            @click="userToDelete = null"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50"
          >
            Cancel
          </button>
          <button
            @click="deleteUser"
            :disabled="deleting"
            class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 disabled:opacity-50"
          >
            {{ deleting ? 'Deleting...' : 'Delete User' }}
          </button>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, watch } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import UserForm from './Components/UserForm.vue';

const props = defineProps({
  users: Object,
  search: String,
});

const searchQuery = ref(props.search || '');
const showAddModal = ref(false);
const showEditModal = ref(false);
const userToEdit = ref(null);
const userToDelete = ref(null);
const deleting = ref(false);

// Navigation methods
const viewUser = (userId) => {
  window.location.href = `/admin/users/${userId}`;
};

const editUser = (user) => {
  userToEdit.value = user;
  showEditModal.value = true;
};

const confirmDelete = (user) => {
  userToDelete.value = user;
};

const deleteUser = async () => {
  if (!userToDelete.value) return;

  deleting.value = true;
  
  try {
    await router.delete(route('admin.users.destroy', userToDelete.value.id), {
      preserveState: false, // allow Inertia to follow redirect
      preserveScroll: true,
    });
    userToDelete.value = null;
  } catch (error) {
    console.error('Error deleting user:', error);
    alert('Error deleting user. Please try again.');
    deleting.value = false;
    userToDelete.value = null;
  }
};

const performSearch = () => {
  if (searchQuery.value) {
    router.get(route('admin.users.search'), { q: searchQuery.value }, {
      preserveState: true,
      replace: true,
    })
  } else {
    router.visit(route('admin.dashboard'))
  }
}

const handlePagination = (url) => {
  if (url) {
    window.location.href = url;
  }
};

const handleUserAdded = () => {
  showAddModal.value = false;
  router.reload();
};

const handleUserUpdated = () => {
  showEditModal.value = false;
  userToEdit.value = null;
  router.reload();
};

// Debounce search
let searchTimeout;
watch(searchQuery, (newValue) => {
  clearTimeout(searchTimeout);
  searchTimeout = setTimeout(performSearch, 300);
});
</script>
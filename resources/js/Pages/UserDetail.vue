<template>
  <AuthenticatedLayout>
    <div class="py-6">
      <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Flash Messages -->
        <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
          {{ $page.props.flash.success }}
        </div>
        <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 border border-red-400 text-red-700 rounded">
          {{ $page.props.flash.error }}
        </div>

        <div class="mb-6 flex items-center justify-between">
          <div>
            <button
              @click="goToDashboard"
              class="text-blue-600 hover:text-blue-800 flex items-center"
            >
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
              </svg>
              Back to Dashboard
            </button>
            <h1 class="text-3xl font-bold text-gray-900 mt-2">User Details</h1>
          </div>

          <!-- Action Buttons -->
          <div class="flex space-x-3">
            <button
              @click="showEditModal = true"
              class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500"
            >
              Edit
            </button>
            <button
              @click="confirmDelete"
              class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500"
            >
              Delete
            </button>
          </div>
        </div>

        <div class="bg-white rounded-lg shadow p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Personal Information -->
            <div>
              <h2 class="text-xl font-semibold mb-4">Personal Information</h2>
              <div class="space-y-3">
                <div>
                  <label class="block text-sm font-medium text-gray-600">First Name</label>
                  <p class="mt-1 text-lg">{{ user.first_name }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600">Last Name</label>
                  <p class="mt-1 text-lg">{{ user.last_name }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600">Email</label>
                  <p class="mt-1 text-lg">{{ user.email }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600">User ID</label>
                  <p class="mt-1 text-lg text-gray-500">#{{ user.id }}</p>
                </div>
              </div>
            </div>

            <!-- Address Information -->
            <div v-if="user.address">
              <h2 class="text-xl font-semibold mb-4">Address Information</h2>
              <div class="space-y-3">
                <div>
                  <label class="block text-sm font-medium text-gray-600">Street</label>
                  <p class="mt-1 text-lg">{{ user.address.street }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600">City</label>
                  <p class="mt-1 text-lg">{{ user.address.city }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600">Post Code</label>
                  <p class="mt-1 text-lg">{{ user.address.post_code }}</p>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-600">Country</label>
                  <p class="mt-1 text-lg">{{ user.address.country }}</p>
                </div>
              </div>
            </div>
            <div v-else>
              <h2 class="text-xl font-semibold mb-4">Address Information</h2>
              <div class="bg-yellow-50 p-4 rounded-lg">
                <p class="text-yellow-700">No address information available for this user.</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div v-if="showDeleteConfirm" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-lg max-w-md w-full p-6">
        <h2 class="text-xl font-bold text-red-600 mb-4">Confirm Deletion</h2>
        <p class="mb-6 text-gray-700">
          Are you sure you want to delete user 
          <strong>{{ user.first_name }} {{ user.last_name }}</strong>?
          This action cannot be undone.
        </p>
        <div class="flex justify-end space-x-3">
          <button
            @click="showDeleteConfirm = false"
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

    <!-- Edit User Modal -->
    <div v-if="showEditModal" class="fixed inset-0 bg-black/40 flex items-center justify-center p-4 z-50">
      <div class="bg-white rounded-lg w-full sm:w-3/4 md:w-1/2 max-h-[80vh] overflow-y-auto shadow-lg">
        <div class="flex justify-between items-center p-6 border-b border-gray-200">
          <h2 class="text-xl font-bold">Edit User</h2>
          <button @click="showEditModal = false" class="text-gray-400 hover:text-gray-600 text-2xl">&times;</button>
        </div>
        <div class="p-6">
          <UserForm
            :user="user"
            :loading="updating"
            @submit="handleUserUpdated"
            @cancel="showEditModal = false"
          />
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { ref, reactive, toRefs } from 'vue';
import { router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import UserForm from './Components/UserForm.vue';

// Props
const props = defineProps({
  user: Object,
});

// Local reactive copy of the user
const user = reactive({ ...props.user });

const showDeleteConfirm = ref(false);
const showEditModal = ref(false);
const deleting = ref(false);
const updating = ref(false);

const goToDashboard = () => {
  window.location.href = '/';
};

const confirmDelete = () => {
  showDeleteConfirm.value = true;
};

const deleteUser = async () => {
  deleting.value = true;
  try {
    await router.delete(route('admin.users.destroy', user.id));
    window.location.href = '/';
  } catch (error) {
    console.error('Error deleting user:', error);
    alert('Error deleting user. Please try again.');
    deleting.value = false;
    showDeleteConfirm.value = false;
  }
};

const handleUserUpdated = async (updatedUser) => {
  updating.value = true;
  try {
    // Send updated data to backend
    await router.put(route('admin.users.update', props.user.id), updatedUser);

    // Close modal
    showEditModal.value = false;

    // Refresh the page to show updated data
    window.location.reload();
  } catch (error) {
    console.error('Error updating user:', error);
    alert('Error updating user. Please try again.');
  } finally {
    updating.value = false;
  }
};

</script>

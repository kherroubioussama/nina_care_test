<template>
  <form @submit.prevent="submit" class="space-y-6">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">First Name *</label>
        <input
          v-model="form.first_name"
          type="text"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          :class="{ 'border-red-500': form.errors.first_name }"
        />
        <p v-if="form.errors.first_name" class="mt-1 text-sm text-red-600">{{ form.errors.first_name }}</p>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Last Name *</label>
        <input
          v-model="form.last_name"
          type="text"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          :class="{ 'border-red-500': form.errors.last_name }"
        />
        <p v-if="form.errors.last_name" class="mt-1 text-sm text-red-600">{{ form.errors.last_name }}</p>
      </div>
      
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
        <input
          v-model="form.email"
          type="email"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          :class="{ 'border-red-500': form.errors.email }"
        />
        <p v-if="form.errors.email" class="mt-1 text-sm text-red-600">{{ form.errors.email }}</p>
      </div>
      
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Street *</label>
        <input
          v-model="form.street"
          type="text"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          :class="{ 'border-red-500': form.errors.street }"
        />
        <p v-if="form.errors.street" class="mt-1 text-sm text-red-600">{{ form.errors.street }}</p>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">City *</label>
        <input
          v-model="form.city"
          type="text"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          :class="{ 'border-red-500': form.errors.city }"
        />
        <p v-if="form.errors.city" class="mt-1 text-sm text-red-600">{{ form.errors.city }}</p>
      </div>
      
      <div>
        <label class="block text-sm font-medium text-gray-700 mb-2">Post Code *</label>
        <input
          v-model="form.post_code"
          type="text"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          :class="{ 'border-red-500': form.errors.post_code }"
        />
        <p v-if="form.errors.post_code" class="mt-1 text-sm text-red-600">{{ form.errors.post_code }}</p>
      </div>
      
      <div class="md:col-span-2">
        <label class="block text-sm font-medium text-gray-700 mb-2">Country *</label>
        <input
          v-model="form.country"
          type="text"
          required
          class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
          :class="{ 'border-red-500': form.errors.country }"
        />
        <p v-if="form.errors.country" class="mt-1 text-sm text-red-600">{{ form.errors.country }}</p>
      </div>
    </div>

    <!-- General Form Errors -->
    <div v-if="Object.keys(form.errors).length > 0" class="bg-red-50 border border-red-200 rounded-md p-4">
      <p class="text-red-600 font-medium">Please fix the following errors:</p>
      <ul class="mt-2 list-disc list-inside text-red-600">
        <li v-for="(error, field) in form.errors" :key="field">
          {{ error }}
        </li>
      </ul>
    </div>
    
    <div class="flex justify-end space-x-3 pt-4 border-t border-gray-200">
      <button
        type="button"
        @click="$emit('cancel')"
        class="px-6 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500"
      >
        Cancel
      </button>
      <button
        type="submit"
        :disabled="form.processing"
        class="px-6 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 disabled:opacity-50"
      >
        {{ form.processing ? 'Saving...' : (user ? 'Update User' : 'Create User') }}
      </button>
    </div>
  </form>
</template>

<script setup>
import { useForm } from '@inertiajs/vue3';

const emit = defineEmits(['submit', 'cancel']);

const form = useForm({
  first_name: '',
  last_name: '',
  email: '',
  street: '',
  city: '',
  post_code: '',
  country: '',
});

const submit = () => {
  if (props.user) {
    // Edit mode - PUT request
    form.put(route('admin.users.update',props.user.id), {
      onSuccess: () => {
        emit('submit');
        form.reset();
      },
      onError: () => {
        // Errors are automatically handled by form.errors
      }
    });
  } else {
    // Create mode - POST request
    form.post(route('admin.users.store'), {
      onSuccess: () => {
        emit('submit');
        form.reset();
      },
      onError: () => {
        // Errors are automatically handled by form.errors
      }
    });
  }
};

const props = defineProps({
  user: Object,
});

// If editing, populate form with user data
if (props.user) {
  form.first_name = props.user.first_name;
  form.last_name = props.user.last_name;
  form.email = props.user.email;
  form.street = props.user.address?.street || '';
  form.city = props.user.address?.city || '';
  form.post_code = props.user.address?.post_code || '';
  form.country = props.user.address?.country || '';
}
</script>
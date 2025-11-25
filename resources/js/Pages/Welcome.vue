<template>
  <div class="min-h-screen bg-gray-50 flex flex-col justify-center py-12 sm:px-6 lg:px-8">
    <div class="sm:mx-auto sm:w-full sm:max-w-md">
      <div class="flex justify-center">
        <ApplicationLogo />
      </div>
      <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
        Nina.care
      </h2>
      <p class="mt-2 text-center text-sm text-gray-600">
        User Management System
      </p>
    </div>

    <div class="mt-8 sm:mx-auto sm:w-full sm:max-w-md">
      <div class="bg-white py-8 px-4 shadow sm:rounded-lg sm:px-10">
        <div class="text-center">
          <p class="text-sm text-gray-600 mb-4">
            Access the admin dashboard to manage users
          </p>
          <a
            :href="route('admin.login')"
            class="w-full flex justify-center py-2 px-4 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
          >
            Admin Login
          </a>
        </div>
      </div>
    </div>
  </div>
</template>

<script setup>
import ApplicationLogo from '@/Components/ApplicationLogo.vue'
</script>
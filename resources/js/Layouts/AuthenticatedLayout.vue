<template>
  <div class="min-h-screen bg-gray-100">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm border-b">
      <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
          <div class="flex shrink-0 items-center">
            <Link :href="route('admin.dashboard')">
                  <ApplicationLogo/>
            </Link>
          </div>
          <div class="flex items-center space-x-4">
            <span class="text-gray-700">{{ $page.props.auth.user.name }}</span>
            <form @submit.prevent="logout">
              <button
                type="submit"
                class="text-gray-700 hover:text-gray-900 text-sm font-medium"
              >
                Logout
              </button>
            </form>
          </div>
        </div>
      </div>
    </nav>

    <!-- Page Content -->
    <main>
      <slot />
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-gray-200 mt-8">
      <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
        <p class="text-center text-sm text-gray-500">
          &copy; {{ new Date().getFullYear() }} Nina.care. All rights reserved.
        </p>
      </div>
    </footer>
  </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { router } from '@inertiajs/vue3'
import ApplicationLogo from '@/Components/ApplicationLogo.vue'

const logout = () => {
  router.post(route('admin.logout'))
}
</script>
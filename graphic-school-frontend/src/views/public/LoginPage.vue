<template>
  <div class="min-h-[calc(100vh-200px)] flex items-center justify-center px-4 py-12">
    <div class="w-full max-w-md">
      <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-2xl border-2 border-slate-200 dark:border-slate-700 p-8 md:p-10">
        
        <!-- Header -->
        <div class="text-center mb-8">
          <div class="inline-flex items-center justify-center w-16 h-16 rounded-2xl bg-gradient-to-br from-primary to-primary/80 mb-4 shadow-lg">
            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
          </div>

          <h2 class="text-3xl font-black text-slate-900 dark:text-white mb-2">
            {{ $t('auth.login') }}
          </h2>
          <p class="text-slate-600 dark:text-slate-400">
            مرحباً بعودتك! سجّل دخولك للمتابعة
          </p>
        </div>

        <!-- Form -->
        <form class="space-y-6" @submit.prevent="handleSubmit">
          
          <!-- Email -->
          <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700 block">
              {{ $t('auth.email') }}
            </label>
            <input
              v-model="email"
              type="email"
              required
              autocomplete="email"
              class="input-enhanced w-full"
            />
          </div>

          <!-- Password -->
          <div class="space-y-2">
            <label class="text-sm font-semibold text-slate-700 block">
              {{ $t('auth.password') }}
            </label>
            <input
              v-model="password"
              type="password"
              required
              autocomplete="current-password"
              class="input-enhanced w-full"
            />
          </div>

          <!-- Submit -->
          <button
            type="submit"
            class="w-full btn-primary py-4 text-lg"
            :disabled="authStore.loading"
          >
            <span v-if="authStore.loading">
              {{ $t('common.loading') }}
            </span>
            <span v-else>
              {{ $t('auth.login') }}
            </span>
          </button>

          <!-- Error -->
          <div
            v-if="authStore.error"
            class="p-4 rounded-xl bg-red-50 border-2 border-red-200"
          >
            <p class="text-sm font-medium text-red-700 text-center">
              {{ authStore.error }}
            </p>
          </div>
        </form>

        <!-- Footer -->
        <div class="mt-8 pt-6 border-t border-slate-200 space-y-4">
          <p class="text-center text-sm text-slate-600">
            {{ $t('auth.noAccount') }}
            <RouterLink to="/register" class="font-semibold text-primary hover:underline">
              {{ $t('auth.register') }}
            </RouterLink>
          </p>

          <RouterLink
            to="/"
            class="flex items-center justify-center gap-2 text-sm text-slate-500 hover:text-primary"
          >
            {{ $t('nav.home') || 'العودة للرئيسية' }}
          </RouterLink>
        </div>

      </div>
    </div>
  </div>
</template>

<script setup>
import { ref, nextTick } from 'vue'
import { useRouter, RouterLink } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { useToast } from '../../composables/useToast'

const authStore = useAuthStore()
const router = useRouter()
const toast = useToast()

const email = ref('')
const password = ref('')

async function handleSubmit() {
  try {
    await authStore.login({
      email: email.value,
      password: password.value,
    })

    // wait for Pinia state update
    await nextTick()

    const role = authStore.roleName

    toast.success('Login successful')

    router.replace(role ? `/dashboard/${role}` : '/')
  } catch {
    // error handled in store
  }
}
</script>

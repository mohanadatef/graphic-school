<template>
  <div class="space-y-6">
    <div class="flex items-center justify-between">
      <div>
        <h2 class="text-2xl font-bold text-slate-900 dark:text-white">جميع المحاضرين</h2>
        <p class="text-sm text-slate-500 dark:text-slate-400">عرض جميع المحاضرين</p>
      </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-4">
      <div class="flex flex-wrap gap-3 items-center">
        <div class="relative flex-1 min-w-[200px]">
          <svg class="absolute right-3 top-1/2 transform -translate-y-1/2 w-4 h-4 text-slate-400 dark:text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
          </svg>
          <input
            v-model="filters.search"
            class="w-full pl-10 pr-4 py-2 text-sm border border-slate-300 dark:border-slate-600 rounded-lg bg-white dark:bg-slate-700 text-slate-900 dark:text-white focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all duration-200"
            placeholder="بحث بالاسم أو البريد..."
            @input="loadItemsDebounced"
          />
        </div>
      </div>
    </div>

    <div class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 overflow-hidden">
      <div class="overflow-x-auto">
        <table class="w-full text-sm">
          <thead class="bg-gradient-to-r from-slate-50 to-slate-100 dark:from-slate-800 dark:to-slate-900 text-slate-600 dark:text-slate-400 uppercase text-xs font-semibold">
            <tr>
              <th class="px-6 py-4 text-left">الاسم</th>
              <th class="px-6 py-4 text-left">الإيميل</th>
              <th class="px-6 py-4 text-left">الدور</th>
              <th class="px-6 py-4 text-left">الحالة</th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-slate-800 divide-y divide-slate-100 dark:divide-slate-700">
            <tr v-for="student in students" :key="student.id" class="hover:bg-slate-50 dark:hover:bg-slate-700 transition-colors duration-150">
              <td class="px-6 py-4 font-semibold text-slate-900 dark:text-white">{{ student.name }}</td>
              <td class="px-6 py-4 text-slate-600 dark:text-slate-400">{{ student.email }}</td>
              <td class="px-6 py-4">
                <span class="px-3 py-1 rounded-full text-xs font-medium bg-blue-100 dark:bg-blue-900/30 text-blue-700 dark:text-blue-400 uppercase">
                  {{ student.role?.name || 'طالب' }}
                </span>
              </td>
              <td class="px-6 py-4">
                <span
                  class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-medium"
                  :class="student.is_active ? 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400' : 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400'"
                >
                  <span class="w-1.5 h-1.5 rounded-full" :class="student.is_active ? 'bg-green-500' : 'bg-red-500'"></span>
                  {{ student.is_active ? 'مفعل' : 'موقوف' }}
                </span>
              </td>
            </tr>
          </tbody>
        </table>
      </div>

      <p v-if="loading" class="text-center py-6 text-sm text-slate-400">جاري التحميل...</p>
      <p v-else-if="!students.length" class="text-center py-6 text-sm text-slate-400">لا توجد بيانات.</p>
      <p v-if="error" class="text-center py-6 text-sm text-red-500">{{ error }}</p>
    </div>

    <PaginationControls
      v-if="pagination.total"
      :meta="pagination"
      @change-page="changePage"
      @change-per-page="changePerPage"
    />
  </div>
</template>

<script setup>
import { ref, reactive, onMounted } from 'vue';
import { useListPage } from '../../../composables/useListPage';
import PaginationControls from '../../../components/common/PaginationControls.vue';

const filters = reactive({ search: '' });

const {
  items: students,
  loading,
  error,
  pagination,
  loadItems,
  loadItemsDebounced,
  changePage,
  changePerPage
} = useListPage({
  endpoint: '/admin/dashboard/instructors',
  initialFilters: { search: '' },
  perPage: 10,
  debounceMs: 500,
});

onMounted(loadItems);
</script>

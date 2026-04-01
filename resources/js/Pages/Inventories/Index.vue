<template>
  <Head title="Inventory Management" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Inventory Management
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">
            <h1 class="text-2xl font-bold mb-4">Inventory Management</h1>

            <!-- Flash messages with optional chaining -->
            <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
              {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 text-red-700 rounded">
              {{ $page.props.flash.error }}
            </div>

            <div class="overflow-x-auto">
              <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                  <tr>
                    <th class="py-2 px-4 text-left">Product</th>
                    <th class="py-2 px-4 text-left">SKU</th>
                    <th class="py-2 px-4 text-left">Quantity</th>
                    <th class="py-2 px-4 text-left">Reorder Level</th>
                    <th class="py-2 px-4 text-left">Status</th>
                    <th class="py-2 px-4 text-left">Location</th>
                    <th class="py-2 px-4 text-left">Last Count Date</th>
                    <th class="py-2 px-4 text-left">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="inventory in inventories.data" :key="inventory.id" class="border-b">
                    <td class="py-2 px-4">{{ inventory.product?.name || '-' }}</td>
                    <td class="py-2 px-4">{{ inventory.product?.sku || '-' }}</td>
                    <td class="py-2 px-4">{{ inventory.quantity }}</td>
                    <td class="py-2 px-4">{{ inventory.reorder_level }}</td>
                    <td class="py-2 px-4">
                      <span :class="{
                        'text-green-600': inventory.stock_status === 'in_stock',
                        'text-yellow-600': inventory.stock_status === 'low_stock',
                        'text-red-600': inventory.stock_status === 'out_of_stock',
                      }">
                        {{ inventory.stock_status_label }}
                      </span>
                    </td>
                    <td class="py-2 px-4">{{ inventory.location || '-' }}</td>
                    <td class="py-2 px-4">{{ inventory.last_count_date || '-' }}</td>
                    <td class="py-2 px-4">
                      <Link :href="route('products.inventory.edit', inventory.product_id)" class="text-blue-600 hover:text-blue-900">
                        Update Stock
                      </Link>
                    </td>
                  </tr>
                  <tr v-if="inventories.data.length === 0">
                    <td colspan="8" class="py-2 px-4 text-center text-gray-500">No inventory records found.</td>
                  </tr>
                </tbody>
              </table>
            </div>

            <Pagination :links="inventories.links" class="mt-4" />
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import Pagination from '@/Components/Pagination.vue';

defineProps({
  inventories: Object,
});
</script>

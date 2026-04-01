<template>
  <Head title="Update Inventory" />

  <AuthenticatedLayout>
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Update Inventory
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">
            <h1 class="text-2xl font-bold mb-4">Update Inventory</h1>
            <h2 class="text-lg mb-4">Product: {{ product.name }} ({{ product.sku }})</h2>

            <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
              {{ $page.props.flash.success }}
            </div>
            <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 text-red-700 rounded">
              {{ $page.props.flash.error }}
            </div>

            <form @submit.prevent="submit">
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="quantity">
                  Quantity
                </label>
                <input
                  type="number"
                  id="quantity"
                  v-model="form.quantity"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                  :class="{ 'border-red-500': form.errors.quantity }"
                />
                <div v-if="form.errors.quantity" class="text-red-500 text-xs mt-1">{{ form.errors.quantity }}</div>
              </div>

              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="reorder_level">
                  Reorder Level
                </label>
                <input
                  type="number"
                  id="reorder_level"
                  v-model="form.reorder_level"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                  :class="{ 'border-red-500': form.errors.reorder_level }"
                />
                <div v-if="form.errors.reorder_level" class="text-red-500 text-xs mt-1">{{ form.errors.reorder_level }}</div>
              </div>

              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="location">
                  Location
                </label>
                <input
                  type="text"
                  id="location"
                  v-model="form.location"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>

              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2" for="last_count_date">
                  Last Count Date
                </label>
                <input
                  type="date"
                  id="last_count_date"
                  v-model="form.last_count_date"
                  class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"
                />
              </div>

              <div class="flex items-center justify-between">
                <button
                  type="submit"
                  class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline"
                  :disabled="form.processing"
                >
                  Update Inventory
                </button>
                <Link :href="route('inventories.index')" class="text-gray-600 hover:text-gray-900">Cancel</Link>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

<script setup>
import { Link, useForm, Head } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';

const props = defineProps({
  product: Object,
  inventory: Object,
});

const form = useForm({
  quantity: props.inventory?.quantity ?? 0,
  reorder_level: props.inventory?.reorder_level ?? 10,
  location: props.inventory?.location ?? null,
  last_count_date: props.inventory?.last_count_date ?? null,
});

const submit = () => {
  // Use the new product-specific update route
  form.put(route('products.inventory.update', props.product.id));
};
</script>

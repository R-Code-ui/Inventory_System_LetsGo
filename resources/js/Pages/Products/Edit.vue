<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm, Head } from '@inertiajs/vue3';

const props = defineProps({
  product: Object,
  suppliers: Array,
});

const form = useForm({
  supplier_id: props.product.supplier_id,
  name: props.product.name,
  sku: props.product.sku,
  description: props.product.description,
  price: props.product.price,
  cost: props.product.cost,
  status: props.product.status,
});

const submit = () => {
  form.put(route('products.update', props.product.id));
};
</script>

<template>
  <Head title="Edit Product" />

  <AuthenticatedLayout>
    <!-- HEADER -->
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Edit Product
      </h2>
    </template>

    <!-- CONTENT -->
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">

            <h1 class="text-2xl font-bold mb-4">Edit Product</h1>

            <!-- Flash -->
            <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
              {{ $page.props.flash.success }}
            </div>

            <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 text-red-700 rounded">
              {{ $page.props.flash.error }}
            </div>

            <form @submit.prevent="submit">
              <!-- Supplier -->
              <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Supplier</label>
                <select
                  v-model="form.supplier_id"
                  class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.supplier_id }"
                >
                  <option value="">Select a supplier</option>
                  <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
                    {{ supplier.name }}
                  </option>
                </select>
                <div v-if="form.errors.supplier_id" class="text-red-500 text-xs mt-1">
                  {{ form.errors.supplier_id }}
                </div>
              </div>

              <!-- Name -->
              <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Name</label>
                <input v-model="form.name" type="text" class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.name }" />
                <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">
                  {{ form.errors.name }}
                </div>
              </div>

              <!-- SKU -->
              <div class="mb-4">
                <label class="block text-sm font-bold mb-2">SKU</label>
                <input v-model="form.sku" type="text" class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.sku }" />
                <div v-if="form.errors.sku" class="text-red-500 text-xs mt-1">
                  {{ form.errors.sku }}
                </div>
              </div>

              <!-- Description -->
              <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Description</label>
                <textarea v-model="form.description" rows="3" class="shadow border rounded w-full py-2 px-3"></textarea>
              </div>

              <!-- Price -->
              <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Price</label>
                <input v-model="form.price" type="number" step="0.01"
                  class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.price }" />
                <div v-if="form.errors.price" class="text-red-500 text-xs mt-1">
                  {{ form.errors.price }}
                </div>
              </div>

              <!-- Cost -->
              <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Cost</label>
                <input v-model="form.cost" type="number" step="0.01"
                  class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.cost }" />
                <div v-if="form.errors.cost" class="text-red-500 text-xs mt-1">
                  {{ form.errors.cost }}
                </div>
              </div>

              <!-- Status -->
              <div class="mb-4">
                <label class="block text-sm font-bold mb-2">Status</label>
                <select v-model="form.status"
                  class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.status }">
                  <option value="active">Active</option>
                  <option value="inactive">Inactive</option>
                  <option value="discontinued">Discontinued</option>
                </select>
                <div v-if="form.errors.status" class="text-red-500 text-xs mt-1">
                  {{ form.errors.status }}
                </div>
              </div>

              <!-- Actions -->
              <div class="flex justify-between">
                <button type="submit"
                  class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                  :disabled="form.processing">
                  Update Product
                </button>

                <Link :href="route('products.index')" class="text-gray-600 hover:text-gray-900">
                  Cancel
                </Link>
              </div>
            </form>

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

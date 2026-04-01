<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm, Head } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue';

defineProps({
  products: Object,
  navigationLinks: Object,
});

const form = useForm({});

const destroy = (id) => {
  if (confirm('Are you sure you want to delete this product?')) {
    form.delete(route('products.destroy', id));
  }
};
</script>

<template>
  <Head title="Products" />

  <AuthenticatedLayout>
    <!-- HEADER -->
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Products
      </h2>
    </template>

    <!-- CONTENT -->
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">

            <div class="flex justify-between items-center mb-4">
              <h1 class="text-2xl font-bold">Products</h1>

              <Link
                :href="navigationLinks.products?.create"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
              >
                Add Product
              </Link>
            </div>

            <!-- Flash -->
            <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
              {{ $page.props.flash.success }}
            </div>

            <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 text-red-700 rounded">
              {{ $page.props.flash.error }}
            </div>

            <!-- TABLE -->
            <div class="overflow-x-auto">
              <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                  <tr>
                    <th class="py-2 px-4 text-left">Name</th>
                    <th class="py-2 px-4 text-left">SKU</th>
                    <th class="py-2 px-4 text-left">Price</th>
                    <th class="py-2 px-4 text-left">Status</th>
                    <th class="py-2 px-4 text-left">Supplier</th>
                    <th class="py-2 px-4 text-left">Stock</th>
                    <th class="py-2 px-4 text-left">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="product in products.data" :key="product.id" class="border-b">
                    <td class="py-2 px-4">{{ product.name }}</td>
                    <td class="py-2 px-4">{{ product.sku }}</td>
                    <td class="py-2 px-4">{{ product.formatted_price }}</td>

                    <td class="py-2 px-4">
                      <span :class="{
                        'text-green-600': product.status === 'active',
                        'text-yellow-600': product.status === 'inactive',
                        'text-red-600': product.status === 'discontinued',
                      }">
                        {{ product.status }}
                      </span>
                    </td>

                    <td class="py-2 px-4">{{ product.supplier?.name }}</td>

                    <td class="py-2 px-4">
                      <span v-if="product.inventory" :class="{
                        'text-green-600': product.inventory.stock_status === 'in_stock',
                        'text-yellow-600': product.inventory.stock_status === 'low_stock',
                        'text-red-600': product.inventory.stock_status === 'out_of_stock',
                      }">
                        {{ product.inventory.quantity }} ({{ product.inventory.stock_status_label }})
                      </span>
                      <span v-else class="text-gray-500">No inventory</span>
                    </td>

                    <td class="py-2 px-4">
                      <Link :href="route('products.edit', product.id)" class="text-blue-600 hover:text-blue-900 mr-2">
                        Edit
                      </Link>

                      <button @click="destroy(product.id)" class="text-red-600 hover:text-red-900">
                        Delete
                      </button>
                    </td>
                  </tr>

                  <tr v-if="products.data.length === 0">
                    <td colspan="7" class="py-2 px-4 text-center text-gray-500">
                      No products found.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <Pagination :links="products.links" class="mt-4" />

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

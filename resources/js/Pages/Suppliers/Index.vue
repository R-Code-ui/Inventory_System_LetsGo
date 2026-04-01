<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm, Head } from '@inertiajs/vue3';
import Pagination from '@/Components/Pagination.vue';

defineProps({
  suppliers: Object,
  navigationLinks: Object,
});

const form = useForm({});

const destroy = (id) => {
  if (confirm('Are you sure you want to delete this supplier?')) {
    form.delete(route('suppliers.destroy', id));
  }
};
</script>

<template>
  <Head title="Suppliers" />

  <AuthenticatedLayout>
    <!-- HEADER SLOT -->
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Suppliers
      </h2>
    </template>

    <!-- PAGE CONTENT -->
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">

            <div class="flex justify-between items-center mb-4">
              <h1 class="text-2xl font-bold">Suppliers</h1>

              <Link
                :href="navigationLinks.suppliers?.create"
                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
              >
                Add Supplier
              </Link>
            </div>

            <!-- Flash Messages -->
            <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
              {{ $page.props.flash.success }}
            </div>

            <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 text-red-700 rounded">
              {{ $page.props.flash.error }}
            </div>

            <!-- Table -->
            <div class="overflow-x-auto">
              <table class="min-w-full bg-white">
                <thead class="bg-gray-100">
                  <tr>
                    <th class="py-2 px-4 text-left">Name</th>
                    <th class="py-2 px-4 text-left">Contact Person</th>
                    <th class="py-2 px-4 text-left">Email</th>
                    <th class="py-2 px-4 text-left">Phone</th>
                    <th class="py-2 px-4 text-left">Actions</th>
                  </tr>
                </thead>
                <tbody>
                  <tr v-for="supplier in suppliers.data" :key="supplier.id" class="border-b">
                    <td class="py-2 px-4">{{ supplier.name }}</td>
                    <td class="py-2 px-4">{{ supplier.contact_person }}</td>
                    <td class="py-2 px-4">{{ supplier.email }}</td>
                    <td class="py-2 px-4">{{ supplier.phone }}</td>
                    <td class="py-2 px-4">
                      <Link :href="route('suppliers.edit', supplier.id)" class="text-blue-600 hover:text-blue-900 mr-2">
                        Edit
                      </Link>
                      <button @click="destroy(supplier.id)" class="text-red-600 hover:text-red-900">
                        Delete
                      </button>
                    </td>
                  </tr>

                  <tr v-if="suppliers.data.length === 0">
                    <td colspan="5" class="py-2 px-4 text-center text-gray-500">
                      No suppliers found.
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>

            <Pagination :links="suppliers.links" class="mt-4" />

          </div>
        </div>
      </div>
    </div>
  </AuthenticatedLayout>
</template>

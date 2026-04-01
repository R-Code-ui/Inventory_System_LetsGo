<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Link, useForm, Head } from '@inertiajs/vue3';

const props = defineProps({
  supplier: Object,
});

const form = useForm({
  name: props.supplier.name,
  contact_person: props.supplier.contact_person,
  email: props.supplier.email,
  phone: props.supplier.phone,
  address: props.supplier.address,
});

const submit = () => {
  form.put(route('suppliers.update', props.supplier.id));
};
</script>

<template>
  <Head title="Edit Supplier" />

  <AuthenticatedLayout>
    <!-- HEADER -->
    <template #header>
      <h2 class="text-xl font-semibold leading-tight text-gray-800">
        Edit Supplier
      </h2>
    </template>

    <!-- CONTENT -->
    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6 bg-white border-b border-gray-200">

            <h1 class="text-2xl font-bold mb-4">Edit Supplier</h1>

            <!-- Flash Messages -->
            <div v-if="$page.props.flash?.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
              {{ $page.props.flash.success }}
            </div>

            <div v-if="$page.props.flash?.error" class="mb-4 p-4 bg-red-100 text-red-700 rounded">
              {{ $page.props.flash.error }}
            </div>

            <form @submit.prevent="submit">
              <!-- Name -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input
                  v-model="form.name"
                  type="text"
                  class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.name }"
                />
                <div v-if="form.errors.name" class="text-red-500 text-xs mt-1">
                  {{ form.errors.name }}
                </div>
              </div>

              <!-- Contact Person -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Contact Person</label>
                <input v-model="form.contact_person" type="text" class="shadow border rounded w-full py-2 px-3" />
              </div>

              <!-- Email -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Email</label>
                <input
                  v-model="form.email"
                  type="email"
                  class="shadow border rounded w-full py-2 px-3"
                  :class="{ 'border-red-500': form.errors.email }"
                />
                <div v-if="form.errors.email" class="text-red-500 text-xs mt-1">
                  {{ form.errors.email }}
                </div>
              </div>

              <!-- Phone -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Phone</label>
                <input v-model="form.phone" type="text" class="shadow border rounded w-full py-2 px-3" />
              </div>

              <!-- Address -->
              <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Address</label>
                <textarea v-model="form.address" rows="3" class="shadow border rounded w-full py-2 px-3"></textarea>
              </div>

              <!-- Actions -->
              <div class="flex justify-between">
                <button
                  type="submit"
                  class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded"
                  :disabled="form.processing"
                >
                  Update Supplier
                </button>

                <Link :href="route('suppliers.index')" class="text-gray-600 hover:text-gray-900">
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

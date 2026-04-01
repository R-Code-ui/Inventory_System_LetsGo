<template>
    <div v-if="links.length > 3" class="flex flex-wrap items-center justify-between gap-2">
        <div class="flex-1 text-sm text-gray-600">
            Showing {{ from }} to {{ to }} of {{ total }} results
        </div>
        <div class="flex gap-1">
            <template v-for="(link, index) in links" :key="index">
                <Link
                    v-if="link.url"
                    :href="link.url"
                    class="rounded-md border px-3 py-2 text-sm transition-colors"
                    :class="{
                        'border-blue-500 bg-blue-500 text-white': link.active,
                        'border-gray-300 bg-white text-gray-700 hover:bg-gray-50': !link.active,
                    }"
                    v-html="link.label"
                />
                <span
                    v-else
                    class="rounded-md border border-gray-300 bg-gray-100 px-3 py-2 text-sm text-gray-400"
                    v-html="link.label"
                />
            </template>
        </div>
    </div>
</template>

<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';

const props = defineProps({
    links: {
        type: Array,
        required: true,
    },
    from: {
        type: Number,
        default: 0,
    },
    to: {
        type: Number,
        default: 0,
    },
    total: {
        type: Number,
        default: 0,
    },
});
</script>

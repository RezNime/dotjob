<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    href: { type: String, required: true },
    active: { type: Boolean },
    isTransparent: { type: Boolean, default: false },
});

const classes = computed(() => {
    const base = 'inline-flex items-center px-1 pt-1 border-b-2 text-sm font-semibold leading-5 focus:outline-none transition duration-150 ease-in-out';

    if (props.active) {
        return props.isTransparent
            ? `${base} border-white text-white`
            : `${base} border-indigo-500 text-gray-900`;
    }

    return props.isTransparent
        ? `${base} border-transparent text-white opacity-75 hover:opacity-100`
        : `${base} border-transparent text-gray-500 hover:text-gray-700`;
});
</script>
<template>
    <Link :href="href" :class="classes">
        <slot />
    </Link>
</template>
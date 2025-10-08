<script setup>
import { computed, ref, watch } from 'vue';
import { usePage, router } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    companies: Object,
    filters: Object,
});

const page = usePage();
const layout = computed(() => {
    return page.props.auth.user ? AuthenticatedLayout : GuestLayout;
});

// State untuk form filter
const search = ref(props.filters.search);
const location = ref(props.filters.location);

// Fungsi untuk melakukan filter otomatis saat pengguna berhenti mengetik
watch([search, location], () => {
    router.get(route('companies.index'), { 
        search: search.value, 
        location: location.value 
    }, {
        preserveState: true,
        replace: true,
    });
});

</script>

<template>
    <Head title="Jelajahi Perusahaan" />

    <component :is="layout">
        <header class="bg-white shadow-sm">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Jelajahi Perusahaan
                </h2>
            </div>
        </header>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                
                <div class="bg-white rounded-lg shadow p-6 mb-6">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <input 
                            v-model="search"
                            type="text" 
                            placeholder="Cari nama perusahaan..."
                            class="w-full border-gray-300 rounded-md shadow-sm"
                        />
                        <input 
                            v-model="location"
                            type="text" 
                            placeholder="Filter berdasarkan lokasi..."
                            class="w-full border-gray-300 rounded-md shadow-sm"
                        />
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <div v-for="company in companies.data" :key="company.id" class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-xl transition-all flex flex-col">
                        <div class="h-24 bg-gray-200 rounded-t-lg"></div>
                        
                        <div class="p-6 flex-grow flex flex-col">
                            <div class="-mt-12 mx-auto h-16 w-16 bg-white border-4 border-white rounded-full flex items-center justify-center text-xs text-gray-400">
                                Logo
                            </div>
                            
                            <h3 class="font-bold text-lg text-gray-900 text-center mt-4">{{ company.name }}</h3>
                            <p class="text-sm text-gray-500 text-center">{{ company.location }}</p>
                            
                            <p class="mt-4 text-sm text-gray-600 text-center flex-grow">
                                {{ company.description ? company.description.substring(0, 80) + '...' : 'Tidak ada deskripsi.' }}
                            </p>
                            
                            <div class="mt-6 text-center">
                                <span class="inline-block bg-blue-100 text-blue-800 text-sm font-semibold px-4 py-1 rounded-full">
                                    {{ company.jobs_count }} Lowongan Aktif
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div v-if="companies.links.length > 3" class="mt-8 flex justify-center">
                     <div class="flex flex-wrap -mb-1">
                        <template v-for="(link, key) in companies.links" :key="key">
                            <div v-if="link.url === null" class="mr-1 mb-1 px-4 py-3 text-sm text-gray-400 border rounded" v-html="link.label" />
                            <Link v-else class="mr-1 mb-1 px-4 py-3 text-sm border rounded hover:bg-indigo-100" :class="{ 'bg-blue-500 text-white': link.active }" :href="link.url" v-html="link.label" />
                        </template>
                    </div>
                </div>

            </div>
        </div>
    </component>
</template>
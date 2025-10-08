<script setup>
import { computed, ref, watch } from 'vue';
import { usePage, router, Head, Link } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import throttle from 'lodash/throttle';

const props = defineProps({
    jobs: Object,
    filters: Object,
});

const page = usePage();
const layout = computed(() => page.props.auth.user ? AuthenticatedLayout : GuestLayout);

const jobTypes = ['Full-time', 'Part-time', 'Contract', 'Internship'];
const search = ref(props.filters.search);
const location = ref(props.filters.location);
const selectedTypes = ref(props.filters.type ? [props.filters.type] : []);

// Fungsi untuk melakukan filter otomatis
watch([search, location, selectedTypes], throttle(() => {
    router.get(route('jobs.index'), {
        search: search.value,
        location: location.value,
        type: selectedTypes.value.join(','), // Kirim sebagai string
    }, {
        preserveState: true,
        replace: true,
    });
}, 300));

</script>

<template>
    <Head title="Cari Lowongan" />

    <component :is="layout">
        <div class="bg-white">
            <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    <input v-model="search" type="text" placeholder="Jabatan, kata kunci, atau perusahaan" class="w-full border-gray-300 rounded-md shadow-sm" />
                    <input v-model="location" type="text" placeholder="Lokasi" class="w-full border-gray-300 rounded-md shadow-sm" />
                </div>
            </div>
        </div>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
                    
                    <aside class="lg:col-span-1">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="font-bold text-lg text-gray-900 border-b pb-3">Tipe Pekerjaan</h3>
                            <div class="mt-4 space-y-2">
                                <div v-for="jobType in jobTypes" :key="jobType" class="flex items-center">
                                    <input type="checkbox" :id="jobType" :value="jobType" v-model="selectedTypes" class="rounded border-gray-300 text-blue-600 shadow-sm focus:ring-blue-500" />
                                    <label :for="jobType" class="ml-2 text-sm text-gray-600">{{ jobType }}</label>
                                </div>
                            </div>
                        </div>
                    </aside>

                    <main class="lg:col-span-3">
                        <div class="space-y-4">
                            <Link v-for="job in jobs.data" :key="job.id" :href="route('jobs.show', job.id)" class="block bg-white border border-gray-200 rounded-lg p-6 hover:border-blue-500 hover:shadow-lg transition-all">
                                <div class="flex items-start gap-4">
                                    <div class="w-12 h-12 bg-gray-200 rounded-md flex items-center justify-center text-xs text-gray-400 shrink-0">
                                        Logo
                                    </div>
                                    <div class="flex-grow">
                                        <div class="flex justify-between items-center">
                                            <h3 class="font-bold text-lg text-gray-900">{{ job.title }}</h3>
                                            <span class="px-3 py-1 text-xs font-semibold rounded-full bg-blue-100 text-blue-800">{{ job.type }}</span>
                                        </div>
                                        <p class="text-md text-gray-600">{{ job.company.name }}</p>
                                        <p class="text-sm text-gray-500 mt-2">{{ job.location }}</p>
                                        <p class="text-sm text-gray-500 mt-2">{{ job.salary ? 'Rp ' + job.salary.toLocaleString('id-ID') : '' }}</p>
                                    </div>
                                </div>
                            </Link>
                        </div>
                        <div v-if="jobs.data.length === 0" class="bg-white rounded-lg shadow p-6 text-center text-gray-500">
                            Tidak ada lowongan yang cocok dengan kriteria Anda.
                        </div>
                        
                        <div v-if="jobs.links.length > 3" class="mt-8 flex justify-center">
                            </div>
                    </main>
                </div>
            </div>
        </div>
    </component>
</template>
<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const props = defineProps({
    job: Object,
    hasApplied: Boolean,
});

const page = usePage();
// Logika "pintar" untuk memilih layout
const layout = computed(() => {
    return page.props.auth.user ? AuthenticatedLayout : GuestLayout;
});
</script>

<template>
    <Head :title="job.title" />

    <component :is="layout">
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 md:p-8 border-b border-gray-200 bg-gray-50">
    <div class="flex items-start space-x-5">
        <div class="flex-shrink-0">
            <img v-if="job.company.logo" :src="`/storage/${job.company.logo}`" :alt="job.company.name + ' logo'" class="h-20 w-20 object-contain rounded-lg border p-1 bg-white">
            <div v-else class="h-20 w-20 bg-gray-200 rounded-lg flex items-center justify-center text-gray-400">
                Logo
            </div>
        </div>

        <div>
            <h1 class="text-3xl font-bold text-gray-900">{{ job.title }}</h1>
            <p class="mt-1 text-lg font-semibold text-blue-600">{{ job.company.name }}</p>
            <p class="text-md text-gray-600">{{ job.location }}</p>
        </div>
    </div>
</div>

                    <div class="p-6 md:p-8 grid grid-cols-1 md:grid-cols-3 gap-8">
                        
                        <div class="md:col-span-2">
                            <h3 class="text-xl font-semibold text-gray-800 mb-4">Deskripsi Pekerjaan</h3>
                            <div class="prose max-w-none text-gray-700" v-html="job.description.replace(/\n/g, '<br>')"></div>
                        </div>

                        <div class="md:col-span-1 space-y-6">
                            <div>
                                <div v-if="$page.props.auth.user">
                                    <button v-if="hasApplied" disabled class="w-full text-center bg-gray-400 text-white font-bold py-3 px-8 rounded-lg text-lg cursor-not-allowed">
                                        Anda Sudah Melamar
                                    </button>
                                    <Link v-else :href="route('jobs.apply', job.id)" method="post" as="button" class="w-full text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-8 rounded-lg text-lg">
                                        Lamar Sekarang
                                    </Link>
                                </div>
                                <Link v-else :href="route('login')" class="w-full text-center inline-block bg-gray-300 text-gray-700 font-bold py-3 px-8 rounded-lg text-lg">
                                    Login untuk Melamar
                                </Link>
                            </div>

                             <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                                <h4 class="font-bold text-lg text-gray-900 mb-4">Ringkasan</h4>
                                <div class="space-y-3">
                                    <div>
                                        <h5 class="text-sm font-semibold text-gray-600">Gaji</h5>
                                        <p class="text-gray-800">{{ job.salary ? 'Rp ' + job.salary.toLocaleString('id-ID') : 'Tidak ditampilkan' }}</p>
                                    </div>
                                    <div>
                                        <h5 class="text-sm font-semibold text-gray-600">Tipe Pekerjaan</h5>
                                        <p class="text-gray-800">{{ job.type }}</p>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="bg-gray-50 rounded-lg p-6 border border-gray-200">
                                <h4 class="font-bold text-lg text-gray-900 mb-4">Tentang Perusahaan</h4>
                                <div class="space-y-3">
                                    <h5 class="font-semibold text-blue-600">{{ job.company.name }}</h5>
                                    <p class="text-sm text-gray-600">
                                        {{ job.company.description || 'Tidak ada deskripsi perusahaan.' }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </component>
</template>

<style>
/* Menambahkan gaya dasar untuk deskripsi pekerjaan */
.prose ul {
    list-style-type: disc;
    margin-left: 1.5rem;
}
.prose ol {
    list-style-type: decimal;
    margin-left: 1.5rem;
}
</style>
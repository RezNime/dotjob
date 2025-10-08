<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, usePage, router } from '@inertiajs/vue3';

// Mengambil props yang dikirim dari DashboardController
const { company, jobs } = usePage().props;

// Fungsi untuk menerima lamaran (Anda bisa kembangkan lebih lanjut)
const acceptApplicant = (jobId, userId) => {
    if (confirm('Apakah Anda yakin ingin menerima pelamar ini?')) {
        // Menggunakan 'router' yang sudah di-import dari @inertiajs/vue3
        router.post(route('company.application.accept', { jobId, userId }));
    }
};
</script>

<template>
    <Head title="Company Dashboard" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Dasbor Perusahaan</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

                <div v-if="$page.props.flash && $page.props.flash.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg shadow-sm">
    {{ $page.props.flash.success }}
</div>

                <div class="bg-white p-6 shadow-sm sm:rounded-lg mb-6 flex justify-between items-center">
    <div class="flex items-center space-x-4">
        <img v-if="company.logo" :src="`/storage/${company.logo}`" alt="Company Logo" class="h-16 w-16 object-cover rounded-full border">
        <div v-else class="h-16 w-16 rounded-full bg-gray-200 flex items-center justify-center text-gray-400">
            Logo
        </div>

        <div>
            <h3 class="text-2xl font-bold text-gray-900">{{ company.name }}</h3>
            <p class="text-gray-600 mt-1">{{ company.location }}</p>
        </div>
    </div>

                    <div class="flex space-x-2">
                        <Link :href="route('company.profile.edit')" class="inline-flex items-center px-4 py-2 bg-gray-200 border border-transparent rounded-md font-semibold text-xs text-gray-800 uppercase tracking-widest hover:bg-gray-300">
                            Edit Profil
                        </Link>
                        <Link :href="route('jobs.create')" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-500">
                            Posting Lowongan Baru
                        </Link>
                    </div>
                </div>

                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <h3 class="text-xl font-bold mb-4">Daftar Lowongan & Pelamar</h3>

                        <div class="space-y-6">
                            <div v-if="jobs.length > 0">
                                <div v-for="job in jobs" :key="job.id" class="border border-gray-200 rounded-lg p-4">
                                    <h4 class="text-lg font-semibold">{{ job.title }}</h4>
                                    <p class="text-sm text-gray-500 mb-3">{{ job.location }} | Tipe: {{ job.type }}</p>

                                    <div v-if="job.applicants.length > 0">
                                        <h5 class="font-bold mt-4 mb-2 text-sm text-gray-700">Pelamar</h5>
                                        <table class="min-w-full divide-y divide-gray-200">
                                            <thead class="bg-gray-50">
                                                <tr>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                                                    <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                                                </tr>
                                            </thead>
                                            <tbody class="bg-white divide-y divide-gray-200">
                                            <tr v-for="applicant in job.applicants" :key="applicant.id">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ applicant.name }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ applicant.email }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                                    <button v-if="applicant.pivot.status === 'pending'" @click="acceptApplicant(job.id, applicant.id)" class="text-indigo-600 hover:text-indigo-900">
                                                        Terima
                                                    </button>
                                                    <span v-else class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 capitalize">
                                                        {{ applicant.pivot.status }}
                                                    </span>
                                                </td>
                                            </tr>
                                        </tbody>
                                        </table>
                                    </div>
                                    <div v-else>
                                        <p class="text-sm text-gray-500 mt-2 italic">Belum ada pelamar untuk lowongan ini.</p>
                                    </div>
                                </div>
                            </div>
                            <div v-else>
                                <p class="text-gray-500">Anda belum memposting lowongan pekerjaan.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
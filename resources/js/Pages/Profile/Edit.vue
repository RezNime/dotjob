<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import DeleteUserForm from './Partials/DeleteUserForm.vue';
import UpdatePasswordForm from './Partials/UpdatePasswordForm.vue';
import UpdateProfileDetailsForm from './Partials/UpdateProfileDetailsForm.vue';
import { Head, Link } from '@inertiajs/vue3';

defineProps({
    mustVerifyEmail: Boolean,
    status: String,
    profile: Object,
    recentJobs: Array,
});
</script>

<template>
    <Head title="Profil Saya" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Profil Saya</h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                    <div class="md:col-span-2 space-y-6">
                        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                            <UpdateProfileDetailsForm :profile="profile" class="max-w-xl" />
                        </div>

                        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                            <UpdatePasswordForm class="max-w-xl" />
                        </div>

                        <div class="p-4 sm:p-8 bg-white shadow sm:rounded-lg">
                            <DeleteUserForm class="max-w-xl" />
                        </div>
                    </div>

                    <div class="md:col-span-1 space-y-6">
                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="font-bold text-lg text-gray-900 mb-4">Aktivitas Anda</h3>
                            <div class="space-y-4">
                                <div class="flex items-center"><div class="bg-gradient-to-tr from-yellow-400 to-amber-500 p-3 rounded-full"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg></div><div class="ml-4"><p class="text-sm font-medium text-gray-500">Profil Dilihat</p><p class="text-xl font-bold text-gray-900">56</p></div></div>
                                <div class="flex items-center"><div class="bg-gradient-to-tr from-blue-500 to-indigo-600 p-3 rounded-full"><svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div><div class="ml-4"><p class="text-sm font-medium text-gray-500">Lamaran Terkirim</p><p class="text-xl font-bold text-gray-900">12</p></div></div>
                            </div>
                        </div>

                        <div class="bg-white p-6 rounded-lg shadow">
                            <h3 class="font-bold text-lg text-gray-900">Rekomendasi Lowongan</h3>
                            <div class="mt-4 space-y-5">
                                <div v-for="job in recentJobs" :key="job.id" class="border-b border-gray-200 pb-3 last:border-b-0">
                                    <p class="font-semibold text-blue-600 hover:underline cursor-pointer">{{ job.title }}</p>
                                    <p class="text-sm text-gray-500">{{ job.company.name }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
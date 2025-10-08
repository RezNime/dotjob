<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { format, parseISO } from 'date-fns';
import { id } from 'date-fns/locale';

const props = defineProps({
    appliedJobs: Object,
});
</script>

<template>
    <Head title="Lamaran Kerja Saya" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Lamaran Kerja Saya
            </h2>
        </template>

        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-if="appliedJobs.data.length > 0" class="space-y-4">
                            <div v-for="job in appliedJobs.data" :key="job.id" class="p-6 border border-gray-200 rounded-lg flex justify-between items-center">
                                <div>
                                    <Link :href="route('jobs.show', job.id)" class="font-bold text-lg text-blue-600 hover:underline">
                                        {{ job.title }}
                                    </Link>
                                    <p class="text-md text-gray-600">{{ job.company.name }}</p>
                                    
                                    <p v-if="job.pivot && job.pivot.created_at" class="text-sm text-gray-500 mt-1">
                                        Dilamar pada: {{ format(parseISO(job.pivot.created_at), 'd MMMM yyyy', { locale: id }) }}
                                    </p>

                                </div>
                                <div>
                                    <span class="px-3 py-1 text-xs font-semibold rounded-full bg-gray-200 text-gray-800">
                                        Status: Tinjauan
                                    </span>
                                </div>
                            </div>
                        </div>
                        <div v-else class="text-center text-gray-500 py-8">
                            Anda belum melamar pekerjaan apa pun.
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
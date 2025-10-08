<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

// Inisialisasi form untuk data lowongan baru
const form = useForm({
    title: '',
    location: '',
    salary: '',
    type: 'Full-time', // Nilai default
    description: '',
});

// Fungsi untuk mengirim data ke backend
const submit = () => {
    form.post(route('jobs.store'));
};
</script>

<template>
    <Head title="Posting Lowongan Baru" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Posting Lowongan Pekerjaan Baru</h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <form @submit.prevent="submit">
                            <div>
                                <InputLabel for="title" value="Judul Pekerjaan" />
                                <TextInput id="title" type="text" class="mt-1 block w-full" v-model="form.title" required autofocus />
                                <InputError class="mt-2" :message="form.errors.title" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="location" value="Lokasi" />
                                <TextInput id="location" type="text" class="mt-1 block w-full" v-model="form.location" required />
                                <InputError class="mt-2" :message="form.errors.location" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="type" value="Tipe Pekerjaan" />
                                <select id="type" v-model="form.type" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                                    <option>Full-time</option>
                                    <option>Part-time</option>
                                    <option>Contract</option>
                                    <option>Internship</option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.type" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="salary" value="Gaji (Opsional)" />
                                <TextInput id="salary" type="number" class="mt-1 block w-full" v-model="form.salary" placeholder="Contoh: 5000000" />
                                <InputError class="mt-2" :message="form.errors.salary" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="description" value="Deskripsi Pekerjaan" />
                                <textarea id="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" v-model="form.description" rows="6" required></textarea>
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <div class="flex items-center justify-end mt-6">
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Posting Lowongan
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
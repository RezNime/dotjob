<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

// Menginisialisasi form helper dari Inertia
// Ini akan menangani data, error, dan status loading
const form = useForm({
    name: '',
    location: '',
    website: '',
    description: '',
    logo: null, // Properti untuk menampung file logo
});

// Fungsi yang akan dijalankan saat form di-submit
const submit = () => {
    // 'post' akan mengirim data ke rute 'company.store'
    form.post(route('company.store'), {
        onFinish: () => form.reset('logo'), // Reset input file setelah selesai
    });
};
</script>

<template>
    <Head title="Create Company Profile" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Buat Profil Perusahaan Anda</h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <p class="mb-6 text-gray-600">
                            Lengkapi profil perusahaan Anda untuk mulai memposting lowongan pekerjaan dan menarik talenta terbaik.
                        </p>

                        <form @submit.prevent="submit">
                            <div>
                                <InputLabel for="name" value="Nama Perusahaan" />
                                <TextInput id="name" type="text" class="mt-1 block w-full" v-model="form.name" required autofocus />
                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="location" value="Lokasi" />
                                <TextInput id="location" type="text" class="mt-1 block w-full" v-model="form.location" required />
                                <InputError class="mt-2" :message="form.errors.location" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="website" value="Website (Opsional)" />
                                <TextInput id="website" type="url" class="mt-1 block w-full" v-model="form.website" placeholder="https://contoh.com" />
                                <InputError class="mt-2" :message="form.errors.website" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="description" value="Deskripsi (Opsional)" />
                                <textarea id="description" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm" v-model="form.description" rows="4"></textarea>
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="logo" value="Logo Perusahaan (Opsional)" />
                                <input id="logo" type="file" @input="form.logo = $event.target.files[0]" class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100" />
                                <progress v-if="form.progress" :value="form.progress.percentage" max="100" class="w-full mt-2">
                                  {{ form.progress.percentage }}%
                                </progress>
                                <InputError class="mt-2" :message="form.errors.logo" />
                            </div>

                            <div class="flex items-center justify-end mt-6">
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Simpan Profil
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
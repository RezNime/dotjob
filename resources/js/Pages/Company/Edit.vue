<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, useForm } from '@inertiajs/vue3';

// Menerima prop 'company' dari controller
const props = defineProps({
    company: Object,
});

// Menginisialisasi form dengan data yang sudah ada dari prop
const form = useForm({
    _method: 'POST', // Inertia akan mensimulasikan method PUT/PATCH
    name: props.company.name,
    location: props.company.location,
    website: props.company.website,
    description: props.company.description,
    logo: null, // Input file selalu null di awal
});

// Fungsi yang akan dijalankan saat form di-submit
const submit = () => {
    // Kirim data ke rute 'company.profile.update'
    // Inertia secara otomatis akan menangani file upload dengan method POST
    form.post(route('company.profile.update'), {
        forceFormData: true,
    });
};
</script>

<template>
    <Head title="Edit Company Profile" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Profil Perusahaan</h2>
        </template>

        <div class="py-12">
            <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6 text-gray-900">
                        <div v-if="$page.props.flash && $page.props.flash.success" class="mb-4 p-4 bg-green-100 text-green-700 rounded">
                            {{ $page.props.flash.success }}
                        </div>

                        <form @submit.prevent="submit">
                            <div v-if="company.logo" class="mb-4">
                                <InputLabel value="Logo Saat Ini" />
                                <img :src="`/storage/${company.logo}`" alt="Company Logo" class="mt-2 h-24 w-24 object-cover rounded-full border">
                            </div>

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
                                <InputLabel for="website" value="Website" />
                                <TextInput id="website" type="url" class="mt-1 block w-full" v-model="form.website" />
                                <InputError class="mt-2" :message="form.errors.website" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="description" value="Deskripsi" />
                                <textarea id="description" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm" v-model="form.description" rows="4"></textarea>
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <div class="mt-4">
                                <InputLabel for="logo" value="Unggah Logo Baru (Opsional)" />
                                <input id="logo" type="file" @input="form.logo = $event.target.files[0]" class="mt-1 block w-full text-sm" />
                                <InputError class="mt-2" :message="form.errors.logo" />
                            </div>

                            <div class="flex items-center justify-end mt-6">
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    Perbarui Profil
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
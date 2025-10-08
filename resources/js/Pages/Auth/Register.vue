<script setup>
import { ref, computed } from 'vue';
import AuthLayout from '@/Layouts/AuthLayout.vue'; // <-- Menggunakan Layout baru
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';

const step = ref(1);
const form = useForm({ name: '', email: '', password: '', password_confirmation: '', role: '' });
const nameLabel = computed(() => form.role === 'perusahaan' ? 'Company Name' : 'Full Name');
const selectRole = (selectedRole) => { form.role = selectedRole; step.value = 2; };
const submit = () => { form.post(route('register'), { onFinish: () => form.reset('password', 'password_confirmation') }) };
</script>

<template>
    <AuthLayout>
        <Head title="Register" />
        <div class="min-h-screen flex">
            <div class="hidden md:flex md:w-1/2 bg-white p-12 flex-col justify-between items-start relative overflow-hidden">
                <div>
                    <Link href="/">
                        <ApplicationLogo class="w-auto h-8 fill-current text-gray-800" />
                    </Link>
                    <div class="mt-24">
                        <h1 class="text-4xl font-bold mb-4 text-gray-800">Bergabung dengan Jaringan Profesional Terdepan</h1>
                        <p class="text-gray-600">
                            Baik Anda mencari peluang baru atau mencari talenta terbaik, semuanya dimulai di sini.
                        </p>
                    </div>
                </div>
                 <div class="absolute bottom-0 left-0 right-0 w-[100.5%]">
                    <svg class="w-full h-auto text-blue-600" viewBox="0 0 400 200" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 200C50 100 150 100 200 150S300 200 400 100V200H0Z" />
                    </svg>
                </div>
            </div>

            <div class="w-full md:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-blue-600 relative text-white overflow-hidden">
                <div class="absolute top-0 right-0 -mt-20 -mr-20 w-60 h-60 rounded-full bg-blue-700 opacity-50"></div>
                <Link href="/" class="absolute top-8 left-8 text-blue-200 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </Link>
                <div class="w-full max-w-md z-10">
                    <div v-if="step === 1">
                        <h2 class="text-3xl font-bold text-center mb-2">Bergabung sebagai</h2>
                        <p class="text-center text-blue-200 mb-8">Pilih tipe akun Anda untuk memulai.</p>
                        <div class="space-y-4">
                            <div @click="selectRole('profesional')" class="border-2 border-blue-500 bg-blue-700/50 rounded-lg p-6 text-left cursor-pointer hover:border-white transition">
                                <h3 class="font-bold text-lg">Profesional</h3>
                                <p class="text-sm text-blue-200">Saya mencari peluang kerja.</p>
                            </div>
                             <div @click="selectRole('perusahaan')" class="border-2 border-blue-500 bg-blue-700/50 rounded-lg p-6 text-left cursor-pointer hover:border-white transition">
                                <h3 class="font-bold text-lg">Perusahaan</h3>
                                <p class="text-sm text-blue-200">Saya mencari talenta baru.</p>
                            </div>
                        </div>
                         <div class="text-center mt-8">
                            <p class="text-sm text-blue-200">
                                Sudah punya akun? 
                                <Link :href="route('login')" class="font-semibold text-white hover:underline">
                                    Login di sini
                                </Link>
                            </p>
                        </div>
                    </div>

                    <div v-else>
                         <button @click="step = 1" class="text-sm text-blue-200 hover:text-white mb-6 flex items-center gap-2">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                            Kembali pilih peran
                        </button>
                        <h2 class="text-3xl font-bold text-center mb-8">Buat Akun Anda</h2>
                        <form @submit.prevent="submit">
                           <div>
                                <InputLabel for="name" :value="nameLabel" class="text-white font-semibold" />
                                <TextInput id="name" type="text" class="mt-1 block w-full bg-white border-gray-300 text-gray-900" v-model="form.name" required autofocus />
                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>
                            <div class="mt-4"><InputLabel for="email" value="Email" class="text-white font-semibold"/><TextInput id="email" type="email" class="mt-1 block w-full bg-white border-gray-300 text-gray-900" v-model="form.email" required /><InputError class="mt-2" :message="form.errors.email" /></div>
                            <div class="mt-4"><InputLabel for="password" value="Password" class="text-white font-semibold"/><TextInput id="password" type="password" class="mt-1 block w-full bg-white border-gray-300 text-gray-900" v-model="form.password" required /><InputError class="mt-2" :message="form.errors.password" /></div>
                            <div class="mt-4"><InputLabel for="password_confirmation" value="Confirm Password" class="text-white font-semibold"/><TextInput id="password_confirmation" type="password" class="mt-1 block w-full bg-white border-gray-300 text-gray-900" v-model="form.password_confirmation" required /><InputError class="mt-2" :message="form.errors.password_confirmation" /></div>
                            <div class="mt-6">
                                <button type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="w-full justify-center inline-flex items-center px-4 py-3 bg-white border border-transparent rounded-md font-bold text-md text-blue-600 uppercase tracking-widest hover:bg-blue-50">
                                    Register
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthLayout>
</template>
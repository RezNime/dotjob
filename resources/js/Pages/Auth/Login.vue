<script setup>
import Checkbox from '@/Components/Checkbox.vue';
import AuthLayout from '@/Layouts/AuthLayout.vue'; // <-- Menggunakan Layout baru
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import TextInput from '@/Components/TextInput.vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
const props = defineProps({ canResetPassword: Boolean });
const form = useForm({ email: '', password: '', remember: false });
const submit = () => { form.post(route('login'), { onFinish: () => form.reset('password') }) };
</script>

<template>
    <AuthLayout>
        <Head title="Log in" />
        <div class="min-h-screen flex text-gray-300">
            <div class="hidden md:flex md:w-1/2 bg-white p-12 flex-col justify-between items-start relative overflow-hidden">
                <div>
                    <Link href="/">
                        <ApplicationLogo class="w-auto h-8 fill-current text-gray-800" />
                    </Link>
                    <div class="mt-24">
                        <h1 class="text-4xl font-bold mb-4 text-gray-800">Mulai Babak Baru dalam Karier Anda</h1>
                        <p class="text-gray-600">
                            Temukan ribuan peluang yang sesuai dengan keahlian dan aspirasi Anda.
                        </p>
                    </div>
                </div>
                <<div class="absolute bottom-0 left-0 right-0 w-[100.5%]">
                    <svg class="w-full h-auto text-blue-600" viewBox="0 0 400 200" fill="currentColor" xmlns="http://www.w3.org/2000/svg">
                        <path d="M0 200C50 100 150 100 200 150S300 200 400 100V200H0Z" />
                    </svg>
                </div>
            </div>

            <div class="w-full md:w-1/2 flex items-center justify-center p-6 sm:p-12 bg-blue-600 relative overflow-hidden">
                 <div class="absolute top-0 right-0 -mt-20 -mr-20 w-60 h-60 rounded-full bg-blue-700 opacity-50"></div>
                <Link href="/" class="absolute top-8 left-8 text-blue-200 hover:text-white transition">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" /></svg>
                </Link>
                <div class="w-full max-w-md z-10">
                    <h2 class="text-3xl font-bold text-white text-center mb-8">Log In</h2>
                    <form @submit.prevent="submit">
                        <div>
                            <InputLabel for="email" value="Email" class="text-white font-semibold" />
                            <TextInput id="email" type="email" class="mt-1 block w-full bg-white border-gray-300 text-gray-900" v-model="form.email" required autofocus />
                            <InputError class="mt-2" :message="form.errors.email" />
                        </div>
                        <div class="mt-4">
                            <InputLabel for="password" value="Password" class="text-white font-semibold"/>
                            <TextInput id="password" type="password" class="mt-1 block w-full bg-white border-gray-300 text-gray-900" v-model="form.password" required />
                            <InputError class="mt-2" :message="form.errors.password" />
                        </div>
                        <div class="flex items-center justify-between mt-4">
                            <label class="flex items-center"><Checkbox name="remember" v-model:checked="form.remember" /><span class="ms-2 text-sm text-blue-100">Remember me</span></label>
                             <Link v-if="canResetPassword" :href="route('password.request')" class="underline text-sm text-blue-100 hover:text-white">Forgot password?</Link>
                        </div>
                        <div class="mt-6">
                            <button type="submit" :class="{ 'opacity-25': form.processing }" :disabled="form.processing" class="w-full justify-center inline-flex items-center px-4 py-3 bg-white border border-transparent rounded-md font-bold text-md text-blue-600 uppercase tracking-widest hover:bg-blue-50">Log In</button>
                        </div>
                        <div class="mt-6 text-center">
                            <p class="text-sm text-blue-100">Belum punya akun? <Link :href="route('register')" class="font-semibold text-white hover:underline">Daftar di sini</Link></p>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AuthLayout>
</template>
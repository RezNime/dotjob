<script setup>
import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import GuestLayout from '@/Layouts/GuestLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { Swiper, SwiperSlide } from 'swiper/vue';
import 'swiper/css';
import 'swiper/css/pagination';

const page = usePage();
const layout = computed(() => {
    return page.props.auth.user ? AuthenticatedLayout : GuestLayout;
});

defineProps({
    canLogin: Boolean,
    canRegister: Boolean,
    featuredCompanies: Array,
});

const form = useForm({
    search: '',
    location: '',
});

const submitSearch = () => {
    form.get(route('jobs.index'));
};
</script>

<template>
    <GuestLayout>
        <Head title="Welcome to dotjob" />
        
        <div class="bg-gray-900 text-white relative overflow-hidden">
             <div class="absolute inset-0 bg-gradient-to-tr from-gray-900 via-blue-900/20 to-gray-900"></div>
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center min-h-screen">
                    <div class="text-center md:text-left">
                        <h1 class="text-4xl md:text-5xl lg:text-6xl font-extrabold tracking-tight">
                            Crafting Your <span class="text-blue-400">Career</span>,<br/>
                            Building Your <span class="text-blue-400">Future</span>
                        </h1>
                        <p class="mt-4 text-lg md:text-xl text-gray-400 max-w-lg mx-auto md:mx-0">
                            Manage your Career and Professional Network better with dotjob.
                        </p>
                         <div class="mt-8">
                           <form @submit.prevent="submitSearch" class="max-w-4xl">
                                <div class="grid grid-cols-1 gap-4">
                                    <div class="relative"><div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg></div><input v-model="form.search" type="text" placeholder="Ketik jabatan atau kata kunci" class="w-full pl-10 pr-4 py-3 text-base text-gray-700 bg-white border rounded-lg" /></div>
                                    <div class="relative"><div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none"><svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div><input v-model="form.location" type="text" placeholder="Ketik lokasi" class="w-full pl-10 pr-4 py-3 text-base text-gray-700 bg-white border rounded-lg" /></div>
                                </div>
                                <button type="submit" class="mt-4 w-full sm:w-auto inline-block bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-8 rounded-lg text-lg">Cari Lowongan</button>
                           </form>
                        </div>
                    </div>
                    <div class="hidden md:block"><svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg"><path fill="#0F172A" d="M49.2,-69.3C63.5,-59.4,74.7,-43,79.5,-25.4C84.3,-7.8,82.7,11,74.9,26.4C67.1,41.8,53,53.8,37.8,63.1C22.6,72.4,6.3,79,-9.8,79.5C-25.9,80,-41.8,74.4,-55.5,64.2C-69.2,54,-80.7,39.2,-84.9,22.5C-89.1,5.8,-86,-12.8,-76.7,-28.1C-67.4,-43.4,-51.9,-55.4,-36.4,-64.8C-20.9,-74.2,-5.4,-81,9.8,-83.4C25,-85.8,50,-84.2,49.2,-69.3Z" transform="translate(100 100)" /></svg></div>
                </div>
            </div>
        </div>

        <div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Ingin mengubah karier? Jelajahi karier baru di luar sana!</h2>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-white rounded-lg border border-gray-200 p-6 transition-all duration-300 hover:shadow-lg hover:border-blue-500 cursor-pointer">
                <h3 class="font-bold text-lg text-gray-900">Jelajahi karier</h3>
                <p class="mt-2 text-sm text-gray-600">Pelajari tentang ribuan karier, mulai dari Akuntan hingga Penjaga Kebun Binatang.</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-6 transition-all duration-300 hover:shadow-lg hover:border-blue-500 cursor-pointer">
                <h3 class="font-bold text-lg text-gray-900">Bandingkan gaji</h3>
                <p class="mt-2 text-sm text-gray-600">Temukan tren gaji dan manfaat yang akan Anda dapatkan di posisi berbeda.</p>
            </div>
            <div class="bg-white rounded-lg border border-gray-200 p-6 transition-all duration-300 hover:shadow-lg hover:border-blue-500 cursor-pointer">
                <h3 class="font-bold text-lg text-gray-900">KarirKu</h3>
                <p class="mt-2 text-sm text-gray-600">Bangun keterampilan karier yang banyak diminati dengan akses ke pakar industri.</p>
            </div>
        </div>
    </div>
</div>

        <div class="py-16 bg-gray-50">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-12">
                    <h2 class="text-3xl font-bold text-gray-900">Temukan Perusahaan Anda Berikutnya</h2>
                    <p class="mt-4 text-lg text-gray-600">Jelajahi profil perusahaan untuk menemukan tempat kerja yang tepat bagi Anda.</p>
                </div>

                <Swiper :slides-per-view="1" :space-between="30" :pagination="{ clickable: true }" :breakpoints="{ '640': { slidesPerView: 2 }, '768': { slidesPerView: 3 }, '1024': { slidesPerView: 5 }}" class="pb-12">
                    <SwiperSlide v-for="company in featuredCompanies" :key="company.id">
    <div class="border border-gray-200 bg-white rounded-lg p-6 text-center h-full flex flex-col justify-between hover:border-blue-500 hover:shadow-lg transition-all">
        <div>
            <div class="h-16 w-full flex items-center justify-center mb-4">
                <img v-if="company.logo" :src="`/storage/${company.logo}`" :alt="company.name" class="max-h-12 max-w-full object-contain">
                <div v-else class="h-10 w-24 bg-gray-200 rounded flex items-center justify-center text-xs text-gray-400">Logo</div>
            </div>
            <h3 class="font-semibold text-gray-900">{{ company.name }}</h3>
        </div>
        <div class="mt-4"><span class="inline-block bg-gray-100 ...">{{ company.jobs_count }} Pekerjaan</span></div>
    </div>
</SwiperSlide>
                </Swiper>
            </div>
        </div>

        <div class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Mulai Perjalanan Anda Hari Ini</h2>
            <p class="mt-4 text-lg text-gray-600">Baik Anda mencari pekerjaan atau mencari talenta, mulailah di sini.</p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">

            <div class="bg-gray-50 rounded-lg p-8 border border-gray-200">
                <h3 class="text-2xl font-bold text-gray-900">Untuk Pencari Kerja</h3>
                <ul class="mt-6 space-y-4">
                    <li class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-800">1. Daftar & Buat Profil</h4>
                            <p class="text-gray-600 text-sm">Buat akun gratis dan lengkapi profil profesional Anda untuk menarik perhatian perusahaan.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0">
                             <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-800">2. Cari Lowongan</h4>
                            <p class="text-gray-600 text-sm">Gunakan filter pencarian canggih kami untuk menemukan pekerjaan yang cocok dengan keahlian Anda.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0">
                             <svg class="w-6 h-6 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-gray-800">3. Lamar & Diterima</h4>
                            <p class="text-gray-600 text-sm">Lamar pekerjaan impian Anda dengan mudah dan mulailah karier baru Anda.</p>
                        </div>
                    </li>
                </ul>
                <div class="mt-8">
                    <Link :href="route('register')" class="w-full inline-block text-center bg-blue-500 hover:bg-blue-600 text-white font-bold py-3 px-8 rounded-lg text-lg">
                        Daftar Sebagai Profesional
                    </Link>
                </div>
            </div>

            <div class="bg-gray-800 rounded-lg p-8">
                 <h3 class="text-2xl font-bold text-white">Untuk Perusahaan</h3>
                 <ul class="mt-6 space-y-4">
                    <li class="flex items-start">
                        <div class="flex-shrink-0">
                            <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-white">1. Buat Akun Perusahaan</h4>
                            <p class="text-gray-400 text-sm">Daftarkan perusahaan Anda dan buat profil untuk menarik talenta terbaik.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0">
                             <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-white">2. Posting Lowongan</h4>
                            <p class="text-gray-400 text-sm">Publikasikan lowongan pekerjaan Anda dengan mudah dan jangkau ribuan kandidat potensial.</p>
                        </div>
                    </li>
                    <li class="flex items-start">
                        <div class="flex-shrink-0">
                             <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="ml-4">
                            <h4 class="font-semibold text-white">3. Rekrut Talenta</h4>
                            <p class="text-gray-400 text-sm">Kelola pelamar dan temukan kandidat yang paling sesuai untuk tim Anda.</p>
                        </div>
                    </li>
                </ul>
                <div class="mt-8">
                    <Link :href="route('register')" class="w-full inline-block text-center bg-white hover:bg-gray-200 text-gray-800 font-bold py-3 px-8 rounded-lg text-lg">
                        Posting Lowongan Gratis
                    </Link>
                </div>
            </div>

        </div>
    </div>
</div>
    </GuestLayout>
</template>
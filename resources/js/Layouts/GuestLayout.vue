<script setup>
import { ref, onMounted, onUnmounted, computed } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import NavLink from '@/Components/NavLink.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    hideNav: { type: Boolean, default: false },
});

const isScrolled = ref(false);
const handleScroll = () => { isScrolled.value = window.scrollY > 10; };
onMounted(() => { window.addEventListener('scroll', handleScroll); });
onUnmounted(() => { window.removeEventListener('scroll', handleScroll); });

const isTransparentNav = computed(() => {
    return (route().current('welcome') || route().current('/')) && !isScrolled.value;
});
</script>

<template>
    <div class="min-h-screen bg-gray-100">
        <nav v-if="!hideNav"
             class="fixed top-0 left-0 w-full z-50 transition-all duration-300"
             :class="{ 
                 'bg-white/80 backdrop-blur-lg shadow-md border-b border-gray-200': !isTransparentNav, 
                 'bg-transparent': isTransparentNav 
             }">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16">
                    <div class="flex">
                        <div class="shrink-0 flex items-center">
                            <Link href="/">
                                <ApplicationLogo class="block h-9 w-auto transition-colors" :class="{ 'fill-current text-gray-800': !isTransparentNav, 'fill-current text-white': isTransparentNav }" />
                            </Link>
                        </div>
                        <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                            <NavLink :href="route('jobs.index')" :active="route().current('jobs.index')" :is-transparent="isTransparentNav">
                                Lowongan
                            </NavLink>
                            <NavLink :href="route('companies.index')" :active="route().current('companies.index')" :is-transparent="isTransparentNav">
                                Perusahaan
                            </NavLink>
                        </div>
                    </div>
                    <div class="hidden sm:flex sm:items-center sm:ms-6">
                        <template v-if="!$page.props.auth.user">
                            <Link :href="route('login')" class="text-sm font-semibold transition-colors" :class="{ 'text-white opacity-75 hover:opacity-100': isTransparentNav, 'text-gray-500 hover:text-gray-700': !isTransparentNav }">
                                    Log in
                                </Link>
                            <Link :href="route('register')" class="ms-4 inline-flex items-center px-4 py-2 bg-blue-500 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-600">
                                Register
                            </Link>
                        </template>
                        <div v-else class="ms-3 relative">
                           <Dropdown align="right" width="48">
                                <template #trigger>
                                    <span class="inline-flex rounded-md">
                                        <button type="button" class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-semibold rounded-md text-white bg-blue-500 hover:bg-blue-600 focus:outline-none transition ease-in-out duration-150">
                                            {{ $page.props.auth.user.name }}
                                            <svg class="ms-2 -me-0.5 h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" /></svg>
                                        </button>
                                    </span>
                                </template>
                                <template #content>
                                    <DropdownLink :href="route('welcome')"> Home </DropdownLink>
                                    <DropdownLink :href="route('profile.edit')"> Profil Saya </DropdownLink>
                                    <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                                </template>
                            </Dropdown>
                        </div>
                    </div>
                </div>
            </div>
        </nav>
        <main>
            <slot />
        </main>
    </div>
</template>
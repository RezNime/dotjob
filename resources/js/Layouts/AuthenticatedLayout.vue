<script setup>
import { ref } from 'vue';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
import NavLink from '@/Components/NavLink.vue';
import ResponsiveNavLink from '@/Components/ResponsiveNavLink.vue';
import { Link } from '@inertiajs/vue3';

const showingNavigationDropdown = ref(false);
</script>

<template>
    <div>
        <div class="min-h-screen bg-gray-100">
            <nav class="bg-white border-b border-gray-200">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <div class="flex justify-between h-16">
                        <div class="flex">
                            <div class="shrink-0 flex items-center">
                                <Link :href="route('welcome')">
                                    <ApplicationLogo class="block h-9 w-auto fill-current text-gray-800" />
                                </Link>
                            </div>

                            <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                                <NavLink :href="route('welcome')" :active="route().current('welcome')">
                                    Home
                                </NavLink>
                                <NavLink :href="route('jobs.index')" :active="route().current('jobs.index')">
                                    Lowongan
                                </NavLink>
                                <NavLink :href="route('companies.index')" :active="route().current('companies.index')">
                                    Perusahaan
                                </NavLink>
                                <NavLink :href="route('profile.edit')" :active="route().current('profile.edit')">
                                    Profil
                                </NavLink>
                            </div>
                        </div>

                        <div class="hidden sm:flex sm:items-center sm:ms-6">
                            <div class="ms-3 relative">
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
                                    <template v-if="$page.props.auth.user.role === 'profesional'">
                                        <DropdownLink :href="route('profile.edit')"> Profil Saya </DropdownLink>
                                        <DropdownLink :href="route('profile.applications')"> Lamaran Kerja </DropdownLink>
                                    </template>

                                    <template v-if="$page.props.auth.user.role === 'perusahaan'">
                                        <DropdownLink :href="route('company.dashboard')"> Dasbor </DropdownLink>
                                        <DropdownLink :href="route('company.profile.edit')"> Profil Perusahaan </DropdownLink>
                                    </template>

                                    <div class="border-t border-gray-200" />
                                    <DropdownLink :href="route('logout')" method="post" as="button">Log Out</DropdownLink>
                                </template>
                                </Dropdown>
                            </div>
                        </div>

                        <div class="-me-2 flex items-center sm:hidden">
                            <button @click="showingNavigationDropdown = !showingNavigationDropdown" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                                <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                    <path :class="{ hidden: showingNavigationDropdown, 'inline-flex': !showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                                    <path :class="{ hidden: !showingNavigationDropdown, 'inline-flex': showingNavigationDropdown }" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <div :class="{ block: showingNavigationDropdown, hidden: !showingNavigationDropdown }" class="sm:hidden">
                    <div class="pt-2 pb-3 space-y-1">
                        <ResponsiveNavLink :href="route('welcome')" :active="route().current('welcome')">Home</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('jobs.index')" :active="route().current('jobs.index')">Lowongan</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('companies.index')" :active="route().current('companies.index')">Perusahaan</ResponsiveNavLink>
                        <ResponsiveNavLink :href="route('profile.edit')" :active="route().current('profile.edit')">Profil</ResponsiveNavLink>
                    </div>
                </div>
            </nav>

            <header class="bg-white shadow" v-if="$slots.header"><div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8"><slot name="header" /></div></header>
            <main><slot /></main>
        </div>
    </div>
</template>
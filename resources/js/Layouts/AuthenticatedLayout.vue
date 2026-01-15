<script setup>
import { ref, computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import ApplicationLogo from '@/Components/ApplicationLogo.vue';
import Dropdown from '@/Components/Dropdown.vue';
import DropdownLink from '@/Components/DropdownLink.vue';
// NavLink and ResponsiveNavLink were removed here
import LanguageSwitcher from '@/Components/LanguageSwitcher.vue';
import { Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();
const showingNavigationDropdown = ref(false); // No longer needed for responsive dropdown
const page = usePage();

// Helper function to check permissions
const hasPermission = (permission) => {
    const user = page.props.auth.user;
    if (!user) return false;
    if (user.role === 'Admin') return true;
    if (user.permissions?.includes('all.modules')) return true;
    return user.permissions?.includes(permission) || false;
};

// Helper function to check role
const hasRole = (role) => {
    const user = page.props.auth.user;
    return user?.role === role;
};

// Extract user's initials for the avatar
const userInitials = computed(() => {
    const name = page.props.auth.user.name;
    return name ? name.split(' ').map(n => n[0]).join('').toUpperCase().substring(0,2) : 'UN';
});

// Sidebar Navigation Links
const navLinks = computed(() => [
    { name: t('dashboard'), route: 'dashboard', icon: 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m0 0l-7 7m7-7v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6' , permission: 'dashboard.view' },
    { name: t('products'), route: 'products.index', icon: 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4' , permission: 'products.view' },
    { name: t('clients'), route: 'clients.index', icon: 'M17 20h2a2 2 0 002-2V9a2 2 0 00-2-2h-2M7 9a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H9a2 2 0 01-2-2V9zm-5 7h2a2 2 0 002-2V9a2 2 0 00-2-2H3a2 2 0 00-2 2v7z' , permission: 'clients.view' },
    { name: t('suppliers') || 'Fournisseurs', route: 'suppliers.index', icon: 'M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4' , permission: 'clients.view' },
    { name: t('quotations'), route: 'quotations.index', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01' , permission: 'quotations.view' },
    { name: t('sales_orders'), route: 'sales_orders.index', icon: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13a1 1 0 001 1h10a1 1 0 001-1m-6 0v4m-3-4v4' , permission: 'sales_orders.view' },
    { name: t('purchases') || 'Achats', route: 'purchases.index', icon: 'M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z' , permission: 'invoices.view' },
    { name: t('production'), route: 'manufacturing_orders.index', icon: 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z' , permission: 'production.view' },
    { name: t('stock'), route: 'stock.index', icon: 'M8 4H6a2 2 0 00-2 2v12a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-2m-4 0V3a1 1 0 00-1-1H9a1 1 0 00-1 1v1m-3 4h14v8a2 2 0 01-2 2H6a2 2 0 01-2-2V8z' , permission: 'stock.view' },
    { name: t('invoices'), route: 'invoices.index', icon: 'M15 10a3 3 0 11-6 0 3 3 0 016 0zM15 10h.01M17 17H7a2 2 0 01-2-2V5a2 2 0 012-2h4l2 2h4a2 2 0 012 2v4a2 2 0 01-2 2zm-1-1H8a2 2 0 00-2 2v2h10v-2a2 2 0 00-2-2z' , permission: 'invoices.view' },
    { name: t('debts') || 'Dettes', route: 'debts.index', icon: 'M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z' , permission: 'invoices.view' },
    { name: t('interventions'), route: 'interventions.index', icon: 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01' , permission: 'interventions.view' },
    { name: t('agent_mode') || 'Mode Atelier', route: 'manufacturing_orders.agent', icon: 'M11.3 1.046A1 1 0 0112 2v5h4a1 1 0 01.82 1.573l-7 10A1 1 0 018 18v-5H4a1 1 0 01-.82-1.573l7-10a1 1 0 011.12-.38z', permission: 'production.view' },
]);
</script>

<template>
    <!-- Conteneur Principal : Positionnement Flex pour mettre la Sidebar à gauche -->
    <div class="flex h-screen bg-gray-950 text-gray-300 font-sans overflow-hidden">
        
        <!-- 1. MENU LATÉRAL (SIDEBAR) -->
        <aside class="w-20 lg:w-64 bg-gray-900 border-r border-gray-800 flex flex-col items-center py-6">
            <!-- Profil / Logo -->
            <div class="mb-10 text-center px-4">
                <div class="w-12 h-12 rounded-full bg-blue-600 flex items-center justify-center border-2 border-blue-400/30 mb-2 mx-auto shadow-lg shadow-blue-900/20">
                    <span class="text-white font-bold text-lg">{{ userInitials }}</span>
                </div>
                <span class="hidden lg:block text-[10px] uppercase tracking-[0.2em] font-bold text-gray-500">{{ $page.props.auth.user.name }}</span>
            </div>

            <!-- Liens de Navigation -->
            <nav class="w-full space-y-2 px-3 flex-1">
                <template v-for="link in navLinks" :key="link.name">
                    <Link 
                        v-if="hasPermission(link.permission)"
                        :href="route(link.route)" 
                        class="flex items-center p-3 rounded-xl transition group"
                        :class="{
                            'bg-blue-600 text-white shadow-lg shadow-blue-900/40': route().current(link.route + '.*') || route().current(link.route),
                            'hover:bg-gray-800': !(route().current(link.route + '.*') || route().current(link.route))
                        }"
                    >
                        <svg class="w-5 h-5" :class="{ 'text-white': route().current(link.route + '.*') || route().current(link.route), 'text-gray-400 group-hover:text-blue-500': !(route().current(link.route + '.*') || route().current(link.route)) }" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" :d="link.icon" />
                        </svg>
                        <span class="hidden lg:block ml-4 text-sm font-medium tracking-wide">{{ link.name }}</span>
                    </Link>
                </template>
            </nav>
            
            <!-- Bottom Nav Removed -->

        </aside>

        <!-- 2. ZONE DE CONTENU PRINCIPALE (HEADER + GRILLE) -->
        <div class="flex-1 flex flex-col overflow-hidden">
        
            <!-- HEADER (Barre de recherche en haut) -->
            <header class="h-20 bg-gray-900/50 backdrop-blur-md flex items-center justify-between px-8 border-b border-gray-800">
                <div class="relative w-full max-w-md">
                    <span class="absolute left-4 top-1/2 -translate-y-1/2 text-gray-500 text-sm italic">{{ t('search') }}</span>
                    <input type="text" class="w-full bg-gray-800 border border-gray-700 rounded-lg py-2 pl-20 pr-4 focus:outline-none focus:border-blue-500 transition-all text-sm" :placeholder="t('search_placeholder')">
                </div>
                <div class="flex items-center space-x-4">
                    <!-- Language Switcher -->
                    <LanguageSwitcher />

                    <!-- Header Icons: Petty Cash, Settings & Profile -->
                    <Link :href="route('petty_cash_accounts.index')" class="p-2 text-gray-400 hover:text-green-500 transition rounded-lg hover:bg-gray-800" :title="t('petty_cash') || 'Caisse'">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3-.895 3-2-1.343-2-3-2zM17 16H7a2 2 0 01-2-2V8a2 2 0 012-2h10a2 2 0 012 2v6a2 2 0 01-2 2z"/></svg>
                    </Link>
                    <Link :href="route('admin.settings')" class="p-2 text-gray-400 hover:text-blue-500 transition rounded-lg hover:bg-gray-800" :title="t('settings')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/></svg>
                    </Link>
                    <Link :href="route('profile.edit')" class="p-2 text-gray-400 hover:text-blue-500 transition rounded-lg hover:bg-gray-800" :title="t('profile')">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                    </Link>
                    
                    <!-- Settings Dropdown -->
                    <div class="relative">
                        <Dropdown align="right" width="48">
                            <template #trigger>
                                <span class="inline-flex rounded-md">
                                    <button
                                        type="button"
                                        class="inline-flex items-center rounded-md border border-transparent bg-gray-800 px-3 py-2 text-sm font-medium leading-4 text-gray-400 transition duration-150 ease-in-out hover:text-gray-300 focus:outline-none"
                                    >
                                        {{ $page.props.auth.user.name }}

                                        <svg
                                            class="-me-0.5 ms-2 h-4 w-4"
                                            xmlns="http://www.w3.org/2000/svg"
                                            viewBox="0 0 20 20"
                                            fill="currentColor"
                                        >
                                            <path
                                                fill-rule="evenodd"
                                                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </button>
                                </span>
                            </template>

                            <template #content>
                                <DropdownLink
                                    :href="route('profile.edit')"
                                >
                                    {{ t('profile') }}
                                </DropdownLink>
                                <DropdownLink
                                    :href="route('logout')"
                                    method="post"
                                    as="button"
                                >
                                    {{ t('logout') }}
                                </DropdownLink>
                            </template>
                        </Dropdown>
                    </div>
                </div>
            </header>

            <!-- GRILLE DES CARTES (DASHBOARD) -> Main Content -->
            <main class="flex-1 overflow-y-auto p-8 bg-gradient-to-br from-gray-950 to-gray-900">
                <!-- Page Heading (if slot is provided) -->
                <div v-if="$slots.header" class="pb-6">
                    <slot name="header" />
                </div>
                <!-- Page Content -->
                <slot />
            </main>
        </div>
    </div>
</template>

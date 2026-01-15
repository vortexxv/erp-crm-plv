<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import GeneralSettingsForm from './GeneralSettingsForm.vue';

const { t } = useTranslation();

defineProps({
    stats: Object,
    companySettings: Object,
});
</script>

<template>
    <Head :title="t('settings')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                {{ t('settings') }}
            </h2>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- Welcome Message -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <p class="text-gray-600 dark:text-gray-400">
                        {{ t('settings_welcome') }}
                    </p>
                </div>

                <!-- Settings Cards -->
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- Users Management -->
                    <Link :href="route('admin.users.index')" 
                          class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                {{ t('users_management') }}
                            </h3>
                            <span class="bg-blue-100 text-blue-800 text-xs font-semibold px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                                <!-- Emoji moved to translation key -->
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            {{ t('users_management_desc') }}
                        </p>
                        <span class="text-blue-600 hover:text-blue-700 font-medium text-sm">
                            {{ t('manage') }}
                        </span>
                    </Link>

                    <!-- Roles & Permissions -->
                    <Link :href="route('admin.roles.index')" 
                          class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6 hover:shadow-md transition border border-gray-100 dark:border-gray-700">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100">
                                {{ t('manage_roles') }}
                            </h3>
                            <span class="bg-purple-100 text-purple-800 text-xs font-semibold px-2.5 py-0.5 rounded dark:bg-purple-900 dark:text-purple-300">
                                <!-- Emoji moved to translation key -->
                            </span>
                        </div>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            {{ t('roles_permissions_desc') }}
                        </p>
                        <span class="text-purple-600 hover:text-purple-700 font-medium text-sm">
                            {{ t('configure') }}
                        </span>
                    </Link>

                    <!-- System Settings -->
                    <GeneralSettingsForm :company-settings="companySettings" />
                </div>

                <!-- Quick Stats (Admin Only) -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h3 class="text-lg font-bold mb-4">{{ t('quick_stats') }}</h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold text-blue-600">{{ $page.props.stats?.users_count || 0 }}</div>
                            <div class="text-xs text-gray-500">{{ t('total_users') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-purple-600">{{ $page.props.stats?.roles_count || 0 }}</div>
                            <div class="text-xs text-gray-500">{{ t('total_roles') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-green-600">{{ $page.props.stats?.active_users || 0 }}</div>
                            <div class="text-xs text-gray-500">{{ t('active_users') }}</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold text-orange-600">{{ $page.props.stats?.permissions_count || 0 }}</div>
                            <div class="text-xs text-gray-500">{{ t('total_permissions') }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
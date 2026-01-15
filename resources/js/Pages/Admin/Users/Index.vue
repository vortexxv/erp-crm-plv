<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';

const { t } = useTranslation();

const props = defineProps({
    users: Array,
    roles: Array,
});

const deleteForm = useForm({});

const deleteUser = (id) => {
    if (confirm(t('confirm_delete'))) {
        deleteForm.delete(route('admin.users.destroy', id));
    }
};
</script>

<template>
    <Head :title="t('users_management')" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-white">
                    {{ t('users_management') }}
                </h2>
                <div class="flex gap-3">
                    <Link :href="route('admin.roles.index')" class="bg-gray-700 px-4 py-2 text-white rounded-md hover:bg-gray-600 transition font-medium">
                        {{ t('manage_roles') }}
                    </Link>
                    <Link :href="route('admin.users.create')" class="bg-blue-600 px-4 py-2 text-white rounded-md hover:bg-blue-500 transition font-medium flex items-center gap-2">
                        <span>+</span>
                        <span>{{ t('create_user') }}</span>
                    </Link>
                </div>
            </div>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800">
                    <div class="text-white">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-500 border-b border-gray-700">
                                        <th class="pb-2">{{ t('name') }}</th>
                                        <th class="pb-2">{{ t('email') }}</th>
                                        <th class="pb-2">{{ t('role') }}</th>
                                        <th class="pb-2">{{ t('created') }}</th>
                                        <th class="pb-2 text-right">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr v-for="user in users" :key="user.id" class="border-b border-gray-800 last:border-0 hover:bg-gray-900/50">
                                        <td class="py-3 font-medium text-white">{{ user.name }}</td>
                                        <td class="py-3 text-gray-500">{{ user.email }}</td>
                                        <td class="py-3">
                                            <span class="px-2 py-1 rounded-full text-xs font-semibold"
                                                :class="{
                                                    'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300': user.role === 'Admin',
                                                    'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300': user.role === 'Manager',
                                                    'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300': user.role === 'Sales',
                                                    'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300': user.role === 'Production',
                                                    'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300': user.role === 'Finance',
                                                    'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300': user.role === 'Viewer',
                                                }">
                                                {{ user.role }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-gray-500">{{ new Date(user.created_at).toLocaleDateString() }}</td>
                                        <td class="py-3 text-right space-x-2">
                                            <Link :href="route('admin.users.edit', user.id)" class="text-blue-400 hover:text-blue-300">
                                                {{ t('edit') }}
                                            </Link>
                                            <button v-if="user.id !== $page.props.auth.user.id" @click="deleteUser(user.id)" class="text-red-400 hover:text-red-300">
                                                {{ t('delete') }}
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="users.length === 0">
                                        <td colspan="5" class="py-8 text-center text-gray-500">
                                            {{ t('no_users') }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>
<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import { ref } from 'vue';

const { t } = useTranslation();

const props = defineProps({
    roles: Array,
});

const showCreateForm = ref(false);
const showEditForm = ref(false);
const editingRole = ref(null);

const form = useForm({
    name: '',
    permissions: [],
});

const availablePermissions = [
    'users.view', 'users.create', 'users.edit', 'users.delete', 'roles.manage',
    'clients.view', 'clients.create', 'clients.edit',
    'quotations.view', 'quotations.create', 'quotations.edit',
    'sales_orders.view', 'sales_orders.create', 'sales_orders.edit',
    'production.view', 'production.create', 'production.edit',
    'inventory.view', 'inventory.edit',
    'invoices.view', 'invoices.create', 'invoices.edit',
    'petty_cash.view', 'petty_cash.create', 'petty_cash.edit',
    'interventions.view', 'interventions.create', 'interventions.edit',
    'dashboard.view', 'settings.view', 'settings.edit',
    'all.modules',
];

const createRole = () => {
    form.post(route('admin.roles.store'), {
        onSuccess: () => {
            showCreateForm.value = false;
            form.reset();
        }
    });
};

const editRole = (role) => {
    editingRole.value = role;
    form.name = role.name;
    form.permissions = [...role.permissions];
    showEditForm.value = true;
    showCreateForm.value = false;
};

const updateRole = () => {
    form.put(route('admin.roles.update', editingRole.value.id), {
        onSuccess: () => {
            showEditForm.value = false;
            editingRole.value = null;
            form.reset();
        }
    });
};

const cancelEdit = () => {
    showEditForm.value = false;
    editingRole.value = null;
    form.reset();
};

const toggleCreateForm = () => {
    if (showEditForm.value) {
        cancelEdit();
    } else {
        showCreateForm.value = !showCreateForm.value;
        if (showCreateForm.value) {
            form.reset();
        }
    }
};

const deleteForm = useForm({});
const deleteRole = (id) => {
    if (confirm(t('confirm_delete'))) {
        deleteForm.delete(route('admin.roles.destroy', id));
    }
};
</script>

<template>
    <Head :title="t('manage_roles')" />

    <AuthenticatedLayout>
        <template #header>
            <div class="flex justify-between items-center">
                <h2 class="text-xl font-semibold leading-tight text-gray-800 dark:text-gray-200">
                    {{ t('manage_roles') }}
                </h2>
                <button @click="toggleCreateForm" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                    {{ showCreateForm || showEditForm ? t('cancel') : t('create_role') }}
                </button>
            </div>
        </template>

        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8 space-y-6">
                <!-- Create Role Form -->
                <div v-if="showCreateForm && !showEditForm" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold mb-4">{{ t('create_new_role') }}</h3>
                        <form @submit.prevent="createRole" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">{{ t('role_name') }}</label>
                                <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required />
                                <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">{{ t('permissions') }}</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2 border rounded dark:border-gray-600">
                                    <label v-for="perm in availablePermissions" :key="perm" class="flex items-center space-x-2 text-sm">
                                        <input type="checkbox" :value="perm" v-model="form.permissions" class="rounded border-gray-300" />
                                        <span>{{ perm }}</span>
                                    </label>
                                </div>
                                <div v-if="form.errors.permissions" class="text-red-600 text-sm mt-1">{{ form.errors.permissions }}</div>
                            </div>

                            <div class="flex justify-end">
                                <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
                                    {{ t('create') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Edit Role Form -->
                <div v-if="showEditForm" class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-bold mb-4">{{ t('editing_role_name', { name: editingRole?.name }) }}</h3>
                        <form @submit.prevent="updateRole" class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium mb-1">{{ t('role_name') }}</label>
                                <input v-model="form.name" type="text" class="w-full rounded-md border-gray-300 dark:bg-gray-700 dark:border-gray-600 dark:text-white" required />
                                <div v-if="form.errors.name" class="text-red-600 text-sm mt-1">{{ form.errors.name }}</div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium mb-2">{{ t('permissions') }}</label>
                                <div class="grid grid-cols-2 md:grid-cols-3 gap-2 max-h-48 overflow-y-auto p-2 border rounded dark:border-gray-600">
                                    <label v-for="perm in availablePermissions" :key="perm" class="flex items-center space-x-2 text-sm">
                                        <input type="checkbox" :value="perm" v-model="form.permissions" class="rounded border-gray-300" />
                                        <span>{{ perm }}</span>
                                    </label>
                                </div>
                                <div v-if="form.errors.permissions" class="text-red-600 text-sm mt-1">{{ form.errors.permissions }}</div>
                            </div>

                            <div class="flex justify-end gap-2">
                                <button type="button" @click="cancelEdit" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition">
                                    {{ t('cancel') }}
                                </button>
                                <button type="submit" :disabled="form.processing" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
                                    {{ t('update') }}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Roles List -->
                <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead>
                                    <tr class="text-xs uppercase text-gray-400 border-b dark:border-gray-700">
                                        <th class="pb-2">{{ t('role') }}</th>
                                        <th class="pb-2">{{ t('permissions') }} ({{ t('count') }})</th>
                                        <th class="pb-2">{{ t('users') }}</th>
                                        <th class="pb-2 text-right">{{ t('actions') }}</th>
                                    </tr>
                                </thead>
                                <tbody class="text-sm">
                                    <tr v-for="role in roles" :key="role.id" class="border-b dark:border-gray-700 last:border-0">
                                        <td class="py-3 font-medium">
                                            <span class="px-2 py-1 rounded text-xs font-bold"
                                                :class="{
                                                    'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-300': role.name === 'Admin',
                                                    'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-300': role.name === 'Manager',
                                                    'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300': role.name === 'Sales',
                                                    'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-300': role.name === 'Production',
                                                    'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300': role.name === 'Finance',
                                                    'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300': role.name === 'Viewer',
                                                }">
                                                {{ role.name }}
                                            </span>
                                        </td>
                                        <td class="py-3">
                                            <div class="flex flex-wrap gap-1 max-w-xs">
                                                <span v-for="perm in role.permissions.slice(0, 3)" :key="perm" class="text-[10px] px-1.5 py-0.5 bg-gray-100 dark:bg-gray-700 rounded">
                                                    {{ perm }}
                                                </span>
                                                <span v-if="role.permissions.length > 3" class="text-[10px] text-gray-500">
                                                    +{{ role.permissions.length - 3 }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-3 text-gray-500">{{ role.user_count || 0 }}</td>
                                        <td class="py-3 text-right space-x-2">
                                            <button v-if="role.name !== 'Admin'" @click="editRole(role)" class="text-blue-500 hover:text-blue-700">
                                                {{ t('edit') }}
                                            </button>
                                            <button v-if="role.name !== 'Admin'" @click="deleteRole(role.id)" class="text-red-500 hover:text-red-700">
                                                {{ t('delete') }}
                                            </button>
                                        </td>
                                    </tr>
                                    <tr v-if="roles.length === 0">
                                        <td colspan="4" class="py-8 text-center text-gray-500">
                                            {{ t('no_roles') }}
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
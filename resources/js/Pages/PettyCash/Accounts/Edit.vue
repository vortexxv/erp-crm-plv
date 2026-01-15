<script setup>
import AuthenticatedLayout from '@/Layouts/AuthenticatedLayout.vue';
import { Head, useForm } from '@inertiajs/vue3';
import { useTranslation } from '@/Composables/useTranslation';
import InputError from '@/Components/InputError.vue';
import InputLabel from '@/Components/InputLabel.vue';
import PrimaryButton from '@/Components/PrimaryButton.vue';
import TextInput from '@/Components/TextInput.vue';
import Checkbox from '@/Components/Checkbox.vue';

const props = defineProps({
    account: Object,
    users: Array,
});

const { t } = useTranslation();

const form = useForm({
    name: props.account.name,
    description: props.account.description,
    initial_balance: props.account.initial_balance,
    is_personal: props.account.is_personal,
    user_id: props.account.user_id,
    currency: props.account.currency,
});

const submit = () => {
    form.patch(route('petty_cash_accounts.update', props.account.id));
};
</script>

<template>
    <Head :title="t('petty_cash')" />

    <AuthenticatedLayout>
        <template #header>
            <h2 class="font-semibold text-xl leading-tight text-white">
                {{ t('edit') }} {{ t('account') || 'Compte' }}
            </h2>
        </template>

        <div class="py-12">
            <div class="space-y-8">
                <div class="bg-gray-900 rounded-3xl p-8 border border-gray-800 max-w-2xl">
                    <div class="text-white">
                        <form @submit.prevent="submit" class="space-y-6">
                            <div>
                                <InputLabel for="name" :value="t('name')" />
                                <TextInput
                                    id="name"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.name"
                                    required
                                    autofocus
                                />
                                <InputError class="mt-2" :message="form.errors.name" />
                            </div>

                            <div>
                                <InputLabel for="description" :value="t('description')" />
                                <TextInput
                                    id="description"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.description"
                                />
                                <InputError class="mt-2" :message="form.errors.description" />
                            </div>

                            <div>
                                <InputLabel for="initial_balance" :value="t('balance') + ' ' + t('initial') || 'Initial'" />
                                <TextInput
                                    id="initial_balance"
                                    type="number"
                                    step="0.01"
                                    class="mt-1 block w-full"
                                    v-model="form.initial_balance"
                                    required
                                />
                                <InputError class="mt-2" :message="form.errors.initial_balance" />
                            </div>

                            <div>
                                <InputLabel for="currency" :value="t('currency') || 'Currency'" />
                                <TextInput
                                    id="currency"
                                    type="text"
                                    class="mt-1 block w-full"
                                    v-model="form.currency"
                                    maxlength="3"
                                />
                                <InputError class="mt-2" :message="form.errors.currency" />
                            </div>

                            <div class="flex items-center">
                                <Checkbox id="is_personal" v-model:checked="form.is_personal" />
                                <label for="is_personal" class="ml-2 text-sm text-gray-400">
                                    {{ t('personal_account') || 'Personal Account' }}
                                </label>
                            </div>

                            <div v-if="form.is_personal && props.users">
                                <InputLabel for="user_id" :value="t('assign_to_user') || 'Assign to User'" />
                                <select
                                    id="user_id"
                                    class="w-full bg-gray-800 border border-gray-700 rounded-lg px-4 py-2 focus:outline-none focus:border-blue-500 transition-all text-sm text-white"
                                    v-model="form.user_id"
                                    required
                                >
                                    <option value="" disabled>{{ t('select_user') || 'Select User' }}</option>
                                    <option v-for="user in props.users" :key="user.id" :value="user.id">
                                        {{ user.name }}
                                    </option>
                                </select>
                                <InputError class="mt-2" :message="form.errors.user_id" />
                            </div>

                            <div class="flex items-center justify-end space-x-3">
                                <a :href="route('petty_cash_accounts.index')" class="px-4 py-2 text-sm font-medium text-gray-400 bg-gray-700 rounded-md hover:bg-gray-600 transition">
                                    {{ t('cancel') }}
                                </a>
                                <PrimaryButton :class="{ 'opacity-25': form.processing }" :disabled="form.processing">
                                    {{ t('update') }}
                                </PrimaryButton>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </AuthenticatedLayout>
</template>

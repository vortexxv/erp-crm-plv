<script setup>
import { usePage, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';

const page = usePage();
const isOpen = ref(false);

const languages = [
    { code: 'en', name: 'English', flag: '🇬🇧' },
    { code: 'fr', name: 'Français', flag: '🇫🇷' },
    { code: 'ar', name: 'العربية', flag: '🇸🇦' },
];

const currentLanguage = computed(() => 
    languages.find(l => l.code === page.props.locale) || languages.find(l => l.code === 'fr')
);
</script>

<template>
    <div class="relative">
        <button 
            @click="isOpen = !isOpen" 
            class="flex items-center gap-2 px-3 py-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white rounded-md hover:bg-gray-100 dark:hover:bg-gray-700 transition"
        >
            <span>{{ currentLanguage.flag }}</span>
            <span>{{ currentLanguage.name }}</span>
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
            </svg>
        </button>

        <div 
            v-if="isOpen" 
            @click="isOpen = false"
            class="fixed inset-0 z-40"
        ></div>

        <div 
            v-if="isOpen" 
            class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-md shadow-lg ring-1 ring-black ring-opacity-5 z-50"
        >
            <div class="py-1">
                <Link
                    v-for="lang in languages"
                    :key="lang.code"
                    :href="route('language.switch', lang.code)"
                    class="flex items-center gap-3 px-4 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700"
                    :class="{ 'bg-gray-100 dark:bg-gray-700': lang.code === $page.props.locale }"
                    @click="isOpen = false"
                >
                    <span>{{ lang.flag }}</span>
                    <span>{{ lang.name }}</span>
                    <svg v-if="lang.code === $page.props.locale" class="w-4 h-4 ml-auto text-green-500" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd" />
                    </svg>
                </Link>
            </div>
        </div>
    </div>
</template>

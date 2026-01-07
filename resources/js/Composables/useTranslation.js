import { usePage } from '@inertiajs/vue3';
import { computed } from 'vue';

export function useTranslation() {
    const page = usePage();
    
    const t = (key) => {
        const translations = page.props.translations || {};
        return translations[key] || key;
    };
    
    const locale = computed(() => page.props.locale || 'fr');
    
    const isRtl = computed(() => locale.value === 'ar');
    
    return { t, locale, isRtl };
}

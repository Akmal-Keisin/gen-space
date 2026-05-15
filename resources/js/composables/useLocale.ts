import { usePage } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';

type Locale = 'en' | 'id';

const setCookie = (name: string, value: string, days = 365) => {
    if (typeof document === 'undefined') {
        return;
    }

    const maxAge = days * 24 * 60 * 60;
    document.cookie = `${name}=${value};path=/;max-age=${maxAge};SameSite=Lax`;
};

export function useLocale() {
    const { props } = usePage();
    const currentLocale = ref<Locale>((props.locale as Locale) || 'en');

    onMounted(() => {
        const savedLocale = localStorage.getItem('locale') as Locale | null;
        if (savedLocale && (savedLocale === 'en' || savedLocale === 'id')) {
            currentLocale.value = savedLocale;
        }
    });

    function updateLocale(value: Locale) {
        currentLocale.value = value;

        // Store in localStorage for client-side persistence
        localStorage.setItem('locale', value);

        // Store in cookie for server-side detection
        setCookie('locale', value);

        // Reload to apply changes server-side (Laravel locale sync)
        window.location.reload();
    }

    return {
        currentLocale,
        updateLocale,
    };
}

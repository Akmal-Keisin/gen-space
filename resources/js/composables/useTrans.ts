import { usePage } from '@inertiajs/vue3';

export function useTrans() {
    const { props } = usePage();

    /**
     * Translate the given key.
     */
    const __ = (key: string, replacements: Record<string, string | number> = {}) => {
        const translations = (props.translations as Record<string, any>) || {};
        
        // Get translation using dot notation
        let translation = key.split('.').reduce((t, i) => t?.[i], translations) || key;

        // Apply replacements
        Object.keys(replacements).forEach((r) => {
            translation = translation.toString().replace(`:${r}`, replacements[r].toString());
        });

        return translation;
    };

    return { __ };
}

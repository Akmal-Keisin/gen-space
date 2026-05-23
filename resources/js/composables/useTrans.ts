import { usePage } from '@inertiajs/vue3';

export function useTrans() {
    const { props } = usePage();

    /**
     * Translate the given key.
     */
    const __ = (key: string, replacements: Record<string, string | number> = {}): string => {
        const translations = (props.translations as Record<string, any>) || {};
        
        // Get translation using dot notation
        let translation = key.split('.').reduce((t: any, i) => t?.[i], translations) as string || key;

        // Apply replacements
        Object.keys(replacements).forEach((r) => {
            translation = String(translation).replace(`:${r}`, String(replacements[r]));
        });

        return String(translation);
    };

    return { __ };
}

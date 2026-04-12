import { Group } from './group';

export interface User {
    id: number;
    name: string;
    phone_number: string;
    category: 'pre-schooler' | 'grade-schooler' | 'pre-teenager' | 'teenager' | 'adult';
    group_id: number | null;
    group: Group | null;
    created_at: string;
    updated_at: string;
}

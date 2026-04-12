import { Village } from './village';

export interface Group {
    id: number;
    name: string;
    village_id: number;
    village: Village;
    created_at: string;
    updated_at: string;
}

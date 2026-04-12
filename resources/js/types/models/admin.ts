import { Group } from './group';
import { Role } from './role';
import { Village } from './village';

export interface Admin {
    id: number;
    name: string;
    username: string;
    manageable_id: number | null;
    manageable_type: string | null;
    manageable: Village | Group | null;
    roles: Role[];
    roles_names: string[];
    created_at: string;
    updated_at: string;
}

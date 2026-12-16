export * from './auth';
import type { User } from './auth';
export interface SharedProps {
    auth: {
        user: User | null;
    };
    flash: {
        success: string | null;
    };
    [key: string]: unknown;
}

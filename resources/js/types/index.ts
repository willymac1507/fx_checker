import '@inertiajs/core'
import {Currency} from "@/types/data";

declare module '@inertiajs/core' {
    interface PageProps {
        currencies: Currency[]
    }
}

export * from './auth';
export * from './navigation';
export * from './ui';

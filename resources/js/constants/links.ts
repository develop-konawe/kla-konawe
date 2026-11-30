import { usePage } from '@inertiajs/react';

export const LAPOR_PENGADUAN_URL = 'https://lapor.konawekab.go.id/lapor?kategori_id=10';

export function useLaporUrl(): string {
    const { props } = usePage<{ laporUrl?: string }>();
    return props.laporUrl || LAPOR_PENGADUAN_URL;
}

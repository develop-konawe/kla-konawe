// ─────────────────────────────────────────────
// Core Data Types for Portal KLA
// ─────────────────────────────────────────────

export interface PaginatedData<T> {
    data: T[];
    links: PaginationLink[];
    meta: PaginationMeta;
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    first_page_url: string | null;
    last_page_url: string | null;
    next_page_url: string | null;
    prev_page_url: string | null;
    path: string;
}

export interface PaginationLink {
    url: string | null;
    label: string;
    active: boolean;
}

export interface PaginationMeta {
    current_page: number;
    from: number;
    last_page: number;
    path: string;
    per_page: number;
    to: number;
    total: number;
    links: PaginationLink[];
}

export interface Post {
    id: number;
    title: string;
    slug: string;
    excerpt: string | null;
    content: string | null;
    featured_image: string | null;
    url?: string | null;
    category_id?: number | null;
    category?: {
        id?: number;
        name: string;
        slug: string;
        icon?: string;
    } | null;
    opd?: {
        name: string;
        slug: string;
        type?: string;
    } | null;
    author?: {
        id?: number;
        name: string;
        username?: string;
        email?: string;
        organization?: Organization | null;
    } | string | null;
    views?: number;
    status: 'draft' | 'published' | string;
    published_at: string | null;
    created_at: string;
    updated_at: string;
}

export interface Organization {
    id: number;
    name: string;
    code?: string | null;
    type?: string | null;
    type_label?: string | null;
    address?: string | null;
    phone?: string | null;
    email?: string | null;
    is_active?: boolean;
}

export interface Service {
    id: number;
    organization_id?: number | null;
    organization?: Organization | null;
    name: string;
    slug: string;
    description: string | null;
    type?: 'terpadu' | 'online' | 'offline' | string | null;
    image: string | null;
    contact_info: string | null;
    working_hours?: string | null;
    status: 'draft' | 'published' | string;
    created_at: string;
    updated_at: string;
}

export interface Facility {
    id: number;
    organization_id?: number | null;
    organization?: Organization | null;
    name: string;
    slug: string;
    description: string | null;
    address: string | null;
    coordinates?: string | null;
    image: string | null;
    is_child_friendly: boolean;
    phone?: string | null;
    category: string | null;
    status?: 'draft' | 'published' | string;
    verified_at?: string | null;
    created_at: string;
    updated_at: string;
}

export interface Publication {
    id: number;
    title: string;
    slug: string;
    description: string | null;
    file_url: string | null;
    classification: 'public' | 'internal' | 'confidential';
    status: 'draft' | 'published';
    published_at: string | null;
    created_at: string;
    updated_at: string;
}

export interface Page {
    id?: number;
    title: string;
    slug?: string;
    excerpt: string | null;
    content: string | null;
    status?: 'draft' | 'published';
}

export interface Statistic {
    id: number;
    title: string;
    category_id?: string | null;
    year?: number | null;
    region_id?: string | null;
    value: number | string;
    unit?: string | null;
    source?: string | null;
    status?: 'draft' | 'published' | string;
    metadata_json?: Record<string, any> | null;
}

// Home page props
export interface HomeProps {
    latestNews: Post[];
    upcomingEvents: AgendaEvent[];
    stats: {
        services: number;
        facilities: number;
    };
    indicators?: Statistic[];
}

export interface AgendaEvent {
    id?: number | string;
    title: string;
    description?: string;
    start_at?: string;
    end_at?: string;
    location?: string;
}

// Inertia page props
export interface SharedProps {
    laporUrl?: string;
    flash?: {
        success?: string;
        error?: string;
    };
}

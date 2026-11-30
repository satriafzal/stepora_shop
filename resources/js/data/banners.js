export const HERO_BANNERS_STORAGE_KEY = 'stepora_hero_banners';

export const DEFAULT_HERO_BANNERS = [
    {
        id: 1,
        tag: 'ALL NEW DASHER NZ COLLECTION',
        headline: 'Wildly Comfortable. Super Natural.',
        callout: 'EVER HAVE\nA CLOUD HUG\nYOUR FEET?',
        leftImage: 'https://images.unsplash.com/photo-1515886657613-9f3515b0c78f?auto=format&fit=crop&w=800&q=75',
        rightImage: 'https://images.unsplash.com/photo-1595950653106-6c9ebd614d3a?auto=format&fit=crop&w=1000&q=75',
        targetUrl: '/products?collection=new',
        sort_order: 1,
        is_active: true,
    },
    {
        id: 2,
        tag: 'AERO PULSE PERFORMANCE DROP',
        headline: 'Engineered Cushioning.',
        callout: 'LIGHTER THAN\nYOUR MORNING\nSTRIDE.',
        leftImage: 'https://images.unsplash.com/photo-1529139574466-a303027c1d8b?auto=format&fit=crop&w=800&q=75',
        rightImage: 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?auto=format&fit=crop&w=1000&q=75',
        targetUrl: '/products?category=Running',
        sort_order: 2,
        is_active: true,
    },
    {
        id: 3,
        tag: 'CLOUD CRUISER EVERYDAY SERIES',
        headline: 'Clean Monochrome Silhouettes.',
        callout: 'ZERO BREAK-IN.\nALL DAY\nSOFTNESS.',
        leftImage: 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=800&q=75',
        rightImage: 'https://images.unsplash.com/photo-1600185365483-26d7a4cc7519?auto=format&fit=crop&w=1000&q=75',
        targetUrl: '/products?category=Slip-On',
        sort_order: 3,
        is_active: true,
    },
    {
        id: 4,
        tag: 'TERRA STRIDE NATURAL KNIT',
        headline: 'Built For Street & Trail.',
        callout: 'BREATHABLE\nKNIT FOR\nEVERY MILE.',
        leftImage: 'https://images.unsplash.com/photo-1509631179647-0177331693ae?auto=format&fit=crop&w=800&q=75',
        rightImage: 'https://images.unsplash.com/photo-1606107557195-0e29a4b5b4aa?auto=format&fit=crop&w=1000&q=75',
        targetUrl: '/products',
        sort_order: 4,
        is_active: true,
    },
];

export function loadHeroBanners() {
    try {
        const raw = JSON.parse(localStorage.getItem(HERO_BANNERS_STORAGE_KEY) || 'null');
        if (Array.isArray(raw) && raw.length > 0) {
            return [...raw].sort((a, b) => (Number(a.sort_order) || 0) - (Number(b.sort_order) || 0));
        }
    } catch {
        // fallback to default slides
    }
    const seeded = DEFAULT_HERO_BANNERS.map((b) => ({ ...b }));
    localStorage.setItem(HERO_BANNERS_STORAGE_KEY, JSON.stringify(seeded));
    return seeded;
}

export function saveHeroBanners(banners) {
    const normalized = [...(banners || [])]
        .sort((a, b) => (Number(a.sort_order) || 0) - (Number(b.sort_order) || 0))
        .map((item, idx) => ({
            ...item,
            sort_order: idx + 1,
        }));
    localStorage.setItem(HERO_BANNERS_STORAGE_KEY, JSON.stringify(normalized));
    return normalized;
}

export function resetHeroBanners() {
    const seeded = DEFAULT_HERO_BANNERS.map((b) => ({ ...b }));
    localStorage.setItem(HERO_BANNERS_STORAGE_KEY, JSON.stringify(seeded));
    return seeded;
}

export function loadActiveHeroBanners() {
    const active = loadHeroBanners().filter((b) => b.is_active !== false);
    if (active.length > 0) {
        return active;
    }
    return DEFAULT_HERO_BANNERS.map((b) => ({ ...b }));
}

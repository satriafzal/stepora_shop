import { defineStore } from 'pinia';

const STORAGE_KEY = 'stepora_admin_profile';

const DEFAULT_DATA = {
    profile: {
        name: 'Admin Stepora',
        username: 'admin.stepora',
        email: 'admin@stepora.id',
        phone: '021-555-0192',
        roleTitle: 'Super Admin',
        avatarUrl: '',
    },
    storeInfo: {
        warehouseName: 'STEPORA WAREHOUSE',
        address: 'Jl. Kemang Raya No. 88, Jakarta Selatan 12730',
        phone: '(021) 555-0192',
        supportEmail: 'support@stepora.id',
    },
};

function loadInitialAdminProfile() {
    try {
        const raw = JSON.parse(localStorage.getItem(STORAGE_KEY) || 'null');
        if (raw && typeof raw === 'object') {
            return {
                profile: { ...DEFAULT_DATA.profile, ...(raw.profile || {}) },
                storeInfo: { ...DEFAULT_DATA.storeInfo, ...(raw.storeInfo || {}) },
            };
        }
    } catch {
        // fallback to defaults
    }
    return {
        profile: { ...DEFAULT_DATA.profile },
        storeInfo: { ...DEFAULT_DATA.storeInfo },
    };
}

export const useAdminProfileStore = defineStore('adminProfile', {
    state: () => loadInitialAdminProfile(),
    getters: {
        initials: (state) => {
            const parts = String(state.profile?.name || 'AS')
                .split(' ')
                .filter(Boolean)
                .slice(0, 2);
            return parts.map((p) => p[0]).join('').toUpperCase() || 'AS';
        },
    },
    actions: {
        updateProfile(payload) {
            this.profile = { ...this.profile, ...payload };
            this.persist();
        },
        updateStoreInfo(payload) {
            this.storeInfo = { ...this.storeInfo, ...payload };
            this.persist();
        },
        setAvatar(dataUrl) {
            this.profile.avatarUrl = dataUrl || '';
            this.persist();
        },
        persist() {
            localStorage.setItem(
                STORAGE_KEY,
                JSON.stringify({
                    profile: this.profile,
                    storeInfo: this.storeInfo,
                })
            );
        },
    },
});

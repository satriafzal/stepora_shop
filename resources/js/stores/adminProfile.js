import { defineStore } from 'pinia';
import api from '../services/api';

const STORAGE_KEY = 'stepora_admin_profile';

const DEFAULT_DATA = {
    profile: {
        name: 'Admin Stepora',
        username: 'admin_stepora',
        email: 'admin@stepora.id',
        phone: '0812-9000-1122',
        roleTitle: 'Super Admin',
        avatarUrl: '',
    },
    storeInfo: {
        warehouseName: 'STEPORA OFFICIAL',
        address: 'Jl. Kemang Raya No. 88, Mampang Prapatan, Jakarta Selatan 12730',
        phone: '021-5088-9910',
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
    state: () => ({
        ...loadInitialAdminProfile(),
        loading: false,
    }),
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
        syncFromAuthUser(user) {
            if (!user) {
                return;
            }
            this.profile = {
                ...this.profile,
                name: user.name || this.profile.name,
                username: user.username || user.name || this.profile.username,
                email: user.email || this.profile.email,
                phone: user.phone || this.profile.phone,
            };
            this.persist();
        },
        async fetchFromApi() {
            this.loading = true;
            try {
                const [profileRes, storeRes] = await Promise.all([
                    api.get('/profile'),
                    api.get('/admin/store-settings'),
                ]);

                if (profileRes.data?.user) {
                    this.syncFromAuthUser(profileRes.data.user);
                }

                if (storeRes.data?.store_info) {
                    const info = storeRes.data.store_info;
                    this.storeInfo = {
                        warehouseName: info.warehouseName || info.store_name || this.storeInfo.warehouseName,
                        address: info.address || info.warehouse_address || this.storeInfo.address,
                        phone: info.phone || info.support_phone || this.storeInfo.phone,
                        supportEmail: info.supportEmail || info.support_email || this.storeInfo.supportEmail,
                    };
                    this.persist();
                }
            } finally {
                this.loading = false;
            }
        },
        async saveStoreInfoToApi(payload) {
            const response = await api.put('/admin/store-settings', {
                warehouseName: payload.warehouseName,
                supportEmail: payload.supportEmail,
                phone: payload.phone,
                address: payload.address,
            });
            const info = response.data?.store_info;
            if (info) {
                this.storeInfo = {
                    warehouseName: info.warehouseName || info.store_name,
                    address: info.address || info.warehouse_address,
                    phone: info.phone || info.support_phone,
                    supportEmail: info.supportEmail || info.support_email,
                };
                this.persist();
            }
            return response.data;
        },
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

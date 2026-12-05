import { defineStore } from 'pinia';
import api from '../services/api';

function readStoredToken() {
    const token = localStorage.getItem('stepora_token');
    if (!token || token === 'dev_preview_token') {
        localStorage.removeItem('stepora_token');
        localStorage.removeItem('stepora_user');
        return null;
    }
    return token;
}

function readStoredUser() {
    if (!readStoredToken()) {
        return null;
    }
    try {
        return JSON.parse(localStorage.getItem('stepora_user') || 'null');
    } catch {
        return null;
    }
}

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: readStoredUser(),
        token: readStoredToken(),
        loading: false,
    }),
    getters: {
        isAuthenticated: (state) => Boolean(state.token && state.token !== 'dev_preview_token'),
        isAdmin: (state) => state.user?.role === 'admin',
    },
    actions: {
        async login({ email, password }) {
            this.loading = true;
            try {
                const response = await api.post('/auth/login', { email, password });
                const token = response.data?.token || response.data?.access_token;
                const user = response.data?.user;
                this.setSession(token, user);
                return { success: true, user };
            } finally {
                this.loading = false;
            }
        },
        async register({ email, username, phone, password, password_confirmation }) {
            this.loading = true;
            try {
                const response = await api.post('/auth/register', {
                    email,
                    username,
                    name: username,
                    phone,
                    password,
                    password_confirmation,
                });
                const token = response.data?.token || response.data?.access_token;
                const user = response.data?.user;
                if (token) {
                    this.setSession(token, user);
                }
                return { success: true, user };
            } finally {
                this.loading = false;
            }
        },
        async fetchUser() {
            if (!this.token || this.token === 'dev_preview_token') {
                this.clearSession();
                return null;
            }
            try {
                this.loading = true;
                const response = await api.get('/auth/me');
                const user = response.data?.user || response.data;
                this.user = user;
                localStorage.setItem('stepora_user', JSON.stringify(user));
                return user;
            } catch {
                this.clearSession();
                return null;
            } finally {
                this.loading = false;
            }
        },
        async updateProfile({ name, username, email, phone }) {
            const response = await api.put('/profile', {
                name: name || username,
                username,
                email,
                phone,
            });
            const user = response.data?.user;
            if (user) {
                this.user = user;
                localStorage.setItem('stepora_user', JSON.stringify(user));
            }
            return response.data;
        },
        async updatePassword({ current_password, password, password_confirmation }) {
            const response = await api.put('/profile/password', {
                current_password,
                password,
                password_confirmation,
            });
            return response.data;
        },
        setSession(token, user) {
            this.token = token;
            this.user = user;
            localStorage.setItem('stepora_token', token);
            localStorage.setItem('stepora_user', JSON.stringify(user));
        },
        clearSession() {
            this.user = null;
            this.token = null;
            localStorage.removeItem('stepora_token');
            localStorage.removeItem('stepora_user');
            localStorage.removeItem('stepora_addresses');
            localStorage.removeItem('stepora_cart');
            localStorage.removeItem('stepora_wishlist');
            sessionStorage.removeItem('stepora_login_welcome');
            sessionStorage.removeItem('stepora_admin_login_welcome');
        },
        async logout() {
            const currentToken = this.token;
            if (currentToken && currentToken !== 'dev_preview_token') {
                try {
                    await api.post('/auth/logout', {}, {
                        headers: { Authorization: `Bearer ${currentToken}` },
                    });
                } catch {
                    // ignore token revoke errors if already expired
                }
            }
            this.clearSession();
        },
    },
});

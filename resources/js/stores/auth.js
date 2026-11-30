import { defineStore } from 'pinia';
import api from '../services/api';

export const useAuthStore = defineStore('auth', {
    state: () => ({
        user: JSON.parse(localStorage.getItem('stepora_user') || 'null'),
        token: localStorage.getItem('stepora_token') || null,
        loading: false,
    }),
    getters: {
        isAuthenticated: (state) => !!state.token,
    },
    actions: {
        async login({ email, password }) {
            this.loading = true;
            try {
                const response = await api.post('/auth/login', { email, password });
                const token = response.data?.token || response.data?.access_token;
                const user = response.data?.user || { email, username: email.split('@')[0] };
                this.setSession(token, user);
                return { success: true, user };
            } catch (error) {
                // Frontend-first fallback while backend endpoints are not yet implemented (404)
                if (error.response?.status === 404 || !error.response) {
                    const isAdmin = email.toLowerCase().trim() === 'admin@stepora.id';
                    const demoUser = {
                        email,
                        username: email.split('@')[0],
                        role: isAdmin ? 'admin' : 'user',
                    };
                    this.setSession('dev_preview_token', demoUser);
                    return { success: true, preview: true, user: demoUser };
                }
                throw error;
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
                const user = response.data?.user || { email, username, phone };
                if (token) {
                    this.setSession(token, user);
                }
                return { success: true, user };
            } catch (error) {
                // Frontend-first fallback while backend endpoints are not yet implemented (404)
                if (error.response?.status === 404 || !error.response) {
                    const isAdmin = email.toLowerCase().trim() === 'admin@stepora.id';
                    const demoUser = {
                        email,
                        username,
                        phone,
                        role: isAdmin ? 'admin' : 'user',
                    };
                    this.setSession('dev_preview_token', demoUser);
                    return { success: true, preview: true, user: demoUser };
                }
                throw error;
            } finally {
                this.loading = false;
            }
        },
        async fetchUser() {
            if (!this.token || this.token === 'dev_preview_token') {
                return;
            }
            try {
                this.loading = true;
                const response = await api.get('/user');
                this.user = response.data;
                localStorage.setItem('stepora_user', JSON.stringify(this.user));
            } catch {
                this.logout();
            } finally {
                this.loading = false;
            }
        },
        setSession(token, user) {
            this.token = token;
            this.user = user;
            localStorage.setItem('stepora_token', token);
            localStorage.setItem('stepora_user', JSON.stringify(user));
        },
        setToken(token) {
            this.token = token;
            localStorage.setItem('stepora_token', token);
        },
        logout() {
            this.user = null;
            this.token = null;
            localStorage.removeItem('stepora_token');
            localStorage.removeItem('stepora_user');
        },
    },
});

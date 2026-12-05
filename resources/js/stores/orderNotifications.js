import { defineStore } from 'pinia';
import api from '../services/api';

let pollTimer = null;
let focusHandler = null;
let visibilityHandler = null;

export const useOrderNotificationsStore = defineStore('orderNotifications', {
    state: () => ({
        unreadCount: 0,
        loading: false,
        lastFetchedAt: 0,
    }),
    actions: {
        async fetchUnreadCount(force = false) {
            const token = localStorage.getItem('stepora_token');
            if (!token || token === 'dev_preview_token') {
                this.clear();
                return;
            }
            if (this.loading) {
                return;
            }
            const now = Date.now();
            if (!force && now - this.lastFetchedAt < 4000) {
                return;
            }
            this.loading = true;
            try {
                const response = await api.get('/orders');
                this.unreadCount = Number(response.data?.unread_count || 0);
                this.lastFetchedAt = Date.now();
            } catch {
                // keep existing count on transient error
            } finally {
                this.loading = false;
            }
        },
        startRealtimeSync() {
            this.stopRealtimeSync();

            const syncIfVisible = () => {
                if (typeof document !== 'undefined' && document.visibilityState === 'visible') {
                    this.fetchUnreadCount();
                }
            };

            focusHandler = () => syncIfVisible();
            visibilityHandler = () => syncIfVisible();

            if (typeof window !== 'undefined') {
                window.addEventListener('focus', focusHandler);
            }
            if (typeof document !== 'undefined') {
                document.addEventListener('visibilitychange', visibilityHandler);
            }

            pollTimer = setInterval(() => {
                syncIfVisible();
            }, 30000);
        },
        stopRealtimeSync() {
            if (pollTimer) {
                clearInterval(pollTimer);
                pollTimer = null;
            }
            if (focusHandler && typeof window !== 'undefined') {
                window.removeEventListener('focus', focusHandler);
                focusHandler = null;
            }
            if (visibilityHandler && typeof document !== 'undefined') {
                document.removeEventListener('visibilitychange', visibilityHandler);
                visibilityHandler = null;
            }
        },
        setUnreadCount(count) {
            this.unreadCount = Math.max(0, Number(count) || 0);
        },
        clear() {
            this.stopRealtimeSync();
            this.unreadCount = 0;
            this.lastFetchedAt = 0;
        },
    },
});

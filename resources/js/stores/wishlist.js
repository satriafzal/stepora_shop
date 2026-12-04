import { defineStore } from 'pinia';
import api from '../services/api';

export const useWishlistStore = defineStore('wishlist', {
    state: () => ({
        ids: [],
        items: [],
        loading: false,
    }),
    getters: {
        count: (state) => state.ids.length,
        has: (state) => (id) => state.ids.includes(Number(id)),
    },
    actions: {
        async fetchWishlist() {
            const token = localStorage.getItem('stepora_token');
            if (!token || token === 'dev_preview_token') {
                this.clear();
                return;
            }
            this.loading = true;
            try {
                const response = await api.get('/wishlist');
                this.ids = (response.data?.product_ids || []).map((id) => Number(id));
                this.items = response.data?.items || [];
            } catch {
                // keep existing state on transient error
            } finally {
                this.loading = false;
            }
        },
        async toggle(rawId) {
            const id = Number(rawId);
            const idx = this.ids.indexOf(id);
            const wasWishlisted = idx > -1;

            // Optimistic UI update
            if (wasWishlisted) {
                this.ids.splice(idx, 1);
            } else {
                this.ids.push(id);
            }

            try {
                if (wasWishlisted) {
                    await api.delete(`/wishlist/${id}`);
                    return false;
                }
                await api.post('/wishlist', { product_id: id });
                return true;
            } catch (err) {
                // Revert optimistic state on failure
                if (wasWishlisted) {
                    if (!this.ids.includes(id)) {
                        this.ids.push(id);
                    }
                } else {
                    const revertIdx = this.ids.indexOf(id);
                    if (revertIdx > -1) {
                        this.ids.splice(revertIdx, 1);
                    }
                }
                throw err;
            }
        },
        clear() {
            this.ids = [];
            this.items = [];
        },
    },
});

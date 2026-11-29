import { defineStore } from 'pinia';

function loadWishlist() {
    try {
        const raw = JSON.parse(localStorage.getItem('stepora_wishlist') || '[]');
        return Array.isArray(raw) ? raw : [];
    } catch {
        return [];
    }
}

export const useWishlistStore = defineStore('wishlist', {
    state: () => ({
        ids: loadWishlist(),
    }),
    getters: {
        count: (state) => state.ids.length,
        has: (state) => (id) => state.ids.includes(id),
    },
    actions: {
        toggle(id) {
            const idx = this.ids.indexOf(id);
            let added = false;
            if (idx > -1) {
                this.ids.splice(idx, 1);
            } else {
                this.ids.push(id);
                added = true;
            }
            localStorage.setItem('stepora_wishlist', JSON.stringify(this.ids));
            return added;
        },
    },
});

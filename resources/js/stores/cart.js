import { defineStore } from 'pinia';
import api from '../services/api';

const DEFAULT_FALLBACK_IMAGE =
    'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=700&q=80';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: [],
        loading: false,
    }),
    getters: {
        totalCount: (state) =>
            state.items.reduce((acc, item) => acc + (item.quantity || 1), 0),
        selectedItems: (state) =>
            state.items.filter((item) => item.selected !== false),
        selectedCount: (state) =>
            state.items
                .filter((item) => item.selected !== false)
                .reduce((acc, item) => acc + (item.quantity || 1), 0),
        subtotal: (state) =>
            state.items
                .filter((item) => item.selected !== false)
                .reduce((acc, item) => acc + item.price * (item.quantity || 1), 0),
        allSelected: (state) =>
            state.items.length > 0 && state.items.every((item) => item.selected !== false),
    },
    actions: {
        applyServerItems(serverItems) {
            const previousSelection = new Map(
                this.items.map((item) => [item.cart_item_id || `${item.id}-${item.size}-${item.color}`, item.selected !== false])
            );

            this.items = (serverItems || []).map((item) => {
                const key = item.cart_item_id || `${item.id}-${item.size}-${item.color}`;
                return {
                    ...item,
                    selected: previousSelection.has(key) ? previousSelection.get(key) : true,
                    maxStock: item.maxStock ?? 10,
                    image: item.image || DEFAULT_FALLBACK_IMAGE,
                };
            });
        },
        async fetchCart() {
            const token = localStorage.getItem('stepora_token');
            if (!token || token === 'dev_preview_token') {
                this.resetLocal();
                return;
            }
            this.loading = true;
            try {
                const response = await api.get('/cart');
                this.applyServerItems(response.data?.items || []);
            } catch {
                // ignore transient fetch errors
            } finally {
                this.loading = false;
            }
        },
        async addItem(product, size, color, quantity = 1, productVariantId = null) {
            try {
                const response = await api.post('/cart', {
                    product_variant_id: productVariantId || product.product_variant_id || null,
                    product_id: product.id,
                    size: size ?? null,
                    color: product.raw_color || color || null,
                    type_variant: product.type_variant || null,
                    quantity: quantity || 1,
                });
                this.applyServerItems(response.data?.items || []);
                return { ok: true, message: response.data?.message || 'Ditambahkan ke keranjang.' };
            } catch (err) {
                const message =
                    err.response?.data?.message || 'Gagal menambahkan produk ke keranjang.';
                return { ok: false, message };
            }
        },
        toggleSelect(index) {
            if (!this.items[index]) {
                return;
            }
            this.items[index].selected = !this.items[index].selected;
        },
        toggleSelectAll(checked) {
            this.items.forEach((item) => {
                item.selected = checked;
            });
        },
        async removeItem(index) {
            const item = this.items[index];
            if (!item) {
                return;
            }
            if (item.cart_item_id) {
                const response = await api.delete(`/cart/${item.cart_item_id}`);
                this.applyServerItems(response.data?.items || []);
                return;
            }
            this.items.splice(index, 1);
        },
        async removeByKeys(keys) {
            const keySet = new Set(keys);
            const toDelete = this.items.filter((item) =>
                keySet.has(`${item.id}-${item.size}-${item.color}`)
            );
            for (const item of toDelete) {
                if (item.cart_item_id) {
                    try {
                        await api.delete(`/cart/${item.cart_item_id}`);
                    } catch {
                        // continue cleaning other items
                    }
                }
            }
            await this.fetchCart();
        },
        async removeSelected() {
            const toDelete = this.items.filter((item) => item.selected !== false);
            for (const item of toDelete) {
                if (item.cart_item_id) {
                    try {
                        await api.delete(`/cart/${item.cart_item_id}`);
                    } catch {
                        // continue cleaning
                    }
                }
            }
            await this.fetchCart();
        },
        async updateQuantity(index, quantity) {
            const item = this.items[index];
            if (!item) {
                return { ok: false, message: 'Item tidak ditemukan.' };
            }
            if (quantity <= 0) {
                await this.removeItem(index);
                return { ok: true };
            }

            try {
                const response = await api.patch(`/cart/${item.cart_item_id}`, { quantity });
                this.applyServerItems(response.data?.items || []);
                return { ok: true };
            } catch (err) {
                const message =
                    err.response?.data?.message || 'Jumlah melebihi stok yang tersedia.';
                return { ok: false, message };
            }
        },
        async clearCart() {
            try {
                await api.delete('/cart');
            } catch {
                // ignore if already empty
            }
            this.items = [];
        },
        resetLocal() {
            this.items = [];
        },
    },
});

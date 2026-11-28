import { defineStore } from 'pinia';

const DEFAULT_FALLBACK_IMAGE =
    'https://images.unsplash.com/photo-1525966222134-fcfa99b8ae77?auto=format&fit=crop&w=700&q=80';

function loadInitialCart() {
    try {
        const raw = JSON.parse(localStorage.getItem('stepora_cart') || '[]');
        if (!Array.isArray(raw)) {
            return [];
        }
        return raw.map((item) => ({
            ...item,
            selected: item.selected !== false,
            maxStock: item.maxStock || 10,
            image: item.image || DEFAULT_FALLBACK_IMAGE,
        }));
    } catch {
        return [];
    }
}

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: loadInitialCart(),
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
        addItem(product, size, color) {
            const existing = this.items.find(
                (i) => i.id === product.id && i.size === size && i.color === color
            );
            const maxAllowed = product.maxStock || existing?.maxStock || 10;

            if (existing) {
                if (existing.quantity < maxAllowed) {
                    existing.quantity += 1;
                }
                existing.selected = true;
                if (product.image) {
                    existing.image = product.image;
                }
            } else {
                this.items.push({
                    ...product,
                    size: size || 42,
                    color: color || 'Warm White',
                    quantity: 1,
                    selected: true,
                    maxStock: maxAllowed,
                    image: product.image || DEFAULT_FALLBACK_IMAGE,
                });
            }
            this.persist();
        },
        toggleSelect(index) {
            if (!this.items[index]) {
                return;
            }
            this.items[index].selected = !this.items[index].selected;
            this.persist();
        },
        toggleSelectAll(checked) {
            this.items.forEach((item) => {
                item.selected = checked;
            });
            this.persist();
        },
        removeItem(index) {
            this.items.splice(index, 1);
            this.persist();
        },
        removeByKeys(keys) {
            const keySet = new Set(keys);
            this.items = this.items.filter(
                (item) => !keySet.has(`${item.id}-${item.size}-${item.color}`)
            );
            this.persist();
        },
        removeSelected() {
            this.items = this.items.filter((item) => item.selected === false);
            this.persist();
        },
        updateQuantity(index, quantity) {
            const item = this.items[index];
            if (!item) {
                return;
            }
            const maxAllowed = item.maxStock || 10;
            if (quantity <= 0) {
                this.removeItem(index);
            } else {
                item.quantity = Math.min(quantity, maxAllowed);
                this.persist();
            }
        },
        clearCart() {
            this.items = [];
            this.persist();
        },
        persist() {
            localStorage.setItem('stepora_cart', JSON.stringify(this.items));
        },
    },
});

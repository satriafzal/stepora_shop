import { defineStore } from 'pinia';

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: JSON.parse(localStorage.getItem('stepora_cart') || '[]'),
    }),
    getters: {
        totalCount: (state) => state.items.reduce((acc, item) => acc + (item.quantity || 1), 0),
        subtotal: (state) => state.items.reduce((acc, item) => acc + item.price * (item.quantity || 1), 0),
    },
    actions: {
        addItem(product, size, color) {
            const existing = this.items.find(
                (i) => i.id === product.id && i.size === size && i.color === color
            );
            if (existing) {
                existing.quantity += 1;
            } else {
                this.items.push({
                    ...product,
                    size,
                    color,
                    quantity: 1,
                });
            }
            this.persist();
        },
        removeItem(index) {
            this.items.splice(index, 1);
            this.persist();
        },
        updateQuantity(index, quantity) {
            if (quantity <= 0) {
                this.removeItem(index);
            } else {
                this.items[index].quantity = quantity;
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

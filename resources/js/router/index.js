import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';
import ProductsView from '../views/ProductsView.vue';
import ProductDetailView from '../views/ProductDetailView.vue';
import BrandsView from '../views/BrandsView.vue';
import CartView from '../views/CartView.vue';
import CheckoutView from '../views/CheckoutView.vue';
import OrdersView from '../views/OrdersView.vue';
import OrderDetailView from '../views/OrderDetailView.vue';
import VirtualAccountView from '../views/VirtualAccountView.vue';
import PaymentSuccessView from '../views/PaymentSuccessView.vue';
import ProfileView from '../views/ProfileView.vue';
import LoginView from '../views/LoginView.vue';
import RegisterView from '../views/RegisterView.vue';
import NotFoundView from '../views/NotFoundView.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView,
    },
    {
        path: '/products',
        name: 'products',
        component: ProductsView,
    },
    {
        path: '/products/:slug',
        name: 'product-detail',
        component: ProductDetailView,
    },
    {
        path: '/brands',
        name: 'brands',
        component: BrandsView,
    },
    {
        path: '/cart',
        name: 'cart',
        component: CartView,
    },
    {
        path: '/checkout',
        name: 'checkout',
        component: CheckoutView,
    },
    {
        path: '/orders',
        name: 'orders',
        component: OrdersView,
    },
    {
        path: '/orders/:code',
        name: 'order-detail',
        component: OrderDetailView,
    },
    {
        path: '/payment/va/:code',
        name: 'payment-va',
        component: VirtualAccountView,
    },
    {
        path: '/payment/success/:code',
        name: 'payment-success',
        component: PaymentSuccessView,
    },
    {
        path: '/profile',
        name: 'profile',
        component: ProfileView,
    },
    {
        path: '/login',
        name: 'login',
        component: LoginView,
        meta: { hideNavbar: true },
    },
    {
        path: '/register',
        name: 'register',
        component: RegisterView,
        meta: { hideNavbar: true },
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: NotFoundView,
    },
];

const router = createRouter({
    history: createWebHistory(),
    routes,
    scrollBehavior() {
        return { top: 0 };
    },
});

export default router;

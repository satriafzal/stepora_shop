import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';

const routes = [
    {
        path: '/',
        name: 'home',
        component: HomeView,
    },
    {
        path: '/products',
        name: 'products',
        component: () => import('../views/ProductsView.vue'),
    },
    {
        path: '/products/:slug',
        name: 'product-detail',
        component: () => import('../views/ProductDetailView.vue'),
    },
    {
        path: '/brands',
        name: 'brands',
        component: () => import('../views/BrandsView.vue'),
    },
    {
        path: '/cart',
        name: 'cart',
        component: () => import('../views/CartView.vue'),
    },
    {
        path: '/checkout',
        name: 'checkout',
        component: () => import('../views/CheckoutView.vue'),
    },
    {
        path: '/orders',
        name: 'orders',
        component: () => import('../views/OrdersView.vue'),
    },
    {
        path: '/orders/:code',
        name: 'order-detail',
        component: () => import('../views/OrderDetailView.vue'),
    },
    {
        path: '/payment/va/:code',
        name: 'payment-va',
        component: () => import('../views/VirtualAccountView.vue'),
    },
    {
        path: '/payment/success/:code',
        name: 'payment-success',
        component: () => import('../views/PaymentSuccessView.vue'),
    },
    {
        path: '/profile',
        name: 'profile',
        component: () => import('../views/ProfileView.vue'),
    },
    {
        path: '/login',
        name: 'login',
        component: () => import('../views/LoginView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/register',
        name: 'register',
        component: () => import('../views/RegisterView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin',
        name: 'admin-dashboard',
        component: () => import('../views/admin/AdminDashboardView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/products',
        name: 'admin-products',
        component: () => import('../views/admin/AdminProductsView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/brands',
        name: 'admin-brands',
        component: () => import('../views/admin/AdminBrandsCategoriesView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/orders',
        name: 'admin-orders',
        component: () => import('../views/admin/AdminOrdersView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/vouchers',
        name: 'admin-vouchers',
        component: () => import('../views/admin/AdminVouchersView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/banners',
        name: 'admin-banners',
        component: () => import('../views/admin/AdminBannersView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/users',
        name: 'admin-users',
        component: () => import('../views/admin/AdminUsersView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/reviews',
        name: 'admin-reviews',
        component: () => import('../views/admin/AdminReviewsView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/reports',
        name: 'admin-reports',
        component: () => import('../views/admin/AdminReportsView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/admin/profile',
        name: 'admin-profile',
        component: () => import('../views/admin/AdminProfileView.vue'),
        meta: { hideNavbar: true },
    },
    {
        path: '/:pathMatch(.*)*',
        name: 'not-found',
        component: () => import('../views/NotFoundView.vue'),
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

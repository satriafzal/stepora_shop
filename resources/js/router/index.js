import { createRouter, createWebHistory } from 'vue-router';
import HomeView from '../views/HomeView.vue';

const routes = [
    // Guest-Only Public Landing & Auth Routes
    {
        path: '/',
        name: 'home',
        component: HomeView,
        meta: { guestOnly: true },
    },
    {
        path: '/login',
        name: 'login',
        component: () => import('../views/LoginView.vue'),
        meta: { hideNavbar: true, guestOnly: true },
    },
    {
        path: '/register',
        name: 'register',
        component: () => import('../views/RegisterView.vue'),
        meta: { hideNavbar: true, guestOnly: true },
    },
    {
        path: '/forgot-password',
        name: 'forgot-password',
        component: () => import('../views/ForgotPasswordView.vue'),
        meta: { hideNavbar: true, guestOnly: true },
    },

    // Customer-Only Storefront & Transactional Routes (role === 'user')
    {
        path: '/products',
        name: 'products',
        component: () => import('../views/ProductsView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/products/:slug',
        name: 'product-detail',
        component: () => import('../views/ProductDetailView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/brands',
        name: 'brands',
        component: () => import('../views/BrandsView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/cart',
        name: 'cart',
        component: () => import('../views/CartView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/checkout',
        name: 'checkout',
        component: () => import('../views/CheckoutView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/orders',
        name: 'orders',
        component: () => import('../views/OrdersView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/orders/:code',
        name: 'order-detail',
        component: () => import('../views/OrderDetailView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/payment/va/:code',
        name: 'payment-va',
        component: () => import('../views/VirtualAccountView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/payment/success/:code',
        name: 'payment-success',
        component: () => import('../views/PaymentSuccessView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },
    {
        path: '/profile',
        name: 'profile',
        component: () => import('../views/ProfileView.vue'),
        meta: { requiresAuth: true, allowedRoles: ['user'] },
    },

    // Admin-Only Dashboard Routes (role === 'admin')
    {
        path: '/admin',
        name: 'admin-dashboard',
        component: () => import('../views/admin/AdminDashboardView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/products',
        name: 'admin-products',
        component: () => import('../views/admin/AdminProductsView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/brands',
        name: 'admin-brands',
        component: () => import('../views/admin/AdminBrandsCategoriesView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/orders',
        name: 'admin-orders',
        component: () => import('../views/admin/AdminOrdersView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/vouchers',
        name: 'admin-vouchers',
        component: () => import('../views/admin/AdminVouchersView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/banners',
        name: 'admin-banners',
        component: () => import('../views/admin/AdminBannersView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/users',
        name: 'admin-users',
        component: () => import('../views/admin/AdminUsersView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/reviews',
        name: 'admin-reviews',
        component: () => import('../views/admin/AdminReviewsView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/reports',
        name: 'admin-reports',
        component: () => import('../views/admin/AdminReportsView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
    },
    {
        path: '/admin/profile',
        name: 'admin-profile',
        component: () => import('../views/admin/AdminProfileView.vue'),
        meta: { hideNavbar: true, requiresAuth: true, allowedRoles: ['admin'] },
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

function getDefaultHomeByRole(role) {
    return role === 'admin' ? '/admin' : '/products';
}

router.beforeEach((to) => {
    const token = localStorage.getItem('stepora_token');
    const hasValidToken = Boolean(token && token !== 'dev_preview_token');

    let user = null;
    if (hasValidToken) {
        try {
            user = JSON.parse(localStorage.getItem('stepora_user') || 'null');
        } catch {
            user = null;
        }
    } else if (token === 'dev_preview_token') {
        localStorage.removeItem('stepora_token');
        localStorage.removeItem('stepora_user');
    }

    const isAuthenticated = hasValidToken && Boolean(user);
    const userRole = user?.role || 'user';

    // 1. Block Guest from all protected routes (/products, /cart, /admin, etc.)
    if (to.meta.requiresAuth && !isAuthenticated) {
        return {
            path: '/login',
            query: { redirect: to.fullPath },
        };
    }

    // 2. Block Logged-in Users from returning to Guest-only pages (/, /login, /register)
    if (to.meta.guestOnly && isAuthenticated) {
        return { path: getDefaultHomeByRole(userRole) };
    }

    // 3. Enforce Role-Based Access Control (Customer vs Admin)
    if (
        isAuthenticated &&
        Array.isArray(to.meta.allowedRoles) &&
        !to.meta.allowedRoles.includes(userRole)
    ) {
        return { path: getDefaultHomeByRole(userRole) };
    }

    return true;
});

export default router;

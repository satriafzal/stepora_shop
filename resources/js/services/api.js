import axios from 'axios';

const api = axios.create({
    baseURL: '/api',
    headers: {
        'Accept': 'application/json',
        'Content-Type': 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
    withCredentials: true,
});

api.interceptors.request.use((config) => {
    const token = localStorage.getItem('stepora_token');
    if (token && token !== 'dev_preview_token') {
        config.headers.Authorization = `Bearer ${token}`;
    }
    return config;
});

api.interceptors.response.use(
    (response) => response,
    (error) => {
        const status = error.response?.status;
        const reqUrl = error.config?.url || '';
        const isAuthAttempt = reqUrl.includes('/auth/login') || reqUrl.includes('/auth/register');

        if (status === 401 && !isAuthAttempt) {
            localStorage.removeItem('stepora_token');
            localStorage.removeItem('stepora_user');
        }

        return Promise.reject(error);
    }
);

export default api;

import { ref, computed, onBeforeUnmount } from 'vue';

/**
 * Live countdown towards an ISO deadline.
 *
 * @param {() => string|null} getExpiresAt Returns the ISO deadline, or null when there is no active deadline.
 */
export function useCountdown(getExpiresAt) {
    const now = ref(Date.now());

    const timerId = setInterval(() => {
        now.value = Date.now();
    }, 1000);

    onBeforeUnmount(() => {
        clearInterval(timerId);
    });

    const hasDeadline = computed(() => Boolean(getExpiresAt()));

    const remainingSeconds = computed(() => {
        const expiresAt = getExpiresAt();
        if (!expiresAt) {
            return 0;
        }
        return Math.max(0, Math.floor((new Date(expiresAt).getTime() - now.value) / 1000));
    });

    const isExpired = computed(() => hasDeadline.value && remainingSeconds.value <= 0);

    const formatted = computed(() => {
        const minutes = Math.floor(remainingSeconds.value / 60);
        const seconds = remainingSeconds.value % 60;
        return `${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
    });

    return { remainingSeconds, isExpired, formatted, hasDeadline };
}

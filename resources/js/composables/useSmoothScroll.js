import { onMounted, onBeforeUnmount, shallowRef } from 'vue';
import Lenis from 'lenis';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const lenisInstance = shallowRef(null);

export function useSmoothScroll() {
    let tickerCallback = null;

    function initLenis() {
        if (lenisInstance.value) {
            return lenisInstance.value;
        }

        const lenis = new Lenis({
            duration: 1.15,
            easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
            orientation: 'vertical',
            gestureOrientation: 'vertical',
            smoothWheel: true,
            wheelMultiplier: 1,
            touchMultiplier: 1.5,
        });

        lenisInstance.value = lenis;

        // Synchronize Lenis scroll events with GSAP ScrollTrigger
        lenis.on('scroll', ScrollTrigger.update);

        tickerCallback = (time) => {
            lenis.raf(time * 1000);
        };

        gsap.ticker.add(tickerCallback);
        gsap.ticker.lagSmoothing(0);

        return lenis;
    }

    function destroyLenis() {
        if (tickerCallback) {
            gsap.ticker.remove(tickerCallback);
            tickerCallback = null;
        }
        if (lenisInstance.value) {
            lenisInstance.value.destroy();
            lenisInstance.value = null;
        }
    }

    function scrollToTop(immediate = false) {
        if (lenisInstance.value) {
            lenisInstance.value.scrollTo(0, { immediate });
        } else {
            window.scrollTo({ top: 0, behavior: immediate ? 'auto' : 'smooth' });
        }
    }

    onMounted(() => {
        initLenis();
    });

    onBeforeUnmount(() => {
        destroyLenis();
    });

    return {
        lenis: lenisInstance,
        scrollToTop,
    };
}

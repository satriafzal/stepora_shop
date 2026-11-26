<template>
  <component :is="tag" ref="containerRef" :class="wrapperClass">
    <template v-for="(line, lineIdx) in lines" :key="lineIdx">
      <template v-for="(word, wordIdx) in line" :key="`${lineIdx}-${wordIdx}`">
        <span class="inline-block overflow-hidden align-bottom pb-[0.12em] -mb-[0.12em]">
          <span class="gsap-word-inner inline-block will-change-transform">
            {{ word }}
          </span>
        </span>
        <span v-if="wordIdx < line.length - 1" class="inline-block">&nbsp;</span>
      </template>
      <br v-if="lineIdx < lines.length - 1" />
    </template>
  </component>
</template>

<script setup>
import { computed, onMounted, onBeforeUnmount, ref, watch, nextTick } from 'vue';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

const props = defineProps({
  text: {
    type: String,
    required: true,
  },
  tag: {
    type: String,
    default: 'div',
  },
  wrapperClass: {
    type: String,
    default: '',
  },
  stagger: {
    type: Number,
    default: 0.048,
  },
  duration: {
    type: Number,
    default: 0.78,
  },
  delay: {
    type: Number,
    default: 0,
  },
  start: {
    type: String,
    default: 'top 88%',
  },
  once: {
    type: Boolean,
    default: true,
  },
  immediate: {
    type: Boolean,
    default: false,
  },
});

const containerRef = ref(null);
let gsapCtx = null;

const lines = computed(() => {
  return props.text
    .split('\n')
    .map((line) => line.trim().split(/\s+/).filter(Boolean));
});

function initAnimation() {
  if (gsapCtx) {
    gsapCtx.revert();
  }
  if (!containerRef.value) {
    return;
  }

  gsapCtx = gsap.context(() => {
    const words = containerRef.value.querySelectorAll('.gsap-word-inner');
    if (!words.length) {
      return;
    }

    gsap.set(words, {
      yPercent: 115,
      opacity: 0,
      rotateZ: 1.5,
      transformOrigin: '0% 100%',
    });

    if (props.immediate) {
      gsap.to(words, {
        yPercent: 0,
        opacity: 1,
        rotateZ: 0,
        duration: props.duration,
        stagger: props.stagger,
        delay: props.delay,
        ease: 'power3.out',
      });
    } else {
      gsap.to(words, {
        yPercent: 0,
        opacity: 1,
        rotateZ: 0,
        duration: props.duration,
        stagger: props.stagger,
        delay: props.delay,
        ease: 'power3.out',
        scrollTrigger: {
          trigger: containerRef.value,
          start: props.start,
          toggleActions: props.once ? 'play none none none' : 'play none none reverse',
        },
      });
    }
  }, containerRef.value);
}

onMounted(() => {
  nextTick(() => {
    initAnimation();
  });
});

watch(
  () => props.text,
  () => {
    nextTick(() => {
      initAnimation();
    });
  }
);

onBeforeUnmount(() => {
  if (gsapCtx) {
    gsapCtx.revert();
  }
});
</script>

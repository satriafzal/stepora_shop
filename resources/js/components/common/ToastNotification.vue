<template>
  <Teleport to="body">
    <div class="fixed top-6 inset-x-0 z-[80] flex justify-center px-4 pointer-events-none">
      <Transition
        enter-active-class="transition-all duration-300 ease-out"
        enter-from-class="opacity-0 -translate-y-4 scale-95"
        enter-to-class="opacity-100 translate-y-0 scale-100"
        leave-active-class="transition-all duration-200 ease-in"
        leave-from-class="opacity-100 translate-y-0 scale-100"
        leave-to-class="opacity-0 -translate-y-3 scale-95"
      >
        <div
          v-if="message"
          role="status"
          aria-live="polite"
          class="pointer-events-auto flex items-center gap-2.5 bg-[#212121] text-white px-5 py-3 rounded-full shadow-xl border border-white/10 text-xs font-medium max-w-md"
        >
          <CircleCheck class="w-4 h-4 text-emerald-400 shrink-0" />
          <span class="leading-snug">{{ message }}</span>
        </div>
      </Transition>
    </div>
  </Teleport>
</template>

<script setup>
import { CircleCheck } from '../../icons';

defineProps({
  message: {
    type: String,
    default: '',
  },
});
</script>

<template>
  <div class="max-w-[1600px] mx-auto pb-4">
    <!-- 1. Split Editorial Hero Banner -->
    <HeroSplitSection id="featured" class="scroll-mt-20" />

    <!-- 2. Floating Promo Pill + 4-Column Category Showcase -->
    <CategoryShowcaseGrid id="categories" class="scroll-mt-20" />

    <!-- 3. The Stepora Standard & The Vault Curation -->
    <BrandVaultSection id="vault" class="scroll-mt-20" />

    <!-- 4. 3-Column Editorial Promo Cards + 3 Value Pillars -->
    <EditorialPromoGrid id="editorial" class="scroll-mt-20" />
  </div>
</template>

<script setup>
import HeroSplitSection from '../components/home/HeroSplitSection.vue';
import CategoryShowcaseGrid from '../components/home/CategoryShowcaseGrid.vue';
import BrandVaultSection from '../components/home/BrandVaultSection.vue';
import EditorialPromoGrid from '../components/home/EditorialPromoGrid.vue';
</script>

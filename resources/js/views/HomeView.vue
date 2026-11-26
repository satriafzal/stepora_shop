<template>
  <div class="max-w-[1600px] mx-auto pb-4">
    <!-- 1. Split Editorial Hero Banner -->
    <HeroSplitSection />

    <!-- 2. Floating Promo Pill + 4-Column Category Showcase -->
    <CategoryShowcaseGrid />

    <!-- 3. Best Sellers Horizontal Carousel with Color Variants & Quick-Add -->
    <BestSellersCarousel />

    <!-- 4. 3-Column Editorial Promo Cards + 3 Value Pillars -->
    <EditorialPromoGrid />
  </div>
</template>

<script setup>
import HeroSplitSection from '../components/home/HeroSplitSection.vue';
import CategoryShowcaseGrid from '../components/home/CategoryShowcaseGrid.vue';
import BestSellersCarousel from '../components/home/BestSellersCarousel.vue';
import EditorialPromoGrid from '../components/home/EditorialPromoGrid.vue';
</script>

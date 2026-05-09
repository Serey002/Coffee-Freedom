<script setup>
import { onMounted } from 'vue'
import ProductCard from '../../components/ProductCard.vue'
import { useCatalogStore } from '../../stores/catalog'

const catalog = useCatalogStore()

onMounted(async () => {
  await catalog.fetchProducts({ per_page: 4 })
})
</script>

<template>
  <section class="hero">
    <div>
      <span class="eyebrow">Fresh beans, brewed freedom</span>
      <h1>Coffee Freedom</h1>
      <p>Shop beans, espresso drinks, cold coffee, brewers, and accessories from a clean modern coffee marketplace.</p>
      <div class="hero-actions">
        <RouterLink to="/products" class="button">Shop coffee</RouterLink>
        <RouterLink to="/register" class="button ghost">Create account</RouterLink>
      </div>
    </div>
  </section>

  <section class="band">
    <div class="section-title">
      <h2>Featured coffee picks</h2>
      <p>Warm cafe essentials, stocked and ready for your next cup.</p>
    </div>
    <div class="grid">
      <ProductCard v-for="product in catalog.products" :key="product.id" :product="product" />
    </div>
  </section>

  <section class="band alt">
    <div class="stats">
      <div class="stat"><strong>5</strong><span>coffee categories</span></div>
      <div class="stat"><strong>24h</strong><span>order preparation workflow</span></div>
      <div class="stat"><strong>Admin</strong><span>catalog and order management</span></div>
    </div>
  </section>
</template>

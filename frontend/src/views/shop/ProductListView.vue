<script setup>
import { onMounted, reactive } from 'vue'
import ProductCard from '../../components/ProductCard.vue'
import { useCatalogStore } from '../../stores/catalog'

const catalog = useCatalogStore()
const filters = reactive({
  search: '',
  category_id: '',
})

async function load() {
  await catalog.fetchProducts({
    search: filters.search || undefined,
    category_id: filters.category_id || undefined,
  })
}

onMounted(async () => {
  await Promise.all([catalog.fetchCategories(), load()])
})
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Shop coffee</h1>
      <p>Browse beans, hot drinks, cold coffee, brewing equipment, and accessories.</p>
    </div>

    <form class="filters" @submit.prevent="load">
      <label class="field">
        Search
        <input v-model="filters.search" type="search" placeholder="Espresso, grinder, cold brew" />
      </label>
      <label class="field">
        Category
        <select v-model="filters.category_id" @change="load">
          <option value="">All categories</option>
          <option v-for="category in catalog.categories" :key="category.id" :value="category.id">
            {{ category.name }}
          </option>
        </select>
      </label>
      <button class="button" type="submit">Search</button>
    </form>

    <p v-if="catalog.loading" class="notice">Loading products...</p>
    <div v-else class="grid">
      <ProductCard v-for="product in catalog.products" :key="product.id" :product="product" />
    </div>
  </section>
</template>

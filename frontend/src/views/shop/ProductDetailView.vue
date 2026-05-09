<script setup>
import { computed, onMounted, ref } from 'vue'
import { useRoute, useRouter } from 'vue-router'
import { useAuthStore } from '../../stores/auth'
import { useCartStore } from '../../stores/cart'
import { useCatalogStore } from '../../stores/catalog'

const route = useRoute()
const router = useRouter()
const auth = useAuthStore()
const cart = useCartStore()
const catalog = useCatalogStore()
const quantity = ref(1)
const image = computed(() => catalog.product?.image_url || 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?auto=format&fit=crop&w=1400&q=85')

async function addToCart() {
  if (!auth.user) {
    router.push({ name: 'login', query: { redirect: route.fullPath } })
    return
  }
  await cart.add(catalog.product.id, quantity.value)
  router.push('/cart')
}

onMounted(() => catalog.fetchProduct(route.params.id))
</script>

<template>
  <section class="page" v-if="catalog.product">
    <div class="split">
      <div class="product-media">
        <img :src="image" :alt="catalog.product.name" />
      </div>
      <aside class="panel">
        <span class="eyebrow">{{ catalog.product.category?.name }}</span>
        <h1>{{ catalog.product.name }}</h1>
        <p>{{ catalog.product.description }}</p>
        <h2>${{ catalog.product.price.toFixed(2) }}</h2>
        <p>{{ catalog.product.stock }} available</p>
        <label class="field">
          Quantity
          <input v-model.number="quantity" class="qty" type="number" min="1" :max="catalog.product.stock" />
        </label>
        <button class="button full" :disabled="catalog.product.stock === 0" @click="addToCart">Add to cart</button>
      </aside>
    </div>
  </section>
</template>

<script setup>
import { computed } from 'vue'
import { useRouter } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import { useCartStore } from '../stores/cart'

const props = defineProps({
  product: {
    type: Object,
    required: true,
  },
})

const fallbackImages = [
  'https://images.unsplash.com/photo-1442512595331-e89e73853f31?auto=format&fit=crop&w=900&q=80',
  'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?auto=format&fit=crop&w=900&q=80',
  'https://images.unsplash.com/photo-1517701604599-bb29b565090c?auto=format&fit=crop&w=900&q=80',
]

const image = computed(() => props.product.image_url || fallbackImages[props.product.id % fallbackImages.length])
const cart = useCartStore()
const auth = useAuthStore()
const router = useRouter()

async function addToCart() {
  if (!auth.user) {
    router.push({ name: 'login', query: { redirect: router.currentRoute.value.fullPath } })
    return
  }
  await cart.add(props.product.id, 1)
}
</script>

<template>
  <article class="product-card">
    <RouterLink :to="`/products/${product.id}`" class="product-media">
      <img :src="image" :alt="product.name" />
    </RouterLink>
    <div class="product-content">
      <span class="eyebrow">{{ product.category?.name || 'Coffee' }}</span>
      <h3>{{ product.name }}</h3>
      <p>{{ product.description }}</p>
      <div class="product-meta">
        <strong>${{ product.price.toFixed(2) }}</strong>
        <span>{{ product.stock }} in stock</span>
      </div>
      <button class="button full" :disabled="product.stock === 0" @click="addToCart">
        {{ product.stock === 0 ? 'Sold out' : 'Add to cart' }}
      </button>
    </div>
  </article>
</template>

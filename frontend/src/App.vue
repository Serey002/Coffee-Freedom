<script setup>
import { onMounted } from 'vue'
import { useAuthStore } from './stores/auth'
import { useCartStore } from './stores/cart'
import AppNavbar from './components/AppNavbar.vue'
import AppFooter from './components/AppFooter.vue'

const auth = useAuthStore()
const cart = useCartStore()

onMounted(async () => {
  if (auth.token) {
    await auth.fetchMe().catch(() => auth.logout())
    if (auth.user) {
      await cart.fetchCart().catch(() => {})
    }
  }
})
</script>

<template>
  <AppNavbar />
  <main>
    <RouterView />
  </main>
  <AppFooter />
</template>

<script setup>
import { onMounted } from 'vue'
import { useCartStore } from '../../stores/cart'

const cart = useCartStore()
onMounted(() => cart.fetchCart())
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Your cart</h1>
      <p>Adjust quantities before checkout.</p>
    </div>
    <div class="split">
      <div class="panel">
        <p v-if="!cart.items.length" class="notice">Your cart is empty.</p>
        <div v-for="item in cart.items" :key="item.id" class="cart-row">
          <div>
            <strong>{{ item.product.name }}</strong>
            <p>${{ item.product.price.toFixed(2) }} each</p>
          </div>
          <input class="qty" type="number" min="1" :value="item.quantity" @change="cart.update(item.id, Number($event.target.value))" />
          <button class="button ghost" @click="cart.remove(item.id)">Remove</button>
        </div>
      </div>
      <aside class="panel">
        <h2>Summary</h2>
        <p>{{ cart.count }} items</p>
        <h2>${{ cart.total.toFixed(2) }}</h2>
        <RouterLink to="/checkout" class="button full">Checkout</RouterLink>
      </aside>
    </div>
  </section>
</template>

<script setup>
import { onMounted, ref } from 'vue'
import http from '../../api/http'

const orders = ref([])

onMounted(async () => {
  const { data } = await http.get('/orders')
  orders.value = data.data
})
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Order history</h1>
      <p>Track previous and current Coffee Freedom orders.</p>
    </div>
    <div class="panel">
      <p v-if="!orders.length" class="notice">No orders yet.</p>
      <div v-for="order in orders" :key="order.id" class="order-row">
        <div>
          <strong>Order #{{ order.id }}</strong>
          <p>{{ order.items.length }} items placed on {{ new Date(order.created_at).toLocaleDateString() }}</p>
        </div>
        <span class="eyebrow">{{ order.status }}</span>
        <strong>${{ order.total_price.toFixed(2) }}</strong>
      </div>
    </div>
  </section>
</template>

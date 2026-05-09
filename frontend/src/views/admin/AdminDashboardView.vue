<script setup>
import { onMounted, ref } from 'vue'
import http from '../../api/http'

const metrics = ref(null)

onMounted(async () => {
  const { data } = await http.get('/admin/dashboard')
  metrics.value = data
})
</script>

<template>
  <section class="page">
    <div class="section-title">
      <h1>Admin dashboard</h1>
      <p>Monitor sales, orders, customers, and stock levels.</p>
    </div>
    <template v-if="metrics">
      <div class="admin-tabs">
        <RouterLink class="button ghost" to="/admin/products">Manage products</RouterLink>
        <RouterLink class="button ghost" to="/admin/orders">Manage orders</RouterLink>
      </div>
      <div class="stats">
        <div class="stat"><strong>${{ Number(metrics.total_sales).toFixed(2) }}</strong><span>Total sales</span></div>
        <div class="stat"><strong>{{ metrics.orders_count }}</strong><span>Orders</span></div>
        <div class="stat"><strong>{{ metrics.customers_count }}</strong><span>Customers</span></div>
        <div class="stat"><strong>{{ metrics.products_count }}</strong><span>Products</span></div>
      </div>
      <div class="split">
        <div class="panel">
          <h2>Recent orders</h2>
          <div v-for="order in metrics.recent_orders" :key="order.id" class="order-row">
            <span>#{{ order.id }} {{ order.customer_name }}</span>
            <span>{{ order.status }}</span>
            <strong>${{ order.total_price.toFixed(2) }}</strong>
          </div>
        </div>
        <aside class="panel">
          <h2>Low stock</h2>
          <p v-for="product in metrics.low_stock" :key="product.id">
            {{ product.name }}: {{ product.stock }}
          </p>
        </aside>
      </div>
    </template>
  </section>
</template>

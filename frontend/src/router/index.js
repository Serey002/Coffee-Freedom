import { createRouter, createWebHistory } from 'vue-router'
import { useAuthStore } from '../stores/auth'
import HomeView from '../views/shop/HomeView.vue'
import ProductListView from '../views/shop/ProductListView.vue'
import ProductDetailView from '../views/shop/ProductDetailView.vue'
import CartView from '../views/shop/CartView.vue'
import CheckoutView from '../views/shop/CheckoutView.vue'
import LoginView from '../views/shop/LoginView.vue'
import RegisterView from '../views/shop/RegisterView.vue'
import OrdersView from '../views/shop/OrdersView.vue'
import ProfileView from '../views/shop/ProfileView.vue'
import AdminDashboardView from '../views/admin/AdminDashboardView.vue'
import AdminProductsView from '../views/admin/AdminProductsView.vue'
import AdminOrdersView from '../views/admin/AdminOrdersView.vue'

const router = createRouter({
  history: createWebHistory(),
  routes: [
    { path: '/', name: 'home', component: HomeView },
    { path: '/products', name: 'products', component: ProductListView },
    { path: '/products/:id', name: 'product-detail', component: ProductDetailView },
    { path: '/cart', name: 'cart', component: CartView, meta: { auth: true } },
    { path: '/checkout', name: 'checkout', component: CheckoutView, meta: { auth: true } },
    { path: '/orders', name: 'orders', component: OrdersView, meta: { auth: true } },
    { path: '/profile', name: 'profile', component: ProfileView, meta: { auth: true } },
    { path: '/login', name: 'login', component: LoginView },
    { path: '/register', name: 'register', component: RegisterView },
    { path: '/admin', name: 'admin', component: AdminDashboardView, meta: { auth: true, admin: true } },
    { path: '/admin/products', name: 'admin-products', component: AdminProductsView, meta: { auth: true, admin: true } },
    { path: '/admin/orders', name: 'admin-orders', component: AdminOrdersView, meta: { auth: true, admin: true } },
  ],
})

router.beforeEach(async (to) => {
  const auth = useAuthStore()

  if (auth.token && !auth.user) {
    await auth.fetchMe().catch(() => auth.logout())
  }

  if (to.meta.auth && !auth.user) {
    return { name: 'login', query: { redirect: to.fullPath } }
  }

  if (to.meta.admin && auth.user?.role !== 'admin') {
    return { name: 'home' }
  }
})

export default router

import { createMemoryHistory, createRouter } from 'vue-router'
import { globalStore } from './userStore.js'

import SecondPage from './views/SecondPage.vue'
import PetPage from './views/PetPage.vue'
import LoginPage from './views/LoginPage.vue'
import RegisterPage from './views/RegisterPage.vue'
import AdminPage from './views/AdminPage.vue'
import UserPage from './views/UserPage.vue'

const routes = [
  { path: '/', name: 'home', component: SecondPage },
  { path: '/pet/:id', name: 'pet', component: PetPage },
  { path: '/login', name: 'login', component: LoginPage },
  { path: '/register', name: 'register', component: RegisterPage },
  { path: '/admin', name: 'admin', component: AdminPage },
  { path: '/user/:id', name: 'user', component: UserPage},
]

export const router = createRouter({
  history: createMemoryHistory(),
  routes,
})

router.beforeEach(async (to, from) => {
  if(globalStore.isLoggedIn && (to.name == 'login' || to.name == 'register')) {
    return '/';
  }
  if(!globalStore.isLoggedIn && to.name != 'login' && to.name != 'register') {
    return '/login';
  }
  if((to.name == 'admin' || to.name == 'user') && globalStore.user.uloga != 'admin') {
    return '/';
  }
})
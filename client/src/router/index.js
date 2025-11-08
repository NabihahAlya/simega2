import { createRouter, createWebHistory } from 'vue-router'
import Bg from '@/components/Background.vue'

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes: [
    {
      path: '/',
      name: 'login',
      component: () => import('../views/login/LoginView.vue'),
      meta: {
        backgroundComponent: 'loginbg',
        showNavbar: false,
      },
    },
    {
      path: '/resetpassword',
      name: 'lupa password',
      component: () => import('../views/login/ForgotPass.vue'),
      meta: {
        backgroundComponent: 'loginbg',
        showNavbar: false,
      },
    },
    {
      path: '/pass',
      name: 'reset',
      component: () => import('../views/login/ResetPass.vue'),
      meta: {
        backgroundComponent: 'loginbg',
        showNavbar: false,
      },
    },
    {
      path: '/verifikasi',
      name: 'verifikasi',
      component: () => import('../views/login/VerifyOTP.vue'),
      meta: {
        backgroundComponent: 'loginbg',
        showNavbar: false,
      },
    },
    {
      path: '/home',
      name: 'home',
      component: () => import('../views/HomeView.vue'),
      meta: {
        bodyClass: 'bg-dashboard',
        showNavbar: true,
      },
    },
    {
      path: '/jadwal',
      name: 'jadwal',
      component: () => import('../views/HomeView.vue'),
      meta: {
        bodyClass: 'bg-dashboard',
        showNavbar: true,
      },
    },
    {
      path: '/kedai',
      name: 'kedai',
      component: () => import('../views/KedaiView.vue'),
      meta: {
        bodyClass: 'bg-dashboard',
        showNavbar: true,
      },
    },
    {
      path: '/pegawai',
      name: 'pegawai',
      component: () => import('../views/HomeView.vue'),
      meta: {
        bodyClass: 'bg-dashboard',
        showNavbar: true,
      },
    },
    {
      path: '/penggajian',
      name: 'penggajian',
      component: () => import('../views/HomeView.vue'),
      meta: {
        bodyClass: 'bg-dashboard',
        showNavbar: true,
      },
    },
  ],
})

export default router

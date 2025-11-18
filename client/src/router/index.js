import { createRouter, createWebHistory } from 'vue-router'
import { BASE_API_URL } from '@/config.js'

const router = createRouter({
  history: createWebHistory('/simega/'),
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
      name: 'forget password',
      component: () => import('../views/login/ForgotPass.vue'),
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
      path: '/pass',
      name: 'reset',
      component: () => import('../views/login/ResetPass.vue'),
      meta: {
        backgroundComponent: 'loginbg',
        showNavbar: false,
      },
    },

    {
      path: '/',
      component: { template: '<router-view />' },
      meta: {
        bodyClass: 'bg-dashboard',
        showNavbar: true,
        requiresAuth: true,
      },
      children: [
        {
          path: 'home',
          name: 'home',
          component: () => import('../views/HomeView.vue'),
        },
        {
          path: 'jadwal',
          name: 'jadwal',
          component: () => import('../views/JadwalView.vue'),
        },
        {
          path: 'kedai',
          name: 'kedai',
          component: () => import('../views/KedaiView.vue'),
        },

        {
          path: 'pegawai',
          name: 'pegawai',
          component: () => import('../views/PegawaiView.vue'),
        },
        {
          path: 'penggajian',
          name: 'penggajian',
          component: () => import('../views/PenggajianView.vue'),
        },
      ],
    },
    {
      path: '/pegawai',
      component: { template: '<router-view />' },
      meta: {
        bodyClass: 'bg-dashboard',
        showNavbar: true,
        requiresAuth: true,
      },
      children: [
        {
          path: ':id',
          name: 'pegawai-detail',
          component: () => import('../views/pegawai/PegawaiDetailView.vue'),
          meta: {
            bodyClass: 'bg-dashboard',
            showNavbar: false,
            requiresAuth: true,
          },
        },
      ],
    },
  ],
})
router.beforeEach(async (to, from, next) => {
  const token = localStorage.getItem('token')

  if (to.meta.requiresAuth && !token) {
    return next({ path: '/' })
  }else if (to.path === '/' && token) {
    try {
      const response = await fetch(BASE_API_URL + '/api/verify-token', {
        method: 'GET',
        headers: {
          Authorization: `Bearer ${token}`,
        },
      })
      if (response.status == 200) {
        return next('/home')
      } else {

        localStorage.removeItem('token')
        return next('/')
      }
    } catch (error) {
      console.error('Error memverifikasi token:', error)
      return next('/')
    }

  } else{
    next()
  }
})

export default router

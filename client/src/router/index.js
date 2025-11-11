import { createRouter, createWebHistory } from 'vue-router'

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
router.beforeEach((to, from, next) => {
  const token = localStorage.getItem('token')

  if (to.meta.requiresAuth && !token) {
    next({ path: '/' })
  } else if (to.path === '/' && token) {
    next('/home')
  } else {
    next()
  }
})

export default router

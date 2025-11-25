import { createRouter, createWebHistory } from 'vue-router'
import { BASE_API_URL } from '@/config.js'
import { useLoading } from '@/services/useLoading'
import { useAuthStore } from '@/stores/auth'
const loading = useLoading()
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
      path: '/face',
      name: 'face',
      component: () => import('../views/Face.vue'),
      meta: {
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
        requiresError: false
      },
      children: [
        {
          path: 'error',
          name: 'error',
          component: () => import('../views/ErrorServerView.vue'),
          meta: {
            requiresAuth: false,
            showNavbar: false
          }
        },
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

  const checkDb = async () => {
    try {
      const response = await fetch(BASE_API_URL + '/api/checkdb', {
        method: 'GET',
        headers: {
          Accept: 'application/json',
        },
      })
      if (response.status == 200) {
        loading.hide()
        return next('/')
      } else {
        sessionStorage.setItem('flash_boolean_error', true);
        loading.hide()
        return next('/error')
      }
    } catch (error) {
      console.error('Error memverifikasi token:', error)
      sessionStorage.setItem('flash_boolean_error', true);
      return next('/error')
    }
  }

  const verifyToken = async (token) => {
    try {
      const response = await fetch(BASE_API_URL + '/api/verify-token', {
        method: 'GET',
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: 'application/json',
        },
      })
      if (response.status == 200) {
        console.log("success")
        return next('/home')
      } else if(response.status == 500) {
        sessionStorage.setItem('flash_boolean_error', true);
        return next('/error')
      }
      else {
        localStorage.removeItem('token')
        return next('/')
      }
    } catch (error) {
      console.error('Error memverifikasi token:', error)
      sessionStorage.setItem('flash_boolean_error', true);
      return next('/error')
    }
  }

  const authStore = useAuthStore()
  const app = ['/home', '/kedai', '/pegawai', '/penggajian']
  const token = localStorage.getItem('token')
  if (to.meta.requiresAuth && !token) {
    return next({ path: '/' })
  }

  if (from.path === '/'){
    if(app.includes(to.path)){
      loading.show()
      await authStore.fetchUser()
      loading.hide()
    }

    if (to.path === '/' && token) {
      loading.show()
      console.log('masuk')
      await verifyToken(token)
    }


    if(to.path === '/error'){
      if (sessionStorage.getItem('flash_boolean_error') == "true"){
        sessionStorage.setItem('flash_boolean_error', false)
        loading.hide()
        return next()
      } else if(token){
        loading.show()
        return next('/home')
      } else {
        loading.show()
        await checkDb()
      }
    }
  } else {
    // if(to.meta.requiresAuth && token){
    //   try {
    //     const response = await fetch(BASE_API_URL + '/api/verify-token', {
    //       method: 'GET',
    //       headers: {
    //         Authorization: `Bearer ${token}`,
    //       },
    //     })
    //     if (response.status == 200) {
    //       return next()
    //     } else if(response.status == 500) {
    //       sessionStorage.setItem('flash_boolean_error', true);
    //       return next('/error')
    //     }
    //     else {
    //       localStorage.removeItem('token')
    //       return next('/')
    //     }
    //   } catch (error) {
    //     console.error('Error memverifikasi token:', error)
    //     sessionStorage.setItem('flash_boolean_error', true);
    //     return next('/error')
    //   }
    // }
  }

  return next()
})

export default router

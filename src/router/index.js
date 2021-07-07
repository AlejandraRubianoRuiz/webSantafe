import Vue from 'vue';
import VueRouter from 'vue-router';

Vue.use(VueRouter);

const routes = [
  {
    path: '/',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'Principal',
    component: () => import('@/views/Principal.vue')
  },
  {
    path: '/Nosotros',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'Nosotros',
    component: () => import('@/views/Nosotros.vue')
  },
  {
    path: '/Servicios',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'Servicios',
    component: () => import('@/views/Servicios.vue')
  },
  {
    path: '/Cotizar',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'Cotizar',
    component: () => import('@/views/Cotizar.vue')
  },
  {
    path: '/Contacto',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'Contacto',
    component: () => import('@/views/Contacto.vue')
  },
  {
    path: '/lam_familias',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'lam_familias',
    component: () => import('@/views/lam_familias.vue')
  },
  {
    path: '/perf_familias',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'perf_familias',
    component: () => import('@/views/perf_familias.vue')
  },
  {
    path: '/tub_familias',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'tub_familias',
    component: () => import('@/views/tub_familias.vue')
  }
    
  
];

const router = new VueRouter({
  routes
});

export default router;
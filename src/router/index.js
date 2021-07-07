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
    path: '/Lam_Product',                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                            
    name: 'Lam_Product',
    component: () => import('@/views/Lam_Product.vue')
  }
    
  
];

const router = new VueRouter({
  routes
});

export default router;
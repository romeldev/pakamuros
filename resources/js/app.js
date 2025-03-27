require('./bootstrap');

window.Vue = require('vue');


import PrimeVue from 'primevue/config'

// Importar CSS base
import 'primevue/resources/themes/saga-blue/theme.css'     // o cualquier otro tema
import 'primevue/resources/primevue.min.css'
import 'primeicons/primeicons.css'

Vue.use(PrimeVue)

import './mixin'

const files = require.context('./components/common', true, /\.vue$/i)
files.keys().map(key => Vue.component(key.split('/').pop().split('.')[0], files(key).default))
Vue.component('app-component', require('./components/App.vue').default);
// Vue.component('app-odontograma', require('@moduleCE/views/odonto/components/Odontograma.vue').default);
Vue.component('spinner', require('./components/widgets/Spinner.vue').default);
Vue.component('v-resultados', require('./components/resultados/Index.vue').default);
Vue.component('sesgalenplus-sis-filiacion', require('./components/sisGalenPlus/SisFiliacion.vue').default);
Vue.component('modal-items-examen-plantilla', require('./views/laboratorio/examenPlantillas/ModalItemsPlantilla.vue').default);
Vue.component('formulario-item-plantilla', require('./views/laboratorio/itemsPlantilla/Formulario.vue').default);

Vue.component('firma-digital', require('@moduleFirma/components/FirmaDigital.vue').default);

//
import VueObserveVisibility from 'vue-observe-visibility'
Vue.use(VueObserveVisibility)
//support vue-the-mask
import VueTheMask from 'vue-the-mask'
Vue.use(VueTheMask)
//Plugins
import vuetify from './plugins/vuetify';
import store from "./config/store";
import router from './routes';
import './filters';
import './plugins';
//support Laravel permission to vuejs
import LaravelPermissionToVueJS from './plugins/laravel-permission-to-vuejs'
Vue.use(LaravelPermissionToVueJS)
//support ordenes prototype
import OrdenesPrototype from './plugins/ordenes-prototype'
Vue.use(OrdenesPrototype)
//support ordenes prototype
import Utilities from './plugins/utilities'
Vue.use(Utilities)

//support js prototype
import JSPrototype from './plugins/js-prototype'
Vue.use(JSPrototype)

//INFINITY LOADING
import InfiniteLoading from 'vue-infinite-loading';
Vue.use(InfiniteLoading, {
    slots: {
        noMore: 'NO EXISTEN MÁS REGISTROS', // you can pass a string value
    },
});

store.commit('SET_ENV_VUE', process.env.NODE_ENV);


const app = new Vue({
    el: '#app',
    vuetify,
    store,
    router
});

import Vue from "vue";
import Vuex from "vuex";
import createPersistedState from "vuex-persistedstate";
import SecureLS from "secure-ls";
var ls = new SecureLS({ isCompression: false });

Vue.use(Vuex);

import { auth } from './auth';
import { config } from './config';
import { lab } from './lab';
import { dashboard } from './dashboard';
const dataState = new createPersistedState({
    paths: ['auth.user','auth.cargos','auth.items','auth.groups','lab.paciente','lab.pruebaOrden','config.env','dashboard.notifications','dashboard.display'],
    storage: {
        getItem: (key) => ls.get(key),
        setItem: (key, value) => ls.set(key, value),
        removeItem: (key) => ls.remove(key),
    },
})

export default new Vuex.Store({
    modules: {
        auth,
        config,
        lab,
        dashboard
    },
    plugins: [dataState],
});

import Vue from "vue";
import VueRouter from "vue-router";
import store from '../config/store/index';
import { unauthorizedRoute } from './unauthorized';
import { noFound } from './noFound';

Vue.use(VueRouter);

const files = require.context('./modules/', true, /\.js$/i)
let homeChildrens = new Array();
files.keys().forEach(function (e) { homeChildrens.push(...files(e).default) });
const routes = [
    {
        path: "/spa",
        name: "home",
        redirect: "/spa",
        component: () =>
            import("../layouts/Dashboard.vue"),
        children: homeChildrens,
        meta: {
            requiresAuth: true,
        }
    },
    //Authorized siempre tiene que ir al final
    unauthorizedRoute,
    noFound
];


const router = new VueRouter({
    mode: "history",
    hash: false,
    //base: process.env.APP_URL,
    routes
});


if( !process.env.MIX_DEV_WITHOUT_CSRF ) {
    router.beforeEach((to, from, next) => {
        if (to.matched.some(record => record.meta.requiresAuth)) {
            store.dispatch('authenticate').then((res) => {
                if (res) {
                    next();
                } else {
                    window.location.href = window.location.href;
                }
            });
        } else {
            next();
        }
    });
}

export default router;

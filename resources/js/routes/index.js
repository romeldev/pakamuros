import Vue from "vue";
import VueRouter from "vue-router";
import store from '../config/store/index';
import { unauthorizedRoute } from './unauthorized';
import { noFound } from './noFound';
require('@/plugins/js-prototype');
import events from '@/routes/events/index';
import { guardPermissions} from './guards';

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

if (!process.env.MIX_DEV_WITHOUT_CSRF) {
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

router.beforeEach(guardPermissions);

router.beforeEach(async (to, from, next) => {
    if (to.name == null) {
        next();
    } else {
        let event = events.find((e) => to.name.likeCondition(e.condition));
        let events_filter = events.filter((e) => !to.name.likeCondition(e.condition));
        if (event) {
            await event.callback(to, from, next);
            next();
        } else {
            events_filter.map(async (e) => await e.fallback(to, from, next));
            next();
        }
    }
});

export default router;

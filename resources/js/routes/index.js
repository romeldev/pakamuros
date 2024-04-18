import Vue from "vue";
import VueRouter from "vue-router";
import store from '../config/store/index';
import { unauthorizedRoute } from './unauthorized';
import { noFound } from './noFound';
require('@/plugins/js-prototype');
import events from '@/routes/events/index';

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

import { reportOptions } from '@/config/reports';
let reportModulos = reportOptions.map((r) => r.items).flat();
import { groupsLeft } from '@/config/groups';
let subModulos = groupsLeft.map((g) => g.items).flat();
import providers from '@/providers';
let { PERMISSIONS } = providers();

router.beforeEach(async (to, from, next) => {
    if (to.name == null || to.name == 'home.logs' || to.name == 'homeNoFound' || to.name == 'noFound' || to.name == 'unauthorized') {
        next();
    } else {
        // let guardMod = subModulos.find((m) => to.name.likeCondition(m.to.name));
        // let guardRep = reportModulos.find((m) => to.name.likeCondition(m.to.name));
        // let guardType = (guardMod) ? 'CAN' : (guardRep) ? 'REPORT' : null;
        // let guard = guardMod || guardRep;
        // if (!guard || (guard.clave && !PERMISSIONS[guardType](guard.clave, 'C'))) {
        //     next({ name: 'unauthorized' });
        // }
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

import Vue from "vue";
import VueRouter from "vue-router";
import { unauthorizedRoute } from './unauthorized';
import { inventarioRoutes } from '@moduleInventario/routes';
import { almacenRoutes } from '@moduleAlmacen/routes';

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
        children: homeChildrens
    },
    inventarioRoutes,
    almacenRoutes,
    //Authorized siempre tiene que ir al final
    unauthorizedRoute,
];

const router = new VueRouter({
    mode: "history",
    hash: false,
    //base: process.env.APP_URL,
    routes
});

export default router;

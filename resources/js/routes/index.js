import Vue from "vue";
import VueRouter from "vue-router";
import { labRoutes } from './laboratorio';
import { cajaRoutes } from './caja';
import { sisRoutes } from './sis';
import { CQRoutes } from './centroQuirurgico';
import { unauthorizedRoute } from './unauthorized';
import { oxigenoRoutes } from './oxigeno';
import { mantenimiento } from './mantenimiento';
import { configuracionRoutes } from './configuracion';
import { reportRoutes } from './report';
import { consultaExternaRoutes } from './consultaExterna';
import { emergenciaRoutes } from './emergencia';
import { farmaciaRoutes } from './farmacia';
import { hospitalizacionRoutes } from './hospitalizacion';
import { soporteRoutes } from './soporte';
import { supervisor } from './supervisor';
import { inventarioRoutes } from '@moduleInventario/routes';
import { almacenRoutes } from '@moduleAlmacen/routes';

Vue.use(VueRouter);

const routes = [
    labRoutes,
    cajaRoutes,
    sisRoutes,
    CQRoutes,
    mantenimiento,
    oxigenoRoutes,
    configuracionRoutes,
    reportRoutes,
    consultaExternaRoutes,
    emergenciaRoutes,
    farmaciaRoutes,
    hospitalizacionRoutes,
    soporteRoutes,
    inventarioRoutes,
    supervisor,
    almacenRoutes,
    //Authorized siempre tiene que ir al final
    unauthorizedRoute,
];

const router = new VueRouter({
    mode: "history",
    base: process.env.APP_URL,
    routes
});

export default router;

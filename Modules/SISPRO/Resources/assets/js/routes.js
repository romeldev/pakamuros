export default [
    {
        path: "/spa/sis/fua/monitor",
        name: "sis.fua.monitor",
        component: require('./views/monitor.vue').default,
    },
    {
        path: "/spa/sis/fua/registros",
        name: "sis.fua.registros",
        component: require('@moduleSIS/views/registros').default,
    },
    {
        path: "/spa/sis/fua/paquetes",
        name: "sis.fua.paquetes",
        component: require('@moduleSIS/views/paquetes').default,
    },
    {
        path: "/spa/sis/fua/enviados",
        name: "sis.fua.enviados",
        component: require('@moduleSIS/views/enviados').default,
    },
    {
        path: "/spa/sis/fua/observados",
        name: "sis.fua.observados",
        component: require('@moduleSIS/views/observados').default,
    },
    {
        path: "/spa/sis/periodos",
        name: "sis.periodos",
        component: require('@moduleSIS/views/periodos').default,
    },
    {
        path: "/spa/sis/sync-catalogo",
        name: "sis.sync-catalogo",
        component: require('@moduleSIS/views/sync-catalogo').default,
    },
    {
        path: "/spa/sis/masivo",
        name: "sis.masivo",
        component: require('./views/masivo.vue').default,
    },
    {
        path: "/spa/sis/config-fua",
        name: "sis.config-fua",
        component: require('./views/config-fua.vue').default,
    },
    {
        path: "/spa/sis/maestros",
        name: "sis.maestros",
        component: require('./views/maestros.vue').default,
    },
    {
        path: "/spa/sis/fua/packages",
        name: "sis.fua.packages",
        component: require('./views/packages').default,
    },
];

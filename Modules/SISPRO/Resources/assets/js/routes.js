export default [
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
        path: "/spa/sis/buzon",
        name: "sis.buzon",
        component: require('@moduleSIS/views/buzon').default,
    },
    {
        path: "/spa/sis/masivo",
        name: "sis.masivo",
        component: require('@moduleSIS/views/masivo').default,
    },
];

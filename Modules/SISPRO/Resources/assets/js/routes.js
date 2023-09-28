export default [
    {
        path: "/spa/sis/fua/registros",
        name: "sis.fua.registros",
        component: require('@moduleSIS/views/registros').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/sis/fua/paquetes",
        name: "sis.fua.paquetes",
        component: require('@moduleSIS/views/paquetes').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/sis/fua/enviados",
        name: "sis.fua.enviados",
        component: require('@moduleSIS/views/enviados').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/sis/fua/observados",
        name: "sis.fua.observados",
        component: require('@moduleSIS/views/observados').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/sis/periodos",
        name: "sis.periodos",
        component: require('@moduleSIS/views/periodos').default,
        props: { clave: "BS" },
    },
];

export default [
    {
        path: "/spa/sis/fua/registros",
        name: "sis.fua.registros",
        component: require('@moduleSIS/views/registros').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/sis/fua/envio",
        name: "sis.fua.envio",
        component: require('@moduleSIS/views/envio').default,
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
];

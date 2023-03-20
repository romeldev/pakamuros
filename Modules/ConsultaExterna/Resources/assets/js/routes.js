export default [
    {
        path: "/spa/ce/atencion_medica",
        name: "ce.atencion_medica",
        component: require('./views/atencion_medica/Index').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/consulta_externa/odonto",
        name: "ce.odonto",
        component: require('./views/odonto/Index').default,
    },
    {
        path: "/spa/ce/ordenes",
        name: "ce.ordenes",
        component: require('./views/ordenes/Index').default,
    },
    {
        path: "/spa/ce/triajes",
        name: "ce.triajes",
        component: require('./views/triajes.vue').default,
    },
];

export default [
    {
        path: "/spa/bancosangre/donante",
        name: "bs.donante",
        component: require('./views/donante/Index.vue').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/bancosangre/resultados",
        name: "bs.resultados",
        component: require('./views/donante/Resultados.vue').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/bancosangre/orden",
        name: "bs.ordenes",
        component: require('./views/ordenes/Index.vue').default,
        props: { clave: "BS" },
    },
];

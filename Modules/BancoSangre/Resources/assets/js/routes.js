export default [
    {
        path: "/spa/bancosangre/orden",
        name: "bs.ordenes",
        component: require('./views/ordenes/Index.vue').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/bancosangre/resultados",
        name: "bs.orden.resultados",
        component: require('./views/ordenes/Resultados.vue').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/bancosangre/donacion",
        name: "bs.donacion",
        component: require('./views/donacion/Index.vue').default,
        props: { clave: "BS" },
    },
];

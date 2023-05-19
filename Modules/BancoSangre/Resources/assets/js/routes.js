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
        path: "/spa/bancosangre/seleccion",
        name: "bs.seleccion",
        component: require('./views/seleccion/SeleccionView.vue').default,
        props: { clave: "BS" },
    },
];

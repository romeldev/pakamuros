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
        component: require('./views/SeleccionView.vue').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/bancosangre/seleccion/form/:id?",
        name: "bs.seleccion.form",
        props: true,
        component: require('@moduleBS/components/seleccion/SeleccionForm.vue').default,
        // props: { clave: "BS" },
    },
];

export default [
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

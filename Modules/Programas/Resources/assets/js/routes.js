export default [
    {
        path: "/spa/programas/gestante/atenciones",
        name: "programas.gestante.atenciones",
        component: require('./views/gestante/atenciones.vue').default,
    },
    {
        path: "/spa/programas/nino/atenciones",
        name: "programas.nino.atenciones",
        component: require('./views/nino/atenciones.vue').default,
    },

    // Atencion - Gestante
    {
        path: "/spa/programas/gestante/atencion/:id",
        component: require('./views/gestante/index.vue').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "programas.gestante.atencion.index",
            },
            {
                path: "filiacion",
                name: "programas.gestante.atencion.filiacion",
                component: require('./views/gestante/filiacion.vue').default,
            },
            {
                path: "basales",
                name: "programas.gestante.atencion.basales",
                component: require('./views/gestante/basales.vue').default,
            },
            {
                path: "control",
                name: "programas.gestante.atencion.control",
                component: require('./views/gestante/control.vue').default,
            },

        ],
    },
];

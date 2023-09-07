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
        component: require('./views/ordenes/OrdenesMedicasView').default,
    },
    {
        path: "/spa/ce/triajes",
        name: "ce.triajes",
        component: require('./views/triajes.vue').default,
    },
    {
        path: "/spa/externa/citas",
        name: "externa.citas",
        component: require('@moduleCE/views/citas.vue').default,
    },
    {
        path: "/spa/externa/atenciones",
        name: "externa.atenciones",
        component: require('@moduleCE/views/atenciones').default,
    },

    // ANTENCION
    {
        path: "/spa/externa/atencion/:id",
        component: require('@moduleCE/views/atencion/index').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "externa.atencion.index",
            },
            {
                path: "filiacion",
                name: "externa.atencion.filiacion",
                component: require('@moduleCE/views/atencion/filiacion').default,
            },
            {
                path: "consulta",
                name: "externa.atencion.consulta",
                component: require('@moduleCE/views/atencion/consulta').default,
            },
            {
                path: "ordenes",
                name: "externa.atencion.ordenes",
                component: require('@moduleCE/views/atencion/ordenes').default,
            },
            {
                path: "procedimientos",
                name: "externa.atencion.procedimientos",
                component: require('@moduleCE/views/atencion/procedimientos').default,
            },
            {
                path: "alta",
                name: "externa.atencion.alta",
                component: require('@moduleCE/views/atencion/alta').default,
            },
        ],
    },
];

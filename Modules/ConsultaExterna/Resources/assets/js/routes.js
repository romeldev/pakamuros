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
                path: "anamnesis",
                name: "externa.atencion.consulta",
                component: require('@moduleCE/views/atencion/consulta').default,
            },
            {
                path: "recetas",
                name: "externa.atencion.recetas",
                component: require('@moduleCE/views/atencion/recetas').default,
            },
            {
                path: "solicitudes",
                name: "externa.atencion.solicitudes",
                component: require('@moduleCE/views/atencion/solicitudes').default,
            },
            {
                path: "interconsultas",
                name: "externa.atencion.interconsultas",
                component: require('@moduleCE/views/atencion/interconsultas').default,
            },
            {
                path: "diagnosticos",
                name: "externa.atencion.diagnosticos",
                component: require('@moduleCE/views/atencion/diagnosticos').default,
            },
            {
                path: "terapias",
                name: "externa.atencion.terapias",
                component: require('@moduleCE/views/atencion/terapias').default,
            },
        ],
    },
    {
        path: "/spa/externa/terapias-ordenes",
        name: "externa.terapias",
        component: require('@moduleCE/views/terapias-ordenes').default,
    },
];

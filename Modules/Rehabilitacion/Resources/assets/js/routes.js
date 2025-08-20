export default [
    {
        path: "/spa/rehabilitacion/atenciones",
        name: "rehabilitacion.atenciones",
        component: require('@moduleReh/views/atenciones').default,
    },
    {
        path: "/spa/rehabilitacion/atencion/:id",
        component: require('./views/atencion/index.vue').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "rehabilitacion.atencion.index",
            },
            {
                path: "filiacion",
                name: "rehabilitacion.atencion.filiacion",
                component: require('@moduleReh/views/atencion/filiacion').default,
            },
            {
                path: "consulta",
                name: "rehabilitacion.atencion.consulta",
                component: require('@moduleReh/views/atencion/consulta').default,
            },
            {
                path: "procedimientos",
                name: "rehabilitacion.atencion.procedimientos",
                component: require('@moduleReh/views/atencion/procedimientos').default,
            },
            {
                path: "diagnosticos",
                name: "rehabilitacion.atencion.diagnosticos",
                component: require('@moduleReh/views/atencion/diagnosticos').default,
            },
            {
                path: "terapias",
                name: "rehabilitacion.atencion.terapias",
                component: require('@moduleReh/views/atencion/terapias').default,
            },
            {
                path: "egreso",
                name: "rehabilitacion.atencion.egreso",
                component: require('@moduleReh/views/atencion/egreso').default,
            },
        ]
    },
    {
        path: "/spa/rehabilitacion/ordenes-terapias",
        name: "rehabilitacion.ordenes-terapias",
        component: require('@moduleReh/views/ordenes-terapias').default,
    },
];

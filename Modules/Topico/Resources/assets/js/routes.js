export default [
    {
        path: "/spa/topico/atenciones",
        name: "topico.atenciones",
        component: require('@moduleTopico/views/atenciones').default,
    },
    {
        path: "/spa/topico/ecocardiograma",
        name: "topico.ecocardiograma",
        component: require('@moduleTopico/views/ecocardiograma').default,
    },
    // ANTENCION CARDIO
    {
        path: "/spa/topico/atencion/:id",
        component: require('./views/atencion/index.vue').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "topico.atencion.index",
            },
            // {
            //     path: "ecocardiograma",
            //     name: "topico.atencion.ecocardiograma",
            //     component: require('@moduleTopico/views/atencion/ecocardiograma').default,
            // },
            {
                path: "filiacion",
                name: "topico.atencion.filiacion",
                component: require('@moduleTopico/views/atencion/filiacion').default,
            },
            {
                path: "consulta",
                name: "topico.atencion.consulta",
                component: require('@moduleTopico/views/atencion/consulta').default,
            },
            {
                path: "procedimientos",
                name: "topico.atencion.procedimientos",
                component: require('@moduleTopico/views/atencion/procedimientos').default,
            },
            {
                path: "diagnosticos",
                name: "topico.atencion.diagnosticos",
                component: require('@moduleTopico/views/atencion/diagnosticos').default,
            },
            {
                path: "egreso",
                name: "topico.atencion.egreso",
                component: require('@moduleTopico/views/atencion/egreso').default,
            },
        ]
    },
];
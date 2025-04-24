export default [
    {
        path: "/spa/topico/cardiologia/atenciones",
        name: "topico.atenciones",
        component: require('@moduleTopico/views/cardiologia').default,
    },// ANTENCION
    {
        path: "/spa/topico/cardiologia/atencion/:id",
        component: require('./views/atencion/index.vue').default,
        children: [
            {
                path: "",
                redirect: "ecocardiograma",
                name: "topico.atencion.index",
            },
            {
                path: "ecocardiograma",
                name: "topico.atencion.ecocardiograma",
                component: require('@moduleTopico/views/atencion/ecocardiograma').default,
            },
        ]
    },
];
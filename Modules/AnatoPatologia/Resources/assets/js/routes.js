export default [
    {
        path: "/spa/anatopatologia/atenciones",
        name: "anatopatologia.atenciones",
        component: require('@moduleAnatoPato/views/atenciones').default,
    },
    // ANTENCION
    {
        path: "/spa/anatopatologia/atencion/:id",
        component: require('./views/atencion/index.vue').default,
        children: [
            {
                path: "",
                redirect: "solicitudes",
                name: "anatopatologia.atencion.index",
            },

            // {
            //     path: "filiacion",
            //     name: "anatopatologia.atencion.filiacion",
            //     component: require('@moduleAnatoPato/views/atencion/filiacion').default,
            // },
            {
                path: "solicitudes",
                name: "anatopatologia.atencion.solicitudes",
                component: require('@moduleAnatoPato/views/atencion/solicitudes').default,
            },
            {
                path: "procesamientos",
                name: "anatopatologia.atencion.procesamientos",
                component: require('@moduleAnatoPato/views/atencion/procesamientos').default,
            },

            {
                path: "resultados",
                name: "anatopatologia.atencion.resultados",
                component: require('@moduleAnatoPato/views/atencion/resultados').default,
            },
        ]
    },
];

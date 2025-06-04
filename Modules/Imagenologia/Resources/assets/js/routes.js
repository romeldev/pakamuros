export default [
    {
        path: "/spa/img/estudios",
        name: "img.estudios",
        component: require('@moduleImagenologia/views/ResultadosEstudiosView.vue').default,
    },
    {
        path: "/spa/img/test",
        name: "img.test",
        component: require('@moduleImagenologia/views/Test.vue').default,
    },
    {
        path: "/spa/img/atenciones",
        name: "img.atenciones",
        component: require('@moduleImagenologia/components/Atencion/AtencionList').default,
    },

    // ANTENCION
    {
        path: "/spa/img/atencion/:id",
        component: require('@moduleImagenologia/views/atencion/index').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "img.atencion.index",
            },
            {
                path: "filiacion",
                name: "img.atencion.filiacion",
                component: require('@moduleImagenologia/views/atencion/filiacion').default,
            },
            {
                path: "procedimientos",
                name: "img.atencion.procedimientos",
                component: require('@moduleImagenologia/views/atencion/procedimientos').default,
            },
            {
                path: "motivo",
                name: "img.atencion.motivo",
                component: require('@moduleImagenologia/views/atencion/motivo').default,
            },
            {
                path: "resultado",
                name: "img.atencion.resultado",
                component: require('@moduleImagenologia/views/atencion/resultado').default,
            },
            {
                path: "anatomia-patologica",
                name: "img.atencion.anatomiaPatologica",
                component: require('@moduleImagenologia/views/atencion/anatomiaPatologica').default,
            },
            {
                path: "egreso",
                name: "img.atencion.egreso",
                component: require('@moduleImagenologia/views/atencion/egreso').default,
            },

        ],
    },
];

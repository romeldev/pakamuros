export default [
    {
        path: "/spa/procedimiento/atenciones",
        name: "procedimiento.atenciones",
        component: require('@moduleProcedimiento/components/Atencion/AtencionList').default,
    },

    // ANTENCION
    {
        path: "/spa/procedimiento/atencion/:id",
        component: require('@moduleProcedimiento/views/atencion/index').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "procedimiento.atencion.index",
            },
            {
                path: "filiacion",
                name: "procedimiento.atencion.filiacion",
                component: require('@moduleProcedimiento/views/atencion/filiacion').default,
            },
            {
                path: "procedimientos",
                name: "procedimiento.atencion.procedimientos",
                component: require('@moduleProcedimiento/views/atencion/procedimientos').default,
            },
            {
                path: "motivo",
                name: "procedimiento.atencion.motivo",
                component: require('@moduleProcedimiento/views/atencion/motivo').default,
            },
            {
                path: "resultado",
                name: "procedimiento.atencion.resultado",
                component: require('@moduleProcedimiento/views/atencion/resultado').default,
            },
            {
                path: "anatomia-patologica",
                name: "procedimiento.atencion.anatomiaPatologica",
                component: require('@moduleProcedimiento/views/atencion/anatomiaPatologica').default,
            },
            {
                path: "egreso",
                name: "procedimiento.atencion.egreso",
                component: require('@moduleProcedimiento/views/atencion/egreso').default,
            },

        ],
    },
];

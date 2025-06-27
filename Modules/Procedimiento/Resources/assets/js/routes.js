export default [
    {
        path: "/spa/procedimiento/atenciones",
        name: "procedimiento.atenciones",
        component: require('@moduleProcedimiento/components/Atencion/AtencionList').default,
    },

    // ANTENCION
    {
        path: "/spa/procedimiento/orden/:id",
        component: require('@moduleProcedimiento/views/atencion/index').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "procedimiento.orden.index",
            },
            {
                path: "filiacion",
                name: "procedimiento.orden.filiacion",
                component: require('@moduleProcedimiento/views/atencion/filiacion').default,
            },
            {
                path: "procedimientos",
                name: "procedimiento.orden.procedimientos",
                component: require('@moduleProcedimiento/views/atencion/procedimientos').default,
            },
            {
                path: "motivo",
                name: "procedimiento.orden.motivo",
                component: require('@moduleProcedimiento/views/atencion/motivo').default,
            },
            {
                path: "resultado",
                name: "procedimiento.orden.resultado",
                component: require('@moduleProcedimiento/views/atencion/resultado').default,
            },
            {
                path: "anatomia-patologica",
                name: "procedimiento.orden.anatomiaPatologica",
                component: require('@moduleProcedimiento/views/atencion/anatomiaPatologica').default,
            },
            {
                path: "egreso",
                name: "procedimiento.orden.egreso",
                component: require('@moduleProcedimiento/views/atencion/egreso').default,
            },

        ],
    },
];

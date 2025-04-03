export default [
    {
        path: "/spa/cq/solicitud-sop",
        name: "CQ.solicitudSOP",
        component: require('./views/SSOPView').default,
    },
    {
        path: "/spa/cq/programacion-sop/:id?",
        name: "CQ.programacionSOP",
        props: true,
        component: require('@moduleCQX/views/SOPProgramacionView').default,
    },

    {
        path: "/spa/cqx/programaciones",
        name: "cqx.programaciones",
        component: require('./views/programaciones').default,
    },


    // ATENCION
    {
        path: "/spa/cqx/atencion/:id",
        component: require('./views/atencion/panel.vue').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "cqx.atencion.index",
            },
            {
                path: "filiacion",
                name: "cqx.atencion.filiacion",
                component: require('./views/atencion/filiacion.vue').default,
            },
            {
                path: "anestesiologo",
                name: "cqx.atencion.anestesiologo",
                component: require('./views/atencion/anestesiologo.vue').default,
            },
            {
                path: "cirujano",
                name: "cqx.atencion.cirujano",
                component: require('./views/atencion/cirujano.vue').default,
                props: true
            },
            {
                path: "enfermeria",
                name: "cqx.atencion.enfermeria",
                component: require('./views/atencion/enfermeria.vue').default,
            },
            {
                path: "urpa",
                name: "cqx.atencion.urpa",
                component: require('./views/atencion/urpa.vue').default,
            },
        ],
    },

    // RQ

    {
        path: "/spa/cqx/rq/cardio",
        name: "cqx.rq.cardio",
        component: require('./views/RQCardioView').default,
    },

    {
        path: "/spa/cqx/rq/anestesio",
        name: "cqx.rq.anestesio",
        component: require('./views/RQAnestesioView').default,
    },

    {
        path: "/spa/cqx/rq/otros",
        name: "cqx.rq.otros",
        component: require('./views/RQOtroView').default,
    },
    {
        path: "/spa/cqx/rq/carga-laboratorio",
        name: "cqx.rq.cargaLab",
        component: require('./views/RQCargaLabView').default,
    },
];

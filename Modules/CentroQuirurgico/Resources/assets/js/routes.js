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
];

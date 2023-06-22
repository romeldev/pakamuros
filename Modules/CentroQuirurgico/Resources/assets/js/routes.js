export default [
    {
        path: "/spa/cq/solicitud-sop",
        name: "CQ.solicitudSOP",
        component: require('./views/solicitudSalaOpe/SolicitudSalaOperacionView').default,
    },
    {
        path: "/spa/cq/programacion-sop/:id?",
        name: "CQ.programacionSOP",
        props: true,
        component: require('@moduleCQX/views/SOPProgramacionView').default,
    },
];

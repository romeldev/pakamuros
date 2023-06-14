export default [
    {
        path: "/spa/cq/solicitud-sop",
        name: "CQ.solicitudSOP",
        component: require('./views/solicitudSalaOpe/SolicitudSalaOperacionView').default,
    },
    {
        path: "/spa/cq/programacion-sop",
        name: "CQ.programacionSOP",
        component: require('@moduleCQX/views/ProgramacionSOPView').default,
    },
];

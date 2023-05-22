export default [
    {
        path: "/spa/report/hc/solicitudes",
        name: "report-hc-solicitudes",
        component: require('../../views/hc/Solicitudes.vue').default,
    },
    {
        path: "/spa/report/hc/movimientos",
        name: "hc.movimientos",
        component: require('../../views/hc/Movimientos.vue').default,
    },
];

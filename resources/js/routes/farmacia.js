export const farmaciaRoutes = {
    path: "/spa",
    name: "homeFarmacia",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/farmacia/reporte/ici_diario",
            name: "farmacia.reporte.ici_diario",
            component: require('../views/farmacia/reporte/ReporteIciDiario.vue').default,
        },
        {
            path: "/spa/farmacia/reporte/ici_mensual",
            name: "farmacia.reporte.ici_mensual",
            component: require('../views/farmacia/reporte/ReporteIciMensual.vue').default,
        },
    ]
};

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
        {
            path: "/spa/farmacia/reporte/saldo_almacen",
            name: "farmacia.reporte.saldo_almacen",
            component: require('../views/farmacia/reporte/ReporteSaldoAlmacen.vue').default,
        },
        {
            path: "/spa/farmacia/reporte/consumo_diagnostico",
            name: "farmacia.reporte.consumo_diagnostico",
            component: require('../views/farmacia/reporte/ReporteConsumoDiagnostico').default,
        },
        {
            path: "/spa/farmacia/reporte/consumo_cuenta",
            name: "farmacia.reporte.consumo_cuenta",
            component: require('../views/farmacia/reporte/ReporteConsumoCuenta').default,
        },
        {
            path: "/spa/farmacia/reporte/consumo_total_mensualizado",
            name: "farmacia.reporte.consumo_total_mensualizado",
            component: require('../views/farmacia/reporte/ReporteConsumoTotalMes').default,
        },
    ]
};

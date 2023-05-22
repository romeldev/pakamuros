export default [
    {
        path: "/spa/farmacia/reporte/ici_diario",
        name: "farmacia.reporte.ici_diario",
        component: require('./views/reports/ReporteIciDiario.vue').default,
    },
    {
        path: "/spa/farmacia/reporte/ici_mensual",
        name: "farmacia.reporte.ici_mensual",
        component: require('./views/reports/ReporteIciMensual.vue').default,
    },
    {
        path: "/spa/farmacia/reporte/saldo_almacen",
        name: "farmacia.reporte.saldo_almacen",
        component: require('./views/reports/ReporteSaldoAlmacen.vue').default,
    },
    {
        path: "/spa/farmacia/reporte/consumo_diagnostico",
        name: "farmacia.reporte.consumo_diagnostico",
        component: require('./views/reports/ReporteConsumoDiagnostico').default,
    },
    {
        path: "/spa/farmacia/reporte/consumo_cuenta",
        name: "farmacia.reporte.consumo_cuenta",
        component: require('./views/reports/ReporteConsumoCuenta').default,
    },
    {
        path: "/spa/farmacia/reporte/consumo_total_mensualizado",
        name: "farmacia.reporte.consumo_total_mensualizado",
        component: require('./views/reports/ReporteConsumoTotalMes').default,
    },
    {
        path: "/spa/farmacia/reporte/nota_salida",
        name: "farmacia.reporte.nota_salida",
        component: require('./views/reports/ReporteNotaSalida').default,
    },
    {
        path: "/spa/farmacia/reporte/movimiento/detallado",
        name: "farmacia.reporte.movimiento.detallado",
        component: require('./views/reports/MovimientosDetallados').default,
    },
    {
        path: "/spa/farmacia/reporte/recetas/diarias",
        name: "farmacia.reporte.recetas.diarias",
        component: require('./views/reports/RecetasDiarias').default,
    },
];

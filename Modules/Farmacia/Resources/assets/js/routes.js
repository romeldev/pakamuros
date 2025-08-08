export default [
    {
        path: "/spa/farmacia/hoja-devolucion",
        name: "farmacia.hojaDevolucion",
        component: require('@moduleFarm/views/HojaDevolucionView.vue').default,
    },
    {
        path: "/spa/farmacia/ventas",
        name: "farmacia.ventas",
        component: require('@moduleFarm/views/VentasView.vue').default,
    },
    {
        path: "/spa/farmacia/inventario",
        name: "farmacia.inventario",
        component: require('@moduleFarm/views/InventarioView.vue').default,
    },
    {
        path: "/spa/farmacia/nota/ingreso",
        name: "farmacia.nota.ingreso",
        component: require('@moduleFarm/views/NotaIngresoView.vue').default,
    },
    {
        path: "/spa/farmacia/nota/salida",
        name: "farmacia.nota.salida",
        component: require('@moduleFarm/views/NotaSalidaView.vue').default,
    },
    {
        path: "/spa/farmacia/almacen/nota/ingreso",
        name: "farmacia.almacen.nota.ingreso",
        component: require('@moduleFarm/views/NotaIngresoAlmView.vue').default,
    },
    {
        path: "/spa/farmacia/almacen/nota/salida",
        name: "farmacia.almacen.nota.salida",
        component: require('@moduleFarm/views/NotaSalidaAlmView.vue').default,
    },

    {
        path: "/spa/farmacia/intervencion-sanitaria",
        name: "farmacia.intervencion_sanitaria",
        component: require('@moduleFarm/views/IntervencionSanitaria.vue').default,
    },
    {
        path: "/spa/farmacia/dependencia",
        name: "farmacia.dependencia",
        component: require('@moduleFarm/views/DependenciaView.vue').default,
    },
    {
        path: "/spa/farmacia/donacion",
        name: "farmacia.donacion",
        component: require('@moduleFarm/views/DonacionView.vue').default,
    },
    {
        path: "/spa/farmacia",
        name: "farmacia",
        component: require('@moduleFarm/views/FarmaciaView.vue').default,
    },
    {
        path: "/spa/farmacia/precio",
        name: "farmacia.precio",
        component: require('@moduleFarm/views/PrecioView.vue').default,
    },
    {
        path: "/spa/farmacia/regenerar",
        name: "farmacia.regenerar",
        component: require('@moduleFarm/views/RegenerarView.vue').default,
    },
    {
        path: "/spa/farmacia/reporte",
        component: require('@moduleFarm/views/ReportsView.vue').default,
        children: [
            {
                path: "ici_diario",
                name: "farmacia.reporte.ici_diario",
                component: require('@moduleFarm/components/reports/ReporteIciDiario.vue').default,
            },
            {
                path: "ici_mensual",
                name: "farmacia.reporte.ici_mensual",
                component: require('@moduleFarm/components/reports/ReporteIciMensual.vue').default,
            },
            {
                path: "saldo_almacen",
                name: "farmacia.reporte.saldo_almacen",
                component: require('@moduleFarm/components/reports/ReporteSaldoAlmacen.vue').default,
            },
            {
                path: "consumo_diagnostico",
                name: "farmacia.reporte.consumo_diagnostico",
                component: require('@moduleFarm/components/reports/ReporteConsumoDiagnostico').default,
            },
            {
                path: "consumo_cuenta",
                name: "farmacia.reporte.consumo_cuenta",
                component: require('@moduleFarm/components/reports/ReporteConsumoCuenta').default,
            },
            {
                path: "consumo_total_mensualizado",
                name: "farmacia.reporte.consumo_total_mensualizado",
                component: require('@moduleFarm/components/reports/ReporteConsumoTotalMes').default,
            },
            {
                path: "nota_salida",
                name: "farmacia.reporte.nota_salida",
                component: require('@moduleFarm/components/reports/ReporteNotaSalida').default,
            },
            {
                path: "movimiento/detallado",
                name: "farmacia.reporte.movimiento.detallado",
                component: require('@moduleFarm/components/reports/MovimientosDetallados').default,
            },
            {
                path: "recetas/diarias",
                name: "farmacia.reporte.recetas.diarias",
                component: require('@moduleFarm/components/reports/RecetasDiarias').default,
            },
            {
                path: "saldos-detallado",
                name: "farmacia.reporte.saldos.detallado",
                component: require('@moduleFarm/components/reports/ReporteSaldoDetallado').default,
            },
            {
                path: "kardex",
                name: "farmacia.reporte.kardex",
                component: require('@moduleFarm/views/KardexView').default,
            },
            {
                path: "devoluciones-paciente",
                name: "farmacia.reporte.devoluciones.paciente",
                component: require('@moduleFarm/views/DevolucionPacienteView').default,
            },
            {
                path: "gestion/stock",
                name: "farmacia.reporte.gestion_stock",
                component: require('@moduleFarm/views/GestionStockView').default,
            },
            {
                path: "saldo",
                name: "farmacia.reporte.saldo",
                component: require('@moduleFarm/views/SaldoCalcView').default,
            },
            {
                path: "producto-vencido",
                name: "farmacia.reporte.producto_vencido",
                component: require('@moduleFarm/views/ProductoVencidoView').default,
            },
            {
                path: "concepto",
                name: "farmacia.reporte.concepto",
                component: require('@moduleFarm/views/ConceptoView').default,
            },
            {
                path: "ici-calc",
                name: "farmacia.reporte.informeconsumointegrado",
                component: require('@moduleFarm/views/InformeConsumoIntegradoView').default,
            },
            {
                path: "ici-pecoseo",
                name: "farmacia.reporte.ici-pecoseo",
                component: require('@moduleFarm/views/ICIPecoseoView').default,
            },
        ],
    },

];

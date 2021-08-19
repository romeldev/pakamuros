export const hospitalizacionRoutes = {
    path: "/spa",
    name: "homeHospitalizacion",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/hospitalizacion/reporte/relacion_camas",
            name: "hospitalizacion.reporte.relacion_camas",
            component: require('../views/hospitalizacion/reporte/RelacionCamas.vue').default,
        },
        {
            path: "/spa/hospitalizacion/reporte/cuentas_sin_codigo_prestacion",
            name: "hospitalizacion.reporte.cuentas_sin_codigo_prestacion",
            component: require('../views/hospitalizacion/reporte/CuentasSinCodigoPrestacion.vue').default,
        },
    ]
};

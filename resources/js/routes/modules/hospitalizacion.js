export default [
    {
        path: "/spa/hospitalizacion/reporte/relacion_camas",
        name: "hospitalizacion.reporte.relacion_camas",
        component: require('@viewsModuleHosp/reporte/RelacionCamas.vue').default,
    },
    {
        path: "/spa/hospitalizacion/reporte/cuentas_sin_codigo_prestacion",
        name: "hospitalizacion.reporte.cuentas_sin_codigo_prestacion",
        component: require('@viewsModuleHosp/reporte/CuentasSinCodigoPrestacion.vue').default,
    },
    {
        path: "/spa/hospitalizacion/reporte/emergencia_hospitalizacion_diaria",
        name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria",
        component: require('@viewsModuleHosp/reporte/EmergenciaHospitalizacionDiaria.vue').default,
    },
    {
        path: "/spa/hospitalizacion/camas",
        name: "hospitalizacion.camas",
        component: require('@viewsModuleHosp/AdministracionCamas.vue').default,
    },
    {
        path: "/spa/hospitalizacion/enfermeria",
        name: "hospitalizacion.enfermeria",
        component: require('@viewsModuleHosp/EnfermeriaHospitalizacion.vue').default,
    },
    {
        path: "/spa/hospitalizacion/admision",
        name: "hospitalizacion.admision",
        component: require('../../views/emergencia/admision/Index').default,
    },
];

export default [
    {
        path: "/spa/hospitalizacion/reporte/relacion_camas",
        name: "hospitalizacion.reporte.relacion_camas",
        component: require('@moduleHosp/views/reporte/RelacionCamas.vue').default,
    },
    {
        path: "/spa/hospitalizacion/reporte/cuentas_sin_codigo_prestacion",
        name: "hospitalizacion.reporte.cuentas_sin_codigo_prestacion",
        component: require('@moduleHosp/views/reporte/CuentasSinCodigoPrestacion.vue').default,
    },
    {
        path: "/spa/hospitalizacion/reporte/emergencia_hospitalizacion_diaria",
        name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria",
        component: require('@moduleHosp/views/reporte/EmergenciaHospitalizacionDiaria.vue').default,
    },
    {
        path: "/spa/hospitalizacion/reporte/emergencia_hospitalizacion_diaria_jasper",
        name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper",
        component: require('@moduleHosp/views/reporte/EmergenciaHospitalizacionDiariaJasper.vue').default,
    },
    {
        path: "/spa/reporte/emergencia",
        name: "hospitalizacion.emergencia",
         component: require('@moduleHosp/views/reporte/Emergencia.vue').default,

    },
    {
        path: "/spa/hospitalizacion/reporte/pacientesactuales",
        name: "hospitalizacion.reportes.pacientesactuales",
        component: require('@moduleHosp/views/reporte/PacientesActualesHospi.vue').default,
    },
    {
        path: "/spa/hospitalizacion/reporte/hospitalizacion-diagnostico",
        name: "hospitalizacion.reporte.hospitalizacion_diagnostico",
        //component: require('@moduleEmer/components/Reporte/ReporteDiagnostico.vue').default,
        component: require('@moduleHosp/views/reporte/HospitalizacionDiagnostico.vue').default,
    },
    {
        path: "/spa/hospitalizacion/camas",
        name: "hospitalizacion.camas",
        component: require('@moduleHosp/views/AdministracionCamas.vue').default,
    },
    {
        path: "/spa/hospitalizacion/enfermeria",
        name: "hospitalizacion.enfermeria",
        component: require('@moduleHosp/views/EnfermeriaHospitalizacion.vue').default,
    },
    {
        path: "/spa/hospitalizacion/admision",
        name: "hospitalizacion.admision",
        component:  require('@moduleHosp/views/admision/Index').default,
    },
    {
        path: "/spa/hospitalizacion/solicitudes",
        name: "hospitalizacion.orden",
        component: require('@moduleHosp/views/solicitud/SolicitudHospView').default,
    },
];

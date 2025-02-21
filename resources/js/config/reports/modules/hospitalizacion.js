export default {
    icon: "mdi-file-document",
    clave: "HOSPITALIZACION",
    title: "Hospitalización",
    color: "",
    items: [
        {
            icon: "mdi-file-document",
            title: "Relación de camas",
            to: { name: "hospitalizacion.reporte.relacion_camas" },
            clave: "ID_HCamasH",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Cuentas sin Código de Prestación",
            to: {
                name: "hospitalizacion.reporte.cuentas_sin_codigo_prestacion",
            },
            clave: "ID_IngresosHospitalarios",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Ingresos diarios detallado",
            to: {
                name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria",
            },
            clave: "ID_IngresosHospitalarios",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Ingresos diarios",
            to: {
                name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria_jasper",
            },
            clave: "ID_IngresosHospitalarios",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Diagnóstico Ingreso/Egreso",
            to: {
                name: "hospitalizacion.reporte.hospitalizacion_diagnostico",
            },
            clave: "ID_IngresosHospitalarios",
            color: "",
        },
    ],
}

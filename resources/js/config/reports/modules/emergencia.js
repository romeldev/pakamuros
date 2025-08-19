export default {
    icon: "mdi-file-document",
    clave: "EMERGENCIA",
    title: "Emergencia & Hospitalización",
    color: "",
    items: [
        // {
        //     icon: "mdi-file-document",
        //     title: "Ingresos diarios",
        //     to: {
        //         name: "hospitalizacion.reporte.emergencia_hospitalizacion_diaria",
        //     },
        //     clave: "ID_IngresosEmergencia",
        //     color: "",
        // },

        {
            icon: "mdi-file-document",
            title: "Cortes de Camas",
            to: {
                name: "cortecama",
            },
            clave: "ID_Emergencia",
            color: "",
        },
        {
            icon: "mdi-file-document-multiple",
            title: "Diagnóstico Ingreso / Egreso",
            to: {
                name: "emer.reportes.diagnostico-emergencia",
            },
            clave: "ID_Emergencia",
            color: "",
        },
        {
            icon: "mdi-file-document-multiple",
            title: "Diagnósticos no Trasmisibles",
            to: {
                name: "emer.reportes.ingresos-diagnostico-no-trasmisible",
            },
            clave: "ID_Emergencia",
            color: "",
        },
        
        {
            icon: "mdi-file-document-multiple",
            title: "Ingresos Triaje",
            to: {
                name: "emer.reportes.ingresos",
            },
            clave: "ID_EmergenciaTriaje",
            color: "",
        },
        // {
        //     icon: "mdi-file-document-multiple",
        //     title: "Ocupación Camas",
        //     to: {
        //         name: "emer.reporte.ocupacion-camas",
        //     },
        //     clave: "ID_Emergencia",
        //     color: "",
        // },
        {
            icon: "mdi-file-document-multiple",
            title: "Pacientes Actuales",
            to: {
                name: "emer.reportes.pacientesactuales",
            },
            clave: "ID_Emergencia",
            color: "",
        },
    ],
};

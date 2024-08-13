export default {
    // icon: "mdi-ambulance",
    icon: "img-ambulancia",
    // icon: "mdi-car-emergency",
    clave: "KE",
    title: "Emergencia",
    items: [
        {
            // icon: "mdi-stethoscope",
            icon: "img-hospital-ingreso",
            title: "Ingresos",
            // title: "Ingreso Triaje",
            to: { name: "emer.ingresos" },
            clave: "IngresoTriajeE",
        },
        {
            // icon: "mdi-file-document-outline",
            icon: "img-recepcion",
            title: "Admisión",
            to: { name: "emer.admisiones" },
            clave: "AdmisionConsultorioEmerg",
        },
        {
            // icon: "mdi-clipboard-file-outline ",
            icon: "img-registro-medico",
            title: "Atenciones",
            to: { name: "emer.atenciones" },
            clave: "AtencionesE",
        },
        {
            // icon: "mdi-folder-account-outline",
            icon: "img-folder-paciente",
            title: "Pacientes",
            to: { name: "emer.pacientes" },
            clave: "PacienteEmerg",
        },
        // {
        //     icon: "mdi-file-document-outline",
        //     title: "Órdenes médicas",
        //     to: { name: "orden_medica" },
        //     clave: "RecetasE",
        // },
    ],
};

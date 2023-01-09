export default {
    icon: "mdi-ambulance",
    clave: "KE",
    title: "Emergencia",
    items: [
        {
            icon: "mdi-stethoscope",
            title: "Ingreso Triaje",
            to: { name: "emer.ingresos" },
            clave: "IngresoTriajeE",
        },
        {
            icon: "mdi-file-document-outline",
            title: "Admisión",
            to: { name: "emer.admisiones" },
            clave: "AdmisionConsultorioEmerg",
        },
        {
            icon: "mdi-file-document-outline",
            title: "Atenciones",
            to: { name: "emer.atenciones" },
            clave: "AdmisionConsultorioEmerg",
        },
        {
            icon: "mdi-folder-account-outline",
            title: "Pacientes",
            to: { name: "emer.pacientes" },
            clave: "PacienteEmerg",
        },
        {
            icon: "mdi-file-document-outline",
            title: "Órdenes médicas",
            to: { name: "orden_medica" },
            clave: "RecetasE",
        },
    ],
};

export default {
    icon: "mdi-ambulance",
    clave: "KE",
    title: "Emergencia",
    items: [
        {
            icon: "mdi-file-document-outline",
            title: "Admision",
            to: {name: "emer.admision"},
            clave: "AdmisionConsultorioEmerg",
        },
        {
            icon: "mdi-file-document-outline",
            title: "Órdenes médicas",
            to: {name: "orden_medica"},
            clave: "RecetasE",
        },
    ],
};

export default {
    // icon: "img-rehabilitacion",
    icon: "mdi-wheelchair-accessibility",
    clave: "RE",
    title: "Rehabilitación",
    items: [
        {
            // icon: "mdi-file-document-arrow-right",
            icon: "mdi-home-clock-outline",
            title: "Atenciones",
            to: { name: "rehabilitacion.atenciones" },
            clave: "OrdenTerapia",
        },
        {
            icon: "mdi-account-file-text",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Órdenes Terapia",
            to: { name: "rehabilitacion.ordenes-terapias" },
            clave: "OrdenTerapia",
        },
    ],
};

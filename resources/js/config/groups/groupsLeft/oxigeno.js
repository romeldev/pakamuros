export const oxigenoGroup = {
    icon: "mdi-hospital-box-outline",
    clave: "OX",
    title: "Oxígeno",
    items: [
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Bienes contenedores",
            to: { name: "gestion-contenedor" },
            clave: "OXBC",
        },
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Movimiento de contenedores",
            to: { name: "ox-movimiento-contenedor" },
            clave: "OXMC",
        },
        {
            icon: "mdi-transfer",
            title: "Trasiego",
            to: { name: "trasiego" },
            clave: "OXTR",
        },
        {
            icon: "mdi-water-minus",
            title: "Registro de consumo",
            to: { name: "registro-consumo" },
            clave: "OXCO",
        },
        {
            icon: "mdi-water-plus",
            title: "Registro de ingresos",
            to: { name: "registro-ingreso" },
            clave: "OXIN",
        },
        {
            icon: "mdi-shape-circle-plus",
            title: "Producción",
            to: { name: "produccion" },
            clave: "OXPR",
        },
        {
            icon: "mdi-file-document-edit-outline",
            title: "Prescripción",
            to: { name: "prescripcion" },
            clave: "OXPRESC",
        },
        {
            icon: "mdi-file-pdf",
            title: "Reportes",
            to: { name: "reportes" },
            clave: "OXRE",
        },
    ],
};

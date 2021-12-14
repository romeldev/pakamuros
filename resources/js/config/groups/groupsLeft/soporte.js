export const soporteGroup = {
    icon: "mdi-shield-account-outline",
    clave: "SO",
    title: "Soporte",
    items: [
        {
            icon: "mdi-calendar",
            title: "Reprog. citas",
            to: { name: "soporte.reprogramacion" },
            clave: "SORC",
        },
        {
            icon: "mdi-file-pdf",
            title: "Corregir SIS",
            to: { name: "mantenimiento-asegurado" },
            clave: "SOSIS",
        },
    ],
};

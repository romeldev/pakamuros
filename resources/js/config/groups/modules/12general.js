export default {
    icon: "img-config",
    clave: "KG",
    title: "General",
    items: [
        {
            icon: "mdi-loupe",
            title: "Diagnosticos",
            to: { name: "general.diagnosticos" },
            clave: "Diagnosticos",
        },

        {
            icon: "mdi-shopping",
            title: "Ups Hospital",
            to: { name: "common.ups" },
            clave: "Especialidades",
        },

        // Fact - Config
        {
            icon: "mdi-table",
            title: "Bienes e Insumos",
            to: { name: "general.bienes-insumos" },
            clave: "CatalogoBienes",
        },
    ],
};

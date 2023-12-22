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


        // Fact - Config
        {
            icon: "mdi-table",
            title: "Bienes e Insumos",
            to: { name: "general.bienes-insumos" },
            clave: "CatalogoBienes",
        },
    ],
};

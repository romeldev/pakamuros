export const inventarioGroup = {
    icon: "mdi-clipboard-edit-outline",
    clave: "INVGEN",
    title: "Inventario",
    items: [
        {
            icon: "mdi-warehouse",
            title: "Almacenes",
            to: { name: "invent.almacen" },
            clave: "INVGENALM",
        },
        {
            icon: "mdi-database-import",
            title: "Migracion SIGA",
            to: { name: "invent.migracion" },
            clave: "INVGENALM",
        },
    ],
};

export default {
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
            title: "Migración SIGA",
            to: { name: "invent.migracion" },
            clave: "INVGENALM",
        },
    ],
};

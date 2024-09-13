export default {
    icon: "mdi-clipboard-edit-outline",
    clave: "INVGEN",
    title: "Inventario",
    items: [
        {
            // icon: "mdi-warehouse",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Almacenes",
            to: { name: "invent.almacen" },
            clave: "INVGENALM",
        },
        {
            // icon: "mdi-database-import",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Migración SIGA",
            to: { name: "invent.migracion" },
            clave: "INVGENALM",
        },
    ],
};

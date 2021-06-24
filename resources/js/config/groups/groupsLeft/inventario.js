export const inventarioGroup = {
    icon: "mdi-clipboard-edit-outline",
    clave: "INVGEN",
    title: "Inventario",
    items: [
        {
            icon: "mdi-warehouse",
            title: "Almacen",
            to: { name: "invent.almacen" },
            clave: "INVGENALM",
        },
        {
            icon: "mdi-account-hard-hat",
            title: "Responsable Almacen",
            to: { name: "invent.almacen.responsable" },
            clave: "INVGENALMRES",
        },
    ],
};

export const almacenGroup = {
    icon: "mdi-floor-plan",
    clave: "ALM",
    title: "Almacen",
    items: [
        {
            icon: "mdi-warehouse",
            title: "Almacenes",
            to: { name: "alm.almacen" },
            clave: "ALMALM",
        },
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Inventario",
            to: { name: "alm.inventario" },
            clave: "ALMINV",
        },
        {
            icon: "mdi-home-import-outline",
            title: "Ingresos",
            to: { name: "alm.ingresos" },
            clave: "ALMING",
        },
    ],
};

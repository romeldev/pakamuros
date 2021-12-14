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
        {
            icon: "mdi-file-document-outline",
            title: "Solicitudes",
            to: { name: "alm.solicitudes" },
            clave: "ALMSOL",
        },
        {
            icon: "mdi-swap-horizontal",
            title: "Movimientos",
            to: { name: "alm.movimientos" },
            clave: "ALMMOV",
        },
        {
            icon: "mdi-merge",
            title: "Saldos",
            to: { name: "alm.saldos" },
            clave: "ALMSAL",
        },
    ],
};

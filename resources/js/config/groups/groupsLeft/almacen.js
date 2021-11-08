export const almacenGroup = {
    icon: "mdi-floor-plan",
    clave: "OX",
    title: "Almacen",
    items: [
        {
            icon: "mdi-warehouse",
            title: "Almacenes",
            to: { name: "alm.almacen" },
            clave: "OXPRESC",
        },
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Inventario",
            to: { name: "alm.inventario" },
            clave: "OXPRESC",
        },
        {
            icon: "mdi-home-import-outline",
            title: "Ingresos",
            to: { name: "alm.ingresos" },
            clave: "OXPRESC",
        },
        {
            icon: "mdi-file-document-outline",
            title: "Solicitudes",
            to: { name: "alm.solicitudes" },
            clave: "OXPRESC",
        },
        {
            icon: "mdi-swap-horizontal",
            title: "Movimientos",
            to: { name: "alm.movimientos" },
            clave: "OXPRESC",
        },
        {
            icon: "mdi-merge",
            title: "Saldos",
            to: { name: "alm.saldos" },
            clave: "OXPRESC",
        },
    ],
};

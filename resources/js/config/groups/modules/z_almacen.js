export default {
    icon: "mdi-floor-plan",
    clave: "ALM",
    title: "Almacén",
    items: [
        {
            // icon: "mdi-warehouse",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Almacenes",
            to: { name: "alm.almacen" },
            clave: "ALMALM",
        },
        {
            // icon: "mdi-clipboard-edit-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Inventario",
            to: { name: "alm.inventario" },
            clave: "ALMINV",
        },
        {
            // icon: "mdi-home-import-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Ingresos",
            to: { name: "alm.ingresos" },
            clave: "ALMING",
        },
        {
            // icon: "mdi-file-document-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Solicitudes",
            to: { name: "alm.solicitudes" },
            clave: "ALMSOL",
        },
        {
            // icon: "mdi-swap-horizontal",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Movimientos",
            to: { name: "alm.movimientos" },
            clave: "ALMMOV",
        },
        {
            // icon: "mdi-merge",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Saldos",
            to: { name: "alm.saldos" },
            clave: "ALMSAL",
        },
    ],
};

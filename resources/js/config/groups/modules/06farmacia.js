export default {
    icon: "img-farmacia",
    clave: "SG",
    title: "Farmacia",
    items: [
        {
            icon: "img-ventas",
            title: "Ventas",
            to: { name: "farmacia.ventas" },
            clave: "Ventas",
        },
        {
            icon: "mdi-clipboard-arrow-down-outline",
            title: "Nota Ingreso Almacen",
            to: { name: "farmacia.almacen.nota.ingreso" },
            clave: "NIA",
        },
        {
            icon: "mdi-clipboard-arrow-up-outline",
            title: "Nota Salida Almacen",
            to: { name: "farmacia.almacen.nota.salida" },
            clave: "NSA",
        },
        {
            icon: "mdi-clipboard-arrow-down-outline",
            title: "Nota Ingreso Farmacia",
            to: { name: "farmacia.nota.ingreso" },
            clave: "NIF",
        },
        {
            icon: "mdi-clipboard-arrow-up-outline",
            title: "Nota Salida Farmacia",
            to: { name: "farmacia.nota.salida" },
            clave: "NSF",
        },
    ],
};

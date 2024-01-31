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
            title: "NOTA INGRESO FARMACIA",
            to: { name: "farmacia.nota.ingreso" },
            clave: "NIF",
        },
    ],
};

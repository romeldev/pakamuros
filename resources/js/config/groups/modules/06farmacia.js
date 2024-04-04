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
            icon: "mdi-auto-download",
            title: "Nota Ingreso Almacén",
            to: { name: "farmacia.almacen.nota.ingreso" },
            clave: "NI",
        },
    
        {
            icon: "mdi-auto-upload",
            title: "Nota Salida Almacén",
            to: { name: "farmacia.almacen.nota.salida" },
            clave: "NS",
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
        {
            icon: "mdi-clipboard-arrow-up-outline",
            title: "Inventario",
            to: { name: "farmacia.inventario" },
            clave: "NI",
        },
      
    ],
};

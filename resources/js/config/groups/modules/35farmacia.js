export default {
    icon: "mdi-pill",
    clave: "FA",
    title: "Farmacia",
    items: [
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
            icon: "mdi-currency-usd",
            title: "Ventas",
            to: { name: "farmacia.ventas" },
            clave: "Ventas",
        },
        {
            icon: "mdi-medical-bag",
            title: "Intervenciones Sanitarias",
            to: { name: "farmacia.intervencion_sanitaria" },
            clave: "IntervencionS",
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
        {
            icon: "mdi-home-outline",
            title: "Dependencias Externas",
            to: { name: "farmacia.dependencia" },
            clave: "DependenciaExt",
        },
        {
            icon: "mdi-hand-heart",
            title: "Despacho Donanciones",
            to: { name: "farmacia.donacion" },
            clave: "DespachoDonaciones",
        },
        {
            icon: "mdi-doctor",
            title: "Farmacias",
            to: { name: "farmacia" },
            clave: "FarmAlmacen",
        },
        {
            icon: "mdi-cash",
            title: "Precios Históricos",
            to: { name: "farmacia.precio" },
            clave: "FarmAlmacen",
        },
        {
            icon: "mdi-refresh",
            title: "Hoja Devoluciones",
            to: { name: "farmacia.hojaDevolucion" },
            clave: "FarmHojaDevolucion",
        },

    ],
};

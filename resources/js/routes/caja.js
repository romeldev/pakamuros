export const cajaRoutes = {
    path: "/spa",
    name: "homeCaja",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/caja/notacredito",
            name: "caja-notacredito",
            component: require('../views/caja/Devolucion.vue').default,
        },
        {
            path: "/spa/caja/reportes",
            name: "caja-reporte",
            component: require('../views/caja/reporte/Index.vue').default,
        },
    ]
};

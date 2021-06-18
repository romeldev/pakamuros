export const inventarioRoutes = {
    path: "/spa",
    name: "homeSoporte",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/inventario/index",
            name: "inventario.index",
            component: require('../views/inventario/almacen/Index.vue').default,
        },
    ]
};

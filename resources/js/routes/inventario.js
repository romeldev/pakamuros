export const inventarioRoutes = {
    path: "/spa",
    name: "homeInventario",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/inventario/index",
            name: "inventario.index",
            component: require('../views/inventario/almacen/Index.vue').default,
        },
        {
            path: "/spa/inventario/plantillas",
            name: "inventario.plantilla",
            component: require('../views/plantillas/Index.vue').default,
        },
    ]
};

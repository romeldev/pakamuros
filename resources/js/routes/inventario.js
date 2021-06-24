export const inventarioRoutes = {
    path: "/spa",
    name: "homeInventario",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/inventario/index",
            name: "invent.almacen",
            component: require('../views/inventario/almacen/Index.vue').default,
        },
        {
            path: "/spa/inventario/responsable",
            name: "invent.almacen.responsable",
            component: require('../views/inventario/responsable/Index.vue').default,
        },
    ]
};

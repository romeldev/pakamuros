export const inventarioRoutes = {
    path: "/spa",
    name: "homeInventario",
    component: () =>
        import("../../../../../resources/js/layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/inventario/almacen",
            name: "invent.almacen",
            component: require('./views/almacen/Index.vue').default
        },
        {
            path: "/spa/inventario/migracion",
            name: "invent.migracion",
            component: require('./views/migracion/Index.vue').default
        },
        {
            path: "/spa/inventario/bienes",
            name: "invent.bienes",
            component: require('./views/bienes/Index.vue').default,
        },
    ]
};

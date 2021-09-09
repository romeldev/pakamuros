export const inventarioRoutes = {
    path: "/spa",
    name: "homeInventario",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/inventario/almacen",
            name: "invent.almacen",
            component: require('@viewsModuleInventario/almacen/Index.vue').default,
        },
        {
            path: "/spa/inventario/responsable",
            name: "invent.almacen.responsable",
            component: require('@viewsModuleInventario/responsable/Index.vue').default,
        },
        {
            path: "/spa/inventario/migracion",
            name: "invent.migracion",
            component: require('@viewsModuleInventario/migracion/Index.vue').default,
        },
    ]
};

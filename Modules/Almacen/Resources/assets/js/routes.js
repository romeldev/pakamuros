export const almacenRoutes = {
    path: "/spa",
    name: "homeAlmacen",
    component: () =>
        import("../../../../../resources/js/layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/almacen/almacen",
            name: "alm.almacen",
            component: require('./views/almacen/Index.vue').default,
            props: { clave: "ALMALM" },
        },
        {
            path: "/spa/almacen/migracion",
            name: "alm.migracion",
            component: require('./views/migracion/Index.vue').default,
            props: { clave: "ALMINV" },
        },
        {
            path: "/spa/almacen/inventario",
            name: "alm.inventario",
            component: require('./views/inventario/Index.vue').default,
            props: { clave: "ALMALM" },
        },
        {
            path: "/spa/almacen/ingresos",
            name: "alm.ingresos",
            component: require('./views/ingresos/Index.vue').default,
            props: { clave: "ALMALM" },
        },
    ]
};

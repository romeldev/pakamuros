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
            props: { clave: "OXPRESC" },
        },
        {
            path: "/spa/almacen/migracion",
            name: "alm.migracion",
            component: require('./views/migracion/Index.vue').default,
            props: { clave: "OXPRESC" },
        },
        {
            path: "/spa/almacen/inventario",
            name: "alm.inventario",
            component: require('./views/inventario/Index.vue').default,
            props: { clave: "OXPRESC" },
        },
        {
            path: "/spa/almacen/ingresos",
            name: "alm.ingresos",
            component: require('./views/ingresos/Index.vue').default,
            props: { clave: "OXPRESC" },
        },
        {
            path: "/spa/almacen/movimientos",
            name: "alm.movimientos",
            component: require('./views/movimientos/Index.vue').default,
            props: { clave: "OXPRESC" },
        },
    ]
};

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
            path: "/spa/almacen/inventario",
            name: "alm.inventario",
            component: require('./views/inventario/Index.vue').default,
            props: { clave: "ALMINV" },
        },
        {
            path: "/spa/almacen/ingresos",
            name: "alm.ingresos",
            component: require('./views/ingresos/Index.vue').default,
            props: { clave: "ALMING" },
        },
        {
            path: "/spa/almacen/movimientos",
            name: "alm.movimientos",
            component: require('./views/movimientos/Index.vue').default,
            props: { clave: "ALMMOV" },
        },
        {
            path: "/spa/almacen/solicitudes",
            name: "alm.solicitudes",
            component: require('./views/solicitudes/Index.vue').default,
            props: { clave: "ALMSOL" },
        },
        {
            path: "/spa/almacen/saldos",
            name: "alm.saldos",
            component: require('./views/saldos/Index.vue').default,
            props: { clave: "ALMSAL" },
        },
    ]
};

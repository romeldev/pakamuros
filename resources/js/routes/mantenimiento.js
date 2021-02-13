export const mantenimiento = {
    path: "/spa",
    name: "homeSG",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/mantenimiento/usuarios",
            name: "mantenimiento-usuarios",
            component: require('../views/mantenimiento/usuarios/Index.vue').default,
        },
        {
            path: "/spa/mantenimiento/facturacion-catalogo-servicios",
            name: "mantenimiento-facturacion-catalogo-servicios",
            component: require('../views/mantenimiento/catalogoServicio/Index.vue').default,
        },
    ]
};

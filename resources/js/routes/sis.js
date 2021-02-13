export const sisRoutes = {
    path: "/spa",
    name: "homeSis",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/sis/mantenimiento",
            name: "mantenimiento-asegurado",
            component: require('../views/sis/Index.vue').default,
        },
    ]
};

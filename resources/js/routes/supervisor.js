export const supervisor = {
    path: "/spa",
    name: "homeSPV",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/supervisor/usuarios",
            name: "supervisor-usuarios",
            component: require('../views/supervisor/Index.vue').default,
        },
    ]
};

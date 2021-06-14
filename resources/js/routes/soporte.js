export const soporteRoutes = {
    path: "/spa",
    name: "homeSoporte",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/soporte/reprogramacion",
            name: "soporte.reprogramacion",
            component: require('../views/soporte/Reprogramacion.vue').default,
        },
    ]
};

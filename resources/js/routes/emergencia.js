export const emergenciaRoutes = {
    path: "/spa",
    name: "homeEmergencia",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/emergencia/orden_medica",
            name: "orden_medica",
            component: require('../views/emergencia/orden_medica/Index').default,
        },
    ]
};

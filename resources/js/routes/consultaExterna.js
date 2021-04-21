export const consultaExternaRoutes = {
    path: "/spa",
    name: "homeConsultaExterna",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/consulta_externa/atencion_medica",
            name: "atencion_medica",
            component: require('../views/consulta_externa/atencion_medica/Index').default,
        },
    ]
};

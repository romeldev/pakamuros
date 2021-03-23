export const reportRoutes = {
    path: "/spa",
    name: "homeReport",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/report/hc/solicitudes",
            name: "report-hc-solicitudes",
            component: require('../views/reportes/hc/Solicitudes.vue').default,
        },
    ]
};

export const configuracionRoutes = {
    path: "/spa",
    name: "homeConfiguracion",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/configuracion/migracion-tarifario",
            name: "migracion-tarifario",
            component: require('../views/configuracion/MigracionTarifario.vue').default,
        },
    ]
};

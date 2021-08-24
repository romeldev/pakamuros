export const oxigenoRoutes = {
    path: "/spa",
    name: "homeOxigeno",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/oxigeno/gestion-contenedor",
            name: "gestion-contenedor",
            component: require('../views/oxigeno/GestionContenedor.vue').default,
        },
        {
            path: "/spa/oxigeno/trasiego",
            name: "trasiego",
            component: require('../views/oxigeno/Trasiego').default,
        },
        {
            path: "/spa/oxigeno/registro-consumo",
            name: "registro-consumo",
            component: require('../views/oxigeno/RegistroConsumo.vue').default,
        },
        {
            path: "/spa/oxigeno/registro-ingreso",
            name: "registro-ingreso",
            component: require('../views/oxigeno/RegistroIngreso').default,
        },
        {
            path: "/spa/oxigeno/produccion",
            name: "produccion",
            component: require('../views/oxigeno/produccion/Produccion').default,
        },
        {
            path: "/spa/oxigeno/prescripcion",
            name: "prescripcion",
            component: require('../views/oxigeno/produccion/Prescripcion').default,
        },
        {
            path: "/spa/oxigeno/reportes",
            name: "reportes",
            component: require('../views/oxigeno/Reporte').default,
        },
        {
            path: "/spa/oxigeno/movimiento-contenedor",
            name: "ox-movimiento-contenedor",
            component: require('../views/oxigeno/movimientoContenedor').default,
            props: { clave: "OXMC" },
        },
        {
            path: "/spa/oxigeno/reportes/movimientos-contenedores",
            name: "ox-reportes-mov-cont",
            component: require('../views/oxigeno/Reportes/MovimientosContenedor').default,
        },
    ]
};

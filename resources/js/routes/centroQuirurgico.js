export const CQRoutes = {
    path: "/spa",
    name: "homeCQ",
    //redirect: "/spa/laboratorio/orden",
    component: () =>
        import("../layouts/Dashboard.vue"),
    children: [
        {
            path: "/spa/cq/solicitud/sala-operaciones",
            name: "CQ-solicitud-sala-operaciones",
            component: require('../views/centro quirurgico/orden pre operatoria/SolicitudSalaOperaciones.vue').default,
        },
    ]
};

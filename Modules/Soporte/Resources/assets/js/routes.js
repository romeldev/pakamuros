export default [
    {
        path: "/spa/sis/mantenimiento",
        name: "mantenimiento-asegurado",
        component: require('./views/sis/Index.vue').default,
        props: { clave: "SORC" },
    },
    {
        path: "/spa/soporte/reprogramacion",
        name: "soporte.reprogramacion",
        component: require('./views/reprogramacion/Index.vue').default,
        props: { clave: "SOSIS" },
    },
    {
        path: "/spa/soporte/solicitud",
        name: "soporte.solicitud",
        component: require('./views/solicitud/Index.vue').default,
        props: { clave: "SOSOL" },
    },
    {
        path: "/spa/soporte/impresoras",
        name: "soporte.impresoras",
        component: require('./views/PrinterView.vue').default,
    },
    {
        path: "/spa/soporte/sis_atencion_fix",
        name: "soporte.sis_atencion_fix",
        component: require('./views/FixAtencionSisView.vue').default,
    },

    {
        path: "/spa/soporte/discriminar-med-ins",
        name: "soporte.discriminar_med_ins",
        component: require('./views/discriminar_med_ins.vue').default,
    },

    {
        path: "/spa/soporte/update",
        name: "soporte.update",
        component: require('./views/UpdateView.vue').default,
    },
];

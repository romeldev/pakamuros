export default [
    {
        path: "/spa/epi/diabetes",
        name: "epi.diabetes",
        component: require('@moduleEpi/views/diabetes/DiabetesView.vue').default,
    },
    {
        path: "/spa/epi/diabetes/registro/:id",
        component: require('@moduleEpi/views/diabetes/DiabetesPanelView.vue').default,
        children: [
            {
                path: "",
                redirect: "resumen",
                name: "epi.diabetes.resumen.index",
            },
            {
                path: "resumen",
                name: "epi.diabetes.resumen",
                component: require('@moduleEpi/views/diabetes/ResumenView.vue').default,
            },
            {
                path: "control",
                name: "epi.diabetes.control",
                component: require('@moduleEpi/views/diabetes/ResumenView.vue').default,
            },
            {
                path: "laboratorio",
                name: "epi.diabetes.laboratorio",
                component: require('@moduleEpi/views/diabetes/ResumenView.vue').default,
            },
            {
                path: "comorbilidades",
                name: "epi.diabetes.comorbilidades",
                component: require('@moduleEpi/views/diabetes/ResumenView.vue').default,
            },
            {
                path: "complicaciones",
                name: "epi.diabetes.complicaciones",
                component: require('@moduleEpi/views/diabetes/ResumenView.vue').default,
            },
            {
                path: "tratamiento",
                name: "epi.diabetes.tratamiento",
                component: require('@moduleEpi/views/diabetes/ResumenView.vue').default,
            },
            {
                path: "aprobacion",
                name: "epi.diabetes.aprobacion",
                component: require('@moduleEpi/views/diabetes/ResumenView.vue').default,
            },
        ],
    },
];

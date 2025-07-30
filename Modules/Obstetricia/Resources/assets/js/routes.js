export default [
    // {
    //     path: "/spa/Obstetricia/camas",
    //     name: "enfermeria.camas",
    //     component: require('@moduleEnfermeria/views/camas').default,
    // },

    {
        path: "/spa/obstetricia/atenciones",
        name: "obstetricia.atenciones",
        component: require('@moduleObstetricia/views/atenciones').default,
    },

   

    // ANTENCION
    {
        path: "/spa/obstetricia/atencion/:id",
        component: require('./views/atencion/index.vue').default,
        children: [
            {
                path: "",
                redirect: "signos",
                name: "obstetricia.atencion.index",
            },
            {
                path: "signos",
                name: "obstetricia.atencion.signos",
                component: require('@moduleObstetricia/views/atencion/signos').default,
            },
            {
                path: "notas",
                name: "obstetricia.atencion.notas",
                component: require('@moduleObstetricia/views/atencion/notas').default,
            },
            {
                path: "balance-hidrico",
                name: "obstetricia.atencion.balance-hidrico",
                component: require('@moduleObstetricia/views/atencion/balance-hidrico').default,
            },
           
           
        ]
    },
];

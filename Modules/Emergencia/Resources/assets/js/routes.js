export default [
    {
        path: "/spa/emergencia/orden_medica",
        name: "orden_medica",
        component: require('./views/orden_medica/Index').default,
    },
    {
        path: "/spa/emergencia/admision",
        name: "emer.admision",
        component: require('@moduleEmer/views/admision/Index').default,
    },

    {
        path: "/spa/emergencia/admision/registrar",
        name: "emer.registrar",
        component: require('@moduleEmer/views/admision/components/registrar/Index').default,
    },

    {   //OK
        path: "/spa/emergencia/pacientes",
        name: "emer.pacientes",
        component: require('@moduleEmer/views/pacientes/Index').default,
    },

    {   //OK
        path: "/spa/emergencia/atenciones",
        name: "emer.atenciones",
        component: require('@moduleEmer/views/atenciones/Index').default,
    },

    {   //OK
        path: "/spa/emergencia/atenciones/:id/estancias",
        name: "emer.estancias",
        component: require('@moduleEmer/views/estancias').default,
    },

    {   //OK
        path: "/spa/emergencia/atenciones/:id/consulta",
        name: "emer.consulta",
        component: require('@moduleEmer/views/consulta').default,
    },

    {   //OK
        path: "/spa/emergencia/triajes",
        name: "emer.triajes",
        component: require('@moduleEmer/views/triajes').default,
    },

    {
        path: "/spa/emergencia/example",
        name: "emer.example",
        component: require('@moduleEmer/views/admision/Example').default,
    },
];

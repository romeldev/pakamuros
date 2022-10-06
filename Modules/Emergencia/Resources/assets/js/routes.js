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
        name: "emer.admision",
        component: require('@moduleEmer/views/admision/components/registrar/Index').default,
    },

    {
        path: "/spa/emergencia/paciente",
        name: "emer.paciente",
        component: require('@moduleEmer/views/paciente/Index').default,
    },

    {
        path: "/spa/emergencia/example",
        name: "emer.admision",
        component: require('@moduleEmer/views/admision/Example').default,
    },
];

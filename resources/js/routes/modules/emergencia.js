export default [
    {
        path: "/spa/emergencia/orden_medica",
        name: "orden_medica",
        component: require('../../views/emergencia/orden_medica/Index').default,
    },
    {
        path: "/spa/emergencia/admision",
        name: "emer.admision",
        component: require('../../views/emergencia/admision/Index').default,
    },
];

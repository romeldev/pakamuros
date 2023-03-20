export default [
    {
        path: "/spa/interconsultas",
        name: "interconsultas",
        component: require('../../views/interconsulta/index.vue').default,
    },

    {
        path: "/spa/interconsultas/solicitudes",
        name: "interconsultas.solicitudes",
        component: require('../../views/interconsulta/solicitudes.vue').default,
    },
    {
        path: "/spa/interconsultas/respuestas",
        name: "interconsultas.respuestas",
        component: require('../../views/interconsulta/respuestas.vue').default,
    },
];

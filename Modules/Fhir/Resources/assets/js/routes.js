export default [
    {
        path: "/spa/renhice/renhice-atenciones",
        name: "fhir.renhice-atenciones",
        component: require('./views/renhice_pacientes.vue').default,
    },
    {
        path: "/spa/fhir/renhice-pacientes",
        name: "fhir.renhice-pacientes",
        component: require('./views/renhice_pacientes.vue').default,
    },
];

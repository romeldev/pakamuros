export default [
    {
        path: "/spa/general/diagnosticos",
        name: "general.diagnosticos",
        component: require('./views/diagnosticos.vue').default,
        // props: { clave: "Empleado" },
    },
    {
        path: "/spa/general/upsdepartamento",
        name: "general.upsdepartamento",
        component: require('./views/UpsDepartamentoHospital.vue').default,
    },
];

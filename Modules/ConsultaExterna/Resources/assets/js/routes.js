export default [
    {
        path: "/spa/ce/atencion_medica",
        name: "ce.atencion_medica",
        component: require('./views/atencion_medica/Index').default,
        props: { clave: "BS" },
    },
    {
        path: "/spa/consulta_externa/atencion_medica",
        name: "atencion_medica",
        component: require('./views/atencion_medica/Index').default,
    },
];

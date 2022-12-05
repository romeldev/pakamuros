export default [
    {
        path: "/spa/caja/gestion",
        name: "caja.gestion",
        component: require('./views/gestion/Index').default,
        props: { clave: "GestionCaja" },
    },
];

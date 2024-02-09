export default [
    {
        path: "/spa/refcon/referencias",
        name: "refcon.referencias",
        component: require('./views/referencias.vue').default,
    },
    {
        path: "/spa/refcon/contrareferencias",
        name: "refcon.contrareferencias",
        component: require('./views/contrareferencias.vue').default,
    },
];

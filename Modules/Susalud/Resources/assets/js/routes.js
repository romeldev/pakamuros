export default [
    {
        path: "/spa/susalud/acreditaciones",
        name: "susalud.acreditaciones",
        component: require('./views/acreditaciones.vue').default,
    },
    {
        path: "/spa/susalud/aseguradoras",
        name: "susalud.aseguradoras",
        component: require('./views/aseguradoras.vue').default,
    },
    {
        path: "/spa/susalud/transacciones",
        name: "susalud.transacciones",
        component: require('./views/transacciones.vue').default,
    },
];

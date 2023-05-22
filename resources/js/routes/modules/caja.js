import routesList from '@moduleCaja/routes';
export default [{
    path: "/spa/caja/notacredito",
    name: "caja-notacredito",
    component: require('../../views/caja/NotaCredito.vue').default,
},
{
    path: "/spa/caja/reportes",
    name: "caja-reporte",
    component: require('../../views/caja/reporte/Index.vue').default,
},
...routesList
];

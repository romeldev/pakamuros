export default [
    {
        path: "/spa/laboratorio/orden",
        name: "laboratorio.orden.index",
        component: require('@moduleLab/views/OrdenView.vue').default,
    }, {
        path: "/spa/laboratorio/resultados/:IdOrden",
        name: "laboratorio.orden.resultados",
        component: require('@moduleLab/components/resultados/FormularioResultados.vue').default,
        props: true
    },
];

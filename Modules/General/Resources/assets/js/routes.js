export default [
    {
        path: "/spa/general/diagnosticos",
        name: "general.diagnosticos",
        component: require('./views/diagnosticos.vue').default,
        // props: { clave: "Empleado" },
    },



    {
        path: "/spa/general/bienes-insumos",
        name: "general.bienes-insumos",
        component: require('./views/bienes-insumos.vue').default,
        props: { clave: "CatalogoBienes" },
    },

    {
        path: "/spa/general/catalogo-servicios",
        name: "general.catalogo-servicios",
        component: require('./views/catalogo-servicios.vue').default,
        props: { clave: "FacturacionCatalogoServicios" },
    },
];

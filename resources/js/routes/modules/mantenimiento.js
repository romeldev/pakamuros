export default [
    {
        path: "/spa/mantenimiento/usuarios",
        name: "mantenimiento-usuarios",
        component: require('../../views/mantenimiento/usuarios/Index.vue').default,
    },
    {
        path: "/spa/mantenimiento/facturacion-catalogo-servicios",
        name: "mantenimiento-facturacion-catalogo-servicios",
        component: require('../../views/mantenimiento/catalogoServicio/Index.vue').default,
    },
];

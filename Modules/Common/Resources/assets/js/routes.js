export default [
    {
        path: "/spa/common/seguridad/empleados",
        name: "common.seguridad.empleados",
        component: require('./views/seguridad/empleados.vue').default,
        props: { clave: "Empleado" },
    },
    {
        path: "/spa/common/seguridad/roles",
        name: "common.seguridad.roles",
        component: require('./views/seguridad/roles.vue').default,
        props: { clave: "Roles" },
    },    
    {
        path: "/spa/common/ups",
        name: "common.ups",
        component: require('./views/ups.vue').default,
    },
    {
        path: "/spa/common/servicio",
        name: "common.servicio",
        component: require('./views/servicio.vue').default,
    },
    {    
        path: "/spa/common/punto-carga",
        name: "common.puntoCarga",
        component: require('./views/PuntoCarga.vue').default,
    },
    {
        path: "/spa/common/producto-plan",
        name: "common.productoPlan",
        component: require('./views/TipoFinanciamiento.vue').default,
    },
    {
        path: "/spa/common/fuente-financiamiento",
        name: "common.fuenteFinanciamiento",
        component: require('./views/FuenteFinanciamiento.vue').default,
    },
    {
        path: "/spa/common/consultorios",
        name: "common.consultorios",
        component: require('./views/consultorios.vue').default,
        props: { clave: "Consultorios" },
    },

    {
<<<<<<< HEAD
        path: "/spa/common/estado-cuenta",
        name: "general.estado.cuenta",
        component: require('./views/EstadoCuenta.vue').default,
=======
        path: "/spa/common/establecimientos",
        name: "common.establecimientos",
        component: require('./views/establecimientos.vue').default,
        props: { clave: "Establecimientos" },
>>>>>>> b6dd40bb268b3b5ee41cfe0f814534313faee12c
    },
];

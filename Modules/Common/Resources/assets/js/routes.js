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
        path: "/spa/common/consultorios",
        name: "common.consultorios",
        component: require('./views/consultorios.vue').default,
        props: { clave: "Consultorios" },
    },
];

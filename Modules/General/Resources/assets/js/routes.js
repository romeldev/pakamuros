export default [
    {
        path: "/spa/general/diagnosticos",
        name: "general.diagnosticos",
        component: require('./views/diagnosticos.vue').default,
    },
    {
        path: "/spa/general/bienes-insumos",
        name: "general.bienes-insumos",
        component: require('./views/bienes-insumos.vue').default,
    },
    {
        path: "/spa/general/catalogo-servicios",
        name: "general.catalogo-servicios",
        component: require('./views/catalogo-servicios.vue').default,
        props: { clave: "FacturacionCatalogoServicios" },
    },
    {
        path: "/spa/general/parametros",
        name: "general.parametros",
        component: require('./views/parametros.vue').default,
    },
    {
        path: "/spa/general/sistema",
        name: "general.sistema",
        component: require('./views/sistemaIndex.vue').default,
        props: { clave: "Sistema" },
    },
    {
        path: "/spa/general/consultorios",
        name: "general.consultorios",
        component: require('./views/consultorios.vue').default,
        props: { clave: "FacturacionCatalogoServicios" },
    },
    {
        path: "/spa/general/establecimientos",
        name: "general.establecimientos",
        component: require('./views/establecimientos.vue').default,
        //props: { clave: "FacturacionCatalogoServicios" },
    },
    {
        path: "/spa/general/departamentos",
        name: "general.departamentos",
        component: require('./views/departamentos.vue').default,
        //props: { clave: "FacturacionCatalogoServicios" },
    },
    {
        path: "/spa/general/tareas-programadas",
        name: "general.tareas-programadas",
        component: require('./views/TareaProgramadaView.vue').default,
    },
    {
        path: "/spa/general/tipos-empleados",
        name: "general.tipos-empleados",
        component: require('./views/tipos-empleados.vue').default,
        props: { clave: "TiposEmpleados" },
    },
    {
        path: "/spa/general/gestion-camas",
        name: "general.gestion-camas",
        component: require('./views/gestion-camas.vue').default,
        props: { clave: "TiposEmpleados" },
    },
    {
        path: "/spa/general/catalogo-especialidades",
        name: "general.catalogo-especialidades",
        component: require('./views/catalogo-especialidades.vue').default,
        props: { clave: "CatalogoEspecialidades" },
    },
    {
        path: "/spa/general/transacciones",
        name: "general.transacciones",
        component: require('./views/TransaccionView').default,
    },
];

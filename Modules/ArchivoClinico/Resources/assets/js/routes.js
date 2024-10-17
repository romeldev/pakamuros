export default [
    {
        path: "/spa/archivo/pacientes",
        name: "archivo.pacientes",
        component: require('@moduleArchivo/views/pacientes').default,
    },
    {
        path: "/spa/archivo/archivero",
        name: "archivo.archivero",
        component: require('@moduleArchivo/views/ArchiveroView').default,
    },
    {
        path: "/spa/archivo/cita-asignada",
        name: "archivo.cita-asignada",
        component: require('@moduleArchivo/views/CitaAsignadaView').default,
    },
    {
        path: "/spa/archivo/antiguas",
        name: "archivo.antiguas",
        component: require('@moduleArchivo/views/HCAntiguasView').default,
    },
    {
        path: "/spa/archivo/antiguas/:id",
        name: "archivo.antiguas.id",
        props: true,
        component: require('@moduleArchivo/components/hcAntiguas/VisorRegistros').default,
    },
    {
        path: "/spa/archivo/informatizado",
        name: "archivo.informatizado",
        component: require('@moduleArchivo/views/HCInformatizadaView').default,
    },
    {
        path: "/spa/archivo/informatizado/:id",
        component: require('@moduleArchivo/views/HCRegistroView').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "archivo.informatizado.index",
            },
            {
                path: "filiacion",
                name: "archivo.informatizado.filiacion",
                component: require('@moduleArchivo/views/atencion/Filiacion').default,
            },
            {
                path: "registro",
                name: "archivo.informatizado.registro",
                component: require('@moduleArchivo/views/atencion/Ordenes').default,
            },
            {
                path: "resultados",
                name: "archivo.informatizado.resultados",
                component: require('@moduleArchivo/views/atencion/Resultados').default,
            },
        ]
    },
    {
        path: "/spa/archivo/movimiento-hc",
        name: "archivo.movimientohc",
        component: require('./views/HCMovimiento.vue').default,
    },
    {
        path: "/spa/archivo/archivero-hc",
        name: "archivo.archiverohc",
        component: require('./views/HCArchivero.vue').default,
    },
    {
        path: "/spa/archivo/paciente-nn",
        name: "archivo.pacienteNN",
        component: require('./components/pacienteNN/Index.vue').default,
    },
    {
        path: "/spa/archivo/seguimiento",
        name: "archivo.seguimiento",
        component: require('./views/Seguimiento.vue').default,
    },
    {
        path: "/spa/archivo/centralizado",
        name: "archivo.centralizado",
        component: require('./views/centralizado.vue').default,
    },
];

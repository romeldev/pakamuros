export default [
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
                redirect: "registro",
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
                path: "solicitudes",
                name: "archivo.informatizado.solicitudes",
                component: require('@moduleArchivo/views/atencion/Ordenes').default,
            },
            {
                path: "interconsultas",
                name: "archivo.informatizado.interconsultas",
                component: require('@moduleArchivo/views/atencion/Ordenes').default,
            },
            {
                path: "terapias",
                name: "archivo.informatizado.terapias",
                component: require('@moduleArchivo/views/atencion/Ordenes').default,
            },
        ]
    },
];

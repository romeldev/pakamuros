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
        path: "/spa/archivo/buscador",
        name: "archivo.buscador",
        component: require('@moduleArchivo/views/BuscadorHCView').default,
    },
];

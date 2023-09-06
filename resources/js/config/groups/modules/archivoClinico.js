export default {
    icon: "img-archivador",
    clave: "KA",
    title: "Archivo Clínico",
    items: [
        {
            icon: "mdi-text-box-check-outline",
            title: "Asignación de HC",
            to: { name: "archivo.archivero" },
            clave: "Archivero",
        },
        {
            icon: "mdi-text-box-check-outline",
            title: "Citas Asignadas",
            to: { name: "archivo.cita-asignada" },
            clave: "MovimientoHistoria",
        },
        {
            icon: "mdi-magnify",
            title: "Buscador",
            to: { name: "archivo.buscador" },
            clave: "MovimientoHistoria",
        },
    ],
};

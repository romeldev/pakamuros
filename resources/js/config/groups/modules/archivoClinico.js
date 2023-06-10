export default {
    icon: "img-archivador",
    clave: "CQ",
    title: "Archivo Clínico",
    items: [
        {
            icon: "mdi-text-box-check-outline",
            title: "Asignación de HC",
            to: { name: "archivo.archivero" },
            clave: "SalaOp",
        },
        {
            icon: "mdi-text-box-check-outline",
            title: "Citas Asignadas",
            to: { name: "archivo.cita-asignada" },
            clave: "SalaOp",
        },
    ],
};

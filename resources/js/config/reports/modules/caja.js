export default {
    icon: "mdi-file-document",
    clave: "ECONOMIA",
    title: "Caja",
    color: "",
    items: [
        {
            icon: "mdi-file-document",
            title: "Reporte Detallado",
            to: {
                name: "caja.comprobante.detalle",
            },
            clave: "ID_ConsolidadoServ",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Reporte Diario",
            to: {
                name: "caja-reporte",
            },
            clave: "ID_ParteDiario",
            color: "",
        },
    ],
};

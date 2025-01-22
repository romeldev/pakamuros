export default {
    icon: "mdi-file-document",
    clave: "ECONOMIA",
    title: "Caja",
    color: "",
    items: [
        {
            icon: "mdi-file-document",
            title: "Reporte caja diario",
            to: {
                name: "caja-reporte",
            },
            clave: "ID_ParteDiario",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Reporte detallado",
            to: {
                name: "caja.comprobante.detalle",
            },
            clave: "ID_ConsolidadoServ",
            color: "",
        },
    ],
};

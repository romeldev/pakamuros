export default {
    icon: "mdi-file-document",
    clave: "CONSULTA EXTERNA",
    title: "Consulta Externa",
    color: "",
    items: [
        {
            icon: "mdi-file-document",
            title: "Ordenes Medicas",
            to: {
                name: "ce.ordenes",
            },
            clave: "ID_EgresosConsultaExterna(Epicrisis)",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Imprime Formato HIS",
            to: {
                name: "externa.reportes.his",
            },
            clave: "ID_EgresosConsultaExterna(Epicrisis)",
            color: "",
        },
    ],
};

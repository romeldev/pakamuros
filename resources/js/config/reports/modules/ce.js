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
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
        {
            icon: "mdi-file-document-multiple",
            title: "Disponibilidad de Citas",
            to: { name: "prog.reporte.progMedica"},
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
        {
            icon: "mdi-file-document-multiple",
            title: "Configurar His",
            to: { name: "externa.reportes.hisConfig"},
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Imprime Formato HIS 2",
            to: {
                name: "externa.reportes.his2",
            },
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
    ],
};

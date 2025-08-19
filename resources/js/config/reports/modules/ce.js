export default {
    icon: "mdi-file-document",
    clave: "CONSULTA EXTERNA",
    title: "Consulta Externa",
    color: "",
    items: [
        {
            icon: "mdi-file-document",
            title: "Citas Solicitadas",
            to: { name: "report-hc-solicitudes" },
            clave: "ID_EgresosConsultaExterna(Epicrisis)", //ID_HCSOLICPORSERV clave de archivo clinico
            color: "",
        },
        /* {
            icon: "mdi-file-document",
            title: "Imprime Formato HIS",
            to: {
                name: "externa.reportes.his",
            },
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        }, */
        {
            icon: "mdi-file-document-multiple",
            title: "Disponibilidad de Citas",
            to: { name: "prog.reporte.progMedica"},
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Órdenes Médicas",
            to: {
                name: "ce.ordenes",
            },
            clave: "ID_EgresosConsultaExterna(Epicrisis)",
            color: "",
        },
    //    {
    //         icon: "mdi-file-document-multiple",
    //         title: "Reporte de Citas",
    //         to: { name: "externa.reportes.citas"},
    //         clave: "ID_ImprimeFormatoHIS",
    //         color: "",
    //     },
    ],
};

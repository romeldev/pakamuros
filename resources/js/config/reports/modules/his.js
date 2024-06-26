export default {
    icon: "mdi-file-document",
    clave: "CONSULTA EXTERNA",
    title: "His Programas",
    color: "",
    items: [
        {
            icon: "mdi-file-document-multiple",
            title: "Hisear Atenciones",
            to: { name: "externa.reportes.hisConfig"},
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
        {
            icon: "mdi-file-document-multiple",
            title: "Atenciones Hiseadas",
            //to: { name: "his.atenciones"},
            to: { name: "externa.reportes.his.atenciones"},
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Imprime Formato HIS",
            to: {
                name: "externa.reportes.his2",
            },
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
    ],
};

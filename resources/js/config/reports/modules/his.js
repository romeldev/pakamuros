export default {
    icon: "mdi-file-document",
    clave: "CONSULTA EXTERNA",
    title: "His Programas",
    color: "",
    items: [
        {
            icon: "mdi-file-document-multiple",
            title: "Hisear Atenciones",
            to: { name: "his.reportes.config"},
            clave: "ID_ImprimeFormatoHIS", //ID_HIS_PROGRAMAS
            color: "",
        },
        {
            icon: "mdi-file-document-multiple",
            title: "Atenciones Hiseadas",
            to: { name: "his.reportes.atenciones"},
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Imprime Formato HIS",
            to: { name: "his.reportes"},
            clave: "ID_ImprimeFormatoHIS",
            color: "",
        },
    ],
};

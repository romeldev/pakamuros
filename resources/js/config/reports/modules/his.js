export default {
    icon: "mdi-file-document",
    clave: "HIS",
    title: "His Programas",
    color: "",
    items: [
        {
            icon: "mdi-file-document-multiple",
            title: "Hisear Atenciones",
            to: { name: "his.reportes.config"},
            //to: { name: "externa.reportes.hisConfig"},
            clave: "ID_HIS_PROGRAMAS",
            color: "",
        },
        {
            icon: "mdi-file-document-multiple",
            title: "Atenciones Hiseadas",
            //to: { name: "his.atenciones"},
            to: { name: "his.reportes.atenciones"},
            //to: { name: "externa.reportes.his.atenciones"},
            clave: "ID_HIS_PROGRAMAS",
            color: "",
        },
        {
            icon: "mdi-file-document",
            title: "Imprime Formato HIS",
            to: { name: "his.reportes"},
            //to: { name: "externa.reportes.his2"},
            clave: "ID_HIS_PROGRAMAS",
            color: "",
        },
    ],
};

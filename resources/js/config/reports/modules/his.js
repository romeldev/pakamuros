export default {
    icon: "mdi-file-document",
    clave: "HIS",
    title: "HIS",
    color: "",
    items: [
        /*{
            icon: "mdi-file-document-multiple",
            title: "Hisear Atenciones",
            to: { name: "his.reportes.config"},
            clave: "ID_HojaHISCitados", //ID_HIS_PROGRAMAS
            color: "",
        },*/
        {
            icon: "mdi-file-document-multiple",
            title: "Hoja HIS",
            to: { name: "his.reportes.atenciones"},
            clave: "ID_HojaHIS",
            color: "",
        },

        {
            icon: "mdi-file-document-multiple",
            title: "Hoja HIS Odonto",
            to: { name: "his.reportes.odonto"},
            clave: "ID_HojaHIS",
            color: "",
        },

        {
            icon: "mdi-file-document-multiple",
            title: "Productividad",
            to: { name: "his.reportes.productividad"},
            clave: "ID_ProductividadHIS",
            color: "",
        },
        /*{
            icon: "mdi-file-document",
            title: "Imprime Formato HIS",
            to: { name: "his.reportes"},
            clave: "ID_HojaHISCitados",
            color: "",
        },*/
    ],
};

export default {
    icon: "mdi-file-document-outline",
    clave: "KX",
    title: "Procedimientos",
    items: [
        {
            // icon: "mdi-file-document-arrow-right",
            icon: "mdi-home-thermometer",
            title: "Tópico",
            to: { name: "topico.atenciones" },
            clave: "AtencionesCE",
        },
        
        {
            icon: "mdi-clipboard-account-outline",
            title: "Ambulatorio",
            to: {name: "procedimiento.atenciones"},
            clave: "AtencionesCE",
        },
        
    ],
};

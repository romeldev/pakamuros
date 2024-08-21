export default {
    // icon: "img-doctor-paciente",
     icon: "mdi-account-group",
    clave: "KX",
    title: "Consulta Externa",
    items: [
        {
            // icon: "mdi-calendar",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Citas",
            to: {name: "externa.citas"},
            clave: "AdmisionCE",
        },
        {
            // icon: "mdi-clipboard-account-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Atenciones",
            to: {name: "externa.atenciones"},
            clave: "AtencionesCE",
        },
        // {
        //     icon: "mdi-tooth-outline",
        //     title: "Odontología",
        //     to: {name: "ce.odonto"},
        //     clave: "AtencionesCE",
        // },
        {
            // icon: "mdi-heart-pulse",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Triajes",
            to: {name: "ce.triajes"},
            clave: "AtencionesTriaje",
        },
    ],
};

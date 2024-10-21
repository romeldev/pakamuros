export default {
    // icon: "img-doctor-paciente",
     icon: "mdi-account-group",
    clave: "KX",
    title: "Consulta Externa",
    items: [
        // {
        //     icon: "mdi-calendar",
        //     // icon: "mdi-checkbox-blank-circle-outline",
        //     // icon: "mdi-check-bold",
        //     title: "Citas A Admision",
        //     to: {name: "externa.citas"},
        //     clave: "AdmisionCE ",
        // },
        {
            icon: "mdi-stethoscope",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Triajes",
            to: {name: "ce.triajes"},
            clave: "AtencionesTriaje",
        },
        {
            icon: "mdi-clipboard-account-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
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

    ],
};

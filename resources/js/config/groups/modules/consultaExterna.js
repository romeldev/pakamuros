export default {
    icon: "mdi-cash-register",
    clave: "KX",
    title: "Consulta Externa",
    items: [
        {
            icon: "mdi-account-tie-outline",
            title: "Atenciones médicas",
            to: {name: "ce.atencion_medica"},
            clave: "AtencionesCE",
        },
        {
            icon: "mdi-tooth-outline",
            title: "Odontología",
            to: {name: "ce.odonto"},
            clave: "AdmisionCE",
        },
    ],
};

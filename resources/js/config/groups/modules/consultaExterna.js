export default {
    icon: "img-doctor-paciente",
    clave: "KX",
    title: "Consulta Externa",
    items: [
        {
            icon: "mdi-clipboard-account-outline",
            title: "Atenciones",
            to: {name: "externa.atenciones"},
            clave: "AtencionesCE",
        },
        {
            icon: "mdi-tooth-outline",
            title: "Odontología",
            to: {name: "ce.odonto"},
            clave: "AdmisionCE",
        },
        {
            icon: "mdi-heart-pulse",
            title: "Triajes",
            to: {name: "ce.triajes"},
            clave: "AtencionesTriaje",
        },
        {
            icon: "mdi-chart-bell-curve",
            title: "Demanda Insatisfecha",
            to: {name: "ce.demanda"},
            clave: "AtencionesTriaje",
        },
    ],
};

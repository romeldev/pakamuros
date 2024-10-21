export default {
    icon: "img-ce",
    clave: "KX",
    title: "Admisión",
    items: [
        {
            icon: "mdi-calendar",
            title: "Citas",
            to: {name: "externa.citas"},
            clave: "AdmisionCE",
        },
        {
            icon: "mdi-account-arrow-right-outline",
            title: "Emergencia",
            to: { name: "emer.admisiones" },
            clave: "AdmisionConsultorioEmerg",
        },
    ],
};

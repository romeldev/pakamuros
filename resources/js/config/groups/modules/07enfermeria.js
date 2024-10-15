export default {
    icon: "img-nurse",
    clave: "EN",
    title: "Enfermería",
    items: [
        {
            icon: "mdi-bed",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Recepcion Camas",
            to: { name: "enfermeria.camas" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-clipboard-account-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Atenciones",
            to: { name: "enfermeria.atenciones" },
            clave: "GestionCama",
        },

        {
            icon: "mdi-clipboard-account-outline",
            title: "Turnos",
            to: { name: "enfermeria.atenciones" },
            clave: "GestionCama",
        },
    ],
};

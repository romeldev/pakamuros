export default {
    icon: "img-nurse",
    clave: "EN",
    title: "Enfermería",
    items: [
        {
            // icon: "mdi-bed",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Recepcion Camas",
            to: { name: "enfermeria.camas" },
            clave: "GestionCama",
        },
        {
            // icon: "mdi-clipboard-account-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Atenciones",
            to: { name: "enfermeria.atenciones" },
            clave: "GestionCama",
        },
    ],
};

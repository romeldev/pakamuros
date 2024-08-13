export default {
    icon: "img-nurse",
    // icon: "mdi-stethoscope",
    clave: "EN",
    title: "Enfermería",
    items: [
        {
            icon: "mdi-bed",
            title: "Recepcion Camas",
            to: { name: "enfermeria.camas" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-clipboard-account-outline",
            title: "Atenciones",
            to: { name: "enfermeria.atenciones" },
            clave: "GestionCama",
        },
    ],
};

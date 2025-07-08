export default {
    icon: "mdi-human-pregnant",
    clave: "EN",
    title: "Obstetricia",
    items: [
        {
            icon: "mdi-bed-clock",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Préstamo Camas",
            to: { name: "common.camasprestamo" },
            clave: "GestionCama",
        },

        {
            icon: "mdi-clipboard-account-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Atenciones",
            to: { name: "obstetricia.atenciones" },
            //  clave: "GestionCama",
        },
    ],
};

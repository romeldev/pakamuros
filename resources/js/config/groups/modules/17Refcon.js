export default {
    icon: "mdi-alpha-r-circle",
    clave: "RC",
    title: "Refcon",
    items: [
        {
            // icon: "mdi-cloud-arrow-left",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Referencias",
            to: { name: "refcon.referencias" },
            clave: "Referencias",
        },
        {
            // icon: "mdi-cloud-arrow-right",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-arrow-top-right-bottom-left-bold",
            title: "Contrareferencias",
            to: { name: "refcon.contrareferencias" },
            clave: "Contrareferencias",
        },
    ],
};

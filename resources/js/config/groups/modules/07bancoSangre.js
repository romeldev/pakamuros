export default {
    // icon: "img-banco-de-sangre",
    icon: "mdi-blood-bag",
    clave: "bs",
    title: "Banco Sangre",
    items: [
        {
            // icon: "img-consentimiento",
            icon: "mdi-handshake",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Selección de Donante",
            to: { name: "bs.seleccion" },
            clave: "bs.seleccion",
        },
        {
            // icon: "img-gota-de-sangre",
            icon: "mdi-blood-bag",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Banco Sangre",
            to: { name: "bs.ordenes" },
            clave: "BS",
        },

    ],
};

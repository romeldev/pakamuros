export default {
    // icon: "img-banco-de-sangre",
    icon: "mdi-blood-bag",
    clave: "bs",
    title: "Banco Sangre",
    items: [
        {
            icon: "img-consentimiento",
            title: "Selección de Donante",
            to: { name: "bs.seleccion" },
            clave: "bs.seleccion",
        },
        {
            icon: "img-gota-de-sangre",
            title: "Banco Sangre",
            to: { name: "bs.ordenes" },
            clave: "BS",
        },

    ],
};

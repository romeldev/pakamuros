export default {
    icon: "img-config",
    clave: "KG",
    title: "General",
    items: [
        {
            icon: "mdi-loupe",
            title: "Diagnosticos",
            to: { name: "general.diagnosticos" },
            clave: "Diagnosticos",
        },
        {
            icon: "mdi-loupe",
            title: "Ups Hospital",
            to: { name: "general.upsdepartamento" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-loupe",
            title: "Consultorios",
            to: { name: "common.consultorios" },
            clave: "Servicios",
        },
    ],
};

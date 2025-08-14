export default {
    icon: "mdi-radiology-box-outline",
    clave: "IM",
    title: "Imagenología",
    items: [
        {
            icon: "mdi-calendar-month",
            title: "Programación de Estudios",
            to: { name: "img.programacion" },
            clave: "ImagProgramacion",
        },
        {
            icon: "mdi-radiology-box-outline",
            title: "Resultados de Estudios",
            to: { name: "img.estudios" },
            clave: "ImagEstudios",
        },
    ],
};

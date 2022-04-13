export default {
    icon: "mdi-flask",
    clave: "LA",
    title: "Laboratorio",
    items: [
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Ordenes",
            to: { name: "laboratorio.orden.index" },
            clave: "OrdenesPatologia",
        },
        {
            icon: "mdi-xamarin-outline",
            title: "Anatomia Patológica",
            to: { name: "anatomiaPatologica.orden.index" },
            clave: "OrdenesPatologia",
        },
        /* {
                        icon: "mdi-clipboard-edit-outline",
                        title: "Reportes",
                        to: { name: "laboratorio.orden.reportes" },
                        clave: "specialItem",
                      },*/
        {
            icon: "mdi-account-outline",
            title: "Personal",
            to: { name: "personal-index" },
            clave: "restringido",
        },
        {
            icon: "mdi-notebook-outline",
            title: "Plantillas",
            to: { name: "examen-plantillas" },
            clave: "LabPlantillas",
        },
        {
            icon: "mdi-test-tube",
            title: "Pruebas",
            to: { name: "items-plantilla" },
            clave: "LabPlantillas",
        },
        {
            icon: "mdi-test-tube",
            title: "Banco Sangre",
            to: { name: "bs.donante" },
            clave: "LabPlantillas",
        },
        {
            icon: "mdi-test-tube",
            title: "Ordenes",
            to: { name: "bs.ordenes" },
            clave: "LabPlantillas",
        },
    ],
};

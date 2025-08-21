export default {
    icon: "mdi-flask",
    clave: "LA",
    title: "Laboratorio",
    items: [
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Órdenes",
            to: { name: "laboratorio.orden.index" },
            clave: "OrdenesPatologia",
        },
        // {
        //     icon: "mdi-notebook-outline",
        //     title: "Plantillas",
        //     to: { name: "examen-plantillas" },
        //     clave: "LabPlantillas",
        // },
        {
            icon: "mdi-clipboard-check-outline",
            title: "Exámenes",
            to: { name: "lab.plantilla.examen" },
            clave: "LabPlantillas",
        },
        // {
        //     icon: "mdi-test-tube",
        //     title: "Pruebas",
        //     to: { name: "items-plantilla" },
        //     clave: "LabPlantillas",
        // },
        {
            icon: "mdi-test-tube",
            title: "Pruebas",
            to: { name: "lab.plantilla.prueba" },
            clave: "LabPlantillas",
        },
        {
            icon: "mdi-cogs",
            title: "Carga FUA",
            to: {name:"laboratorio.cargafua"},
            clave: "LabPlantillas",
        },
    ],
};

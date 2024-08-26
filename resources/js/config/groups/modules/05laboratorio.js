export default {
    icon: "mdi-flask",
    clave: "LA",
    title: "Laboratorio",
    items: [
        {
            // icon: "mdi-clipboard-edit-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Ordenes",
            to: { name: "laboratorio.orden.index" },
            clave: "OrdenesPatologia",
        },
        /* {
            icon: "mdi-xamarin-outline",
            title: "Anatomía Patológica",
            to: { name: "anatomiaPatologica.orden.index" },
            clave: "OrdenesPatologia",
        }, 
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Reportes",
            to: { name: "laboratorio.orden.reportes" },
            clave: "specialItem",
        }, */
        {
            // icon: "mdi-account-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Personal",
            to: { name: "personal-index" },
            clave: "restringido",
        },
        {
            // icon: "mdi-notebook-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Plantillas",
            to: { name: "examen-plantillas" },
            clave: "LabPlantillas",
        },
        {
            // icon: "mdi-test-tube",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Pruebas",
            to: { name: "items-plantilla" },
            clave: "LabPlantillas",
        },
        {
            // icon: "mdi-cogs",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "CargaFua",   
            to: {name:"laboratorio.cargafua"},        
            clave: "LabPlantillas",
        },
    ],
};

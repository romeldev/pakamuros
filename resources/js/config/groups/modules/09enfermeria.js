export default {
    icon: "img-nurse",
    clave: "EN",
    title: "Enfermería",
    items: [
        // {
        //     icon: "mdi-bed",
        //     // icon: "mdi-checkbox-blank-circle-outline",
        //     // icon: "mdi-check-bold",
        //     title: "Asignar Camas",
        //     to: { name: "enfermeria.camas" },
        //     clave: "GestionCama",
        // },
        {
            icon: "mdi-timer",
            title: "Turnos",
            to: { name: "enfermeria.turnos" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-ruler",
            title: "Escalas",
            to: { name: "enfermeria.escala" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-pencil-ruler",
            title: "Sub Escalas",
            to: { name: "enfermeria.subescala" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-arrange-bring-to-front",
            title: "Rangos Sub Escalas",
            to: { name: "enfermeria.rangosubescala" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-table-row",
            title: "Campos Sub Escalas",
            to: { name: "enfermeria.camposubescala" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-numeric",
            title: "Valores de Campos",
            to: { name: "enfermeria.valorcampo" },
            clave: "GestionCama",
        },
        {
            icon: "mdi-clipboard-account-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Atenciones",
            to: { name: "enfermeria.atenciones" },
            clave: "GestionCama",
        },
    ],
};

export default {
    icon: "mdi-database-sync",
    clave: "KA",
    title: "RENHICE",
    items: [
        {
            icon: "mdi-folder-open",
            title: "Atenciones",
            to: { name: "fhir.renhice-atenciones" },
        },
        {
            icon: "mdi-account-multiple",
            title: "Pacientes",
            to: { name: "fhir.renhice-pacientes" },
        },
    ],
};

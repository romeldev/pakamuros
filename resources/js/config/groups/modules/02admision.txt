export default {
    // icon: "img-doctor-paciente",
    icon: "img-ce",
    clave: "KX",
    title: "Admisión",
    items: [
        {
            icon: "mdi-calendar",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Citas CE",
            to: {name: "externa.citas"},
            clave: "AdmisionCE",
        },
        {
            icon: "mdi-file-document-outline",
            title: "Emergencia",
            to: { name: "emer.admisiones" },
            clave: "AdmisionConsultorioEmerg",
        },
    ],
};
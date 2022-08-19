export default {
    icon: "mdi-hospital-box",
    clave: "KH",
    title: "Hospitalización",
    items: [
        {
            icon: "mdi-file-document-outline",
            title: "Ordenes de hospitalización",
            to: { name: "hospitalizacion.orden" },
            clave: "KH.OH",
        },
        {
            icon: "mdi-file-document-outline",
            title: "Admision",
            to: { name: "hospitalizacion.admision" },
            clave: "AdmisionHospitalizacion",
        },
        {
            icon: "mdi-doctor",
            title: "Enfermería",
            to: { name: "hospitalizacion.enfermeria" },
            clave: "EnfermeriaHospitalizacion",
        },
        {
            icon: "mdi-bed",
            title: "Camas",
            to: { name: "hospitalizacion.camas" },
            clave: "CamasHospitalizacion",
        },
    ],
};

export default {
    icon: "mdi-hospital-box",
    clave: "KH",
    title: "Hospitalización",
    items: [
        {
            // icon: "img-solicitud-hosp",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Solicitudes Hosp.",
            to: { name: "hospitalizacion.orden" },
            clave: "KH.OH",
        },
        {
            // icon: "mdi-file-document-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Admisión",
            to: { name: "hospitalizacion.admision"},
            clave: "AdmisionHospitalizacion",
        },
        {
            // icon: "mdi-doctor",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Enfermería",
            to: { name: "hospitalizacion.enfermeria" },
            clave: "EnfermeriaHospitalizacion",
        },
        {
            // icon: "mdi-bed",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Camas",
            to: { name: "hospitalizacion.camas" },
            clave: "CamasHospitalizacion",
        },
    ],
};

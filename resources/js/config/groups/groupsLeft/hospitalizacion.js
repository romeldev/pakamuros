export const HospitalizacionGroup = {
    icon: "mdi-hospital-box",
    clave: "KH",
    title: "Hospitalización",
    items: [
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

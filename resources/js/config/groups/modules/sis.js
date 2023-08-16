export default {
    icon: "mdi-alpha-s-circle",
    clave: "SI",
    title: "SIS",
    items: [
        {
            icon: "mdi-file-document-edit-outline",
            title: "Registros de Fuas",
            to: { name: "sis.fua.registros" },
            clave: "Fua",
        },
        {
            icon: "mdi-package",
            title: "Paquetes SOASIS",
            to: { name: "sis.fua.paquetes" },
            clave: "Fua",
        },
        {
            icon: "mdi-file-check-outline",
            title: "Fuas Enviados",
            to: { name: "sis.fua.enviados" },
            clave: "Fua",
        },
        {
            icon: "mdi-file-cancel-outline",
            title: "Fuas Observados",
            to: { name: "sis.fua.observados" },
            clave: "Fua",
        },
    ],
};

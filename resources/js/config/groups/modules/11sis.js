export default {
    icon: "mdi-alpha-s-circle",
    clave: "SI",
    title: "SIS",
    items: [
        {
            icon: "mdi-file-document-edit-outline",
            title: "Registro",
            to: { name: "sis.fua.registros" },
            clave: "Fuas",
        },
        {
            icon: "mdi-package",
            title: "Paquetes",
            to: { name: "sis.fua.paquetes" },
            clave: "SisPaquetes",
        },
        {
            icon: "mdi-file-check-outline",
            title: "Fuas Enviados",
            to: { name: "sis.fua.enviados" },
            clave: "SisEnviados",
        },
        {
            icon: "mdi-file-cancel-outline",
            title: "Fuas Observados",
            to: { name: "sis.fua.observados" },
            clave: "SisObservados",
        },
        {
            icon: "mdi-calendar",
            title: "Periodos",
            to: { name: "sis.periodos" },
            clave: "SisPeriodos",
        },
        {
            icon: "mdi-database",
            title: "Sincronizar Catalogo",
            to: { name: "sis.sync-catalogo" },
            clave: "SyncCatalogos",
        },
        {
            icon: "mdi-layers-triple",
            title: "Fua Masivo",
            to: { name: "sis.masivo" },
            clave: "SisMasivo",
        },
        {
            icon: "mdi-database",
            title: "Configuración FUA",
            to: { name: "sis.config-fua" },
            clave: "SisConfigFua",
        },
        {
            icon: "mdi-database",
            title: "Maestros",
            to: { name: "sis.maestros" },
            clave: "SisConfigFua",
        },
    ],
};

export default {
    icon: "mdi-shield-account-outline",
    clave: "SOP",
    title: "Soporte",
    items: [
        {
            icon: "mdi-calendar",
            title: "Reprogramación citas",
            to: { name: "soporte.reprogramacion" },
            clave: "SORC",
        },
        {
            icon: "mdi-file-document",
            title: "Corregir SIS",
            to: { name: "mantenimiento-asegurado" },
            clave: "SOSIS",
        },
        {
            icon: "mdi-account-voice",
            title: "Solicitudes",
            to: { name: "soporte.solicitud" },
            clave: "SOSOL",
        },
        {
            icon: "mdi-printer-wireless",
            title: "Printers",
            to: { name: "soporte.impresoras" }
        },
        {
            icon: "mdi-progress-wrench",
            title: "Fix Atención SIS",
            to: { name: "soporte.sis_atencion_fix" }
        },
        {
            icon: "mdi-pill",
            title: "Discriminar Med/Ins",
            to: { name: "soporte.discriminar_med_ins" }
        },
        {
            icon: "mdi-cloud-sync-outline",
            title: "Actualizaciones",
            to: { name: "soporte.update" }
        },
    ],
};

export default {
    icon: "mdi-shield-account-outline",
    clave: "SOP",
    title: "Soporte",
    items: [
        {
            // icon: "mdi-calendar",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Reprog. citas",
            to: { name: "soporte.reprogramacion" },
            clave: "SORC",
        },
        {
            // icon: "mdi-file-document",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Corregir SIS",
            to: { name: "mantenimiento-asegurado" },
            clave: "SOSIS",
        },
        {
            // icon: "mdi-account-voice",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Solicitudes",
            to: { name: "soporte.solicitud" },
            clave: "SOSOL",
        },
        {
            // icon: "mdi-printer-wireless",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Printers",
            to: { name: "soporte.impresoras" }
        },
        {
            // icon: "mdi-progress-wrench",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Fix Atención SIS",
            to: { name: "soporte.sis_atencion_fix" }
        },
        {
            // icon: "mdi-pill",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Discriminar Med/Ins",
            to: { name: "soporte.discriminar_med_ins" }
        },
    ],
};

export default {
    // icon: "img-cirugia",
    icon: "mdi-hospital-building",
    clave: "CQ",
    title: "Centro Quirúrgico",
    items: [
        {
            // icon: "mdi-file-document-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Solicitud SOP",
            to: { name: "CQ.solicitudSOP" },
            clave: "SalaOp",
        },
        // {
        //     icon: "img-programacion",
        //     title: "Programación SOP",
        //     to: { name: "CQ.programacionSOP" },
        //     clave: "SalaOp",
        // },
        {
            // icon: "mdi-calendar-account-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Programaciones",
            to: { name: "cqx.programaciones" },
            clave: "ProgramacionCqx",
        },
    ],
};

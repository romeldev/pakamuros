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
        {
            icon: "mdi-account-heart-outline",
            title: "RQ Cardio",
            to: { name: "cqx.rq.cardio" },
            clave: "CqxRQCardio",
        },
        {
            icon: "mdi-alarm-plus",
            title: "RQ Anestesio",
            to: { name: "cqx.rq.anestesio" },
            clave: "CqxRQAnestesio",
        },
        {
            icon: "mdi-medication-outline",
            title: "RQ Otros",
            to: { name: "cqx.rq.otros" },
            clave: "CqxRQOtros",
        },
    ],
};

export const CQGroup = {
    icon: "mdi-charity",
    clave: "CQ",
    title: "Centro Quirurgico",
    items: [
        {
            icon: "mdi-clipboard-edit-outline",
            title: "Orden Pre-Operatoria",
            to: { name: "CQ-solicitud-sala-operaciones" },
            clave: "CQSalas",
        },
        {
            icon: "mdi-clipboard-check-outline",
            title: "Admision de Orden Operatoria",
            to: "/spa/personal",
            clave: "CPO",
        },
        {
            icon: "mdi-hand-saw",
            title: "Módulo Quirúrgico",
            to: "/spa/examen-plantillas",
            clave: "PO",
        },
        {
            icon: "mdi-medical-bag",
            title: "Dirección Medica",
            to: "/spa/items-plantilla",
            clave: "DireccionM",
        },
        {
            icon: "mdi-clipboard-list-outline",
            title: "Programación de Salas",
            to: "/spa/items-plantilla",
            clave: "PCM",
        },
        {
            icon: "mdi-knife",
            title: "Sala de Operaciones",
            to: "/spa/items-plantilla",
            clave: "SalaOp",
        },
        {
            icon: "mdi-doctor",
            title: "Asignación de Anestesiologos",
            to: "/spa/items-plantilla",
            clave: "SalaOp",
        },
    ],
};

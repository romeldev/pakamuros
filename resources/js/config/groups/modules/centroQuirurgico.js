export default {
    icon: "img-cirugia",
    clave: "CQ",
    title: "Centro Quirurgico",
    items: [
        {
            icon: "img-sala-de-operaciones",
            title: "Solic.Sala Operaciones",
            to: { name: "CQ.salaOperaciones.solicitud" },
            clave: "SalaOp",
        },
        {
            icon: "img-programacion",
            title: "Programación SOP",
            to: { name: "hospitalizacion.orden" },
            clave: "KH.OH",
        },
    ],
};

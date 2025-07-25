export default {
    icon: "img-susalud",
    clave: "SU",
    title: "SUSALUD",
    items: [
        {
            icon: "mdi-account-multiple-check",
            title: "Acreditaciones",
            to: { name: "susalud.acreditaciones" },
            clave: "SuAcreditacion",
        },
        {
            icon: "mdi-bank",
            title: "Aseguradoras",
            to: { name: "susalud.aseguradoras" },
            clave: "SuAseguradora",
        },
{
            icon: "mdi-cube-outline",
            title: "Transacciones",
            to: { name: "susalud.transacciones" },
            clave: "SuTransaccion",
        },
    ],
};

export default {
    icon: "mdi-cash-register",
    clave: "CA",
    title: "Caja",
    items: [
        {
            icon: "mdi-account-cash-outline",
            title: "Gestión",
            to: { name: "caja.gestion" },
            clave: "GestionCaja",
        },
        {
            icon: "mdi-cash",
            title: "Nota de crédito",
            to: { name: "caja-notacredito" },
            clave: "NotaCredito",
        },
        {
            icon: "mdi-note-check",
            title: "Fact control",
            to: { name: "caja.fact.control" },
            clave: "FactControl",
        },
    ],
};

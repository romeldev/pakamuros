export default {
    icon: "mdi-cash-register",
    clave: "CA",
    title: "Caja",
    items: [
        {
            // icon: "mdi-account-cash-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Gestión",
            to: { name: "caja.gestion" },
            clave: "GestionCaja",
        },
        {
            // icon: "mdi-cash",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Nota de crédito",
            to: { name: "caja-notacredito" },
            clave: "NotaCredito",
        },
        {
            // icon: "mdi-file-document",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Reporte caja diario",
            to: { name: "caja-reporte" },
            clave: "GestionCaja",
        },
        {
            // icon: "mdi-file-document",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Reporte detallado",
            to: { name: "caja.comprobante.detalle" },
            clave: "GestionCaja",
        },
        {
            // icon: "gif-recibo",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Fact control",
            to: { name: "caja.fact.control" },
            clave: "FactControl",
        },
    ],
};

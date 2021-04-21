export const cajaGroup = {
    icon: "mdi-cash-register",
    clave: "CA",
    title: "Caja",
    items: [
        {
            icon: "mdi-cash",
            title: "Nota de crédito",
            to: { name: "caja-notacredito" },
            clave: "NotaCredito",
        },
        {
            icon: "mdi-file-pdf",
            title: "Reporte caja diario",
            to: { name: "caja-reporte" },
            clave: "GestionCaja",
        },
    ],
};

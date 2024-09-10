export default [
    {
        to: { name: "farmacia.regenerar" },
        guard: "REPORT",
        clave: "ID_RegenerarSaldos",
    },
    {
        to: { name: "farmacia.reporte.concepto" },
        guard: "REPORT",
        clave: "ID_RegenerarSaldos",
    },
    {
        to: { name: "farmacia.reporte.informeconsumointegrado" },
        guard: "REPORT",
        clave: "ID_FormatoICI",
    },
]

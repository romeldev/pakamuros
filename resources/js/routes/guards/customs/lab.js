export default [
    {
        to: { name: "laboratorio.orden.resultados" },
        clave: "OrdenesPatologia",
        guard: "CAN",
    },
    {
        to: { name: "hl7.test" },
        clave: "OrdenesPatologia",
        guard: "CAN",
    },
]

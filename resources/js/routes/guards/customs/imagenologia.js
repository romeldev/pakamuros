export default [
    {
        to: { name: "img.test" },
        clave: "OrdenesPatologia",
        guard: "CAN",
    },
    {
        to: { name: "img.atencion.%" },
        guard: "CAN",
        clave: "AtencionesCE",
    }
]

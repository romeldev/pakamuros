export default [
    {
        to: { name: "enfermeria.atencion.%" },
        guard: "CAN",
        clave: "GestionCama",
    },
    {
        to: { name: "enfermeria.kardex.%" },
        guard: "CAN",
        clave: "GestionCama",
    },
]

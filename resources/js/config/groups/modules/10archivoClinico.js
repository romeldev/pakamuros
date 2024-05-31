export default {
    icon: "img-archivador",
    clave: "KA",
    title: "Archivo Clínico",
    items: [
        {
            icon: "img-folder-paciente",
            title: "Pacientes",
            to: { name: "archivo.pacientes" },
            clave: "PacienteCE",
        },
        {
            icon: "mdi-text-box-check-outline",
            title: "Asignación de HC",
            to: { name: "archivo.archivero" },
            clave: "Archivero",
        },
        {
            icon: "mdi-text-box-check-outline",
            title: "Citas Asignadas",
            to: { name: "archivo.cita-asignada" },
            clave: "MovimientoHistoria",
        },
        {
            icon: "mdi-folder-move",
            title: "Movimiento HC",
            to: { name: "archivo.movimientohc" },
            clave: "MovimientoHistoria",
        },
        {
            icon: "mdi-account-box",
            title: "Archivero",
            to: { name: "archivo.archiverohc" },
            clave: "MovimientoHistoria",
        },
        {
            icon: "img-pergamino",
            title: "Repositorio S/Cuenta",
            to: { name: "archivo.antiguas" },
            clave: "KA.RISC",
        },
        {
            icon: "img-tableta",
            title: "Repositorio Informatizado",
            to: { name: "archivo.informatizado" },
            clave: "KA.RI",
        },
        {
            icon: "mdi-account-arrow-right",
            title: "Actualizar Paciente NN",
            to: { name: "archivo.pacienteNN" },
            clave:"MovimientoHistoria",
        },
        {
            icon: "mdi-compare",
            title: "Seguimiento",
            to: { name: "archivo.seguimiento" },
            clave:"KA.RI",
        },
    ],
};

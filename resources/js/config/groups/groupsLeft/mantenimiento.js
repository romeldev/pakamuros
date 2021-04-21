export const mantenimientoGroup = {
    icon: "mdi-progress-wrench",
    clave: "SG",
    title: "Mantenimiento",
    items: [
        {
            icon: "mdi-account-settings",
            title: "Usuarios y Roles",
            to: { name: "mantenimiento-usuarios" },
            clave: "Empleado",
        },
        {
            icon: "mdi-file-table-outline",
            title: "Catalogo Servicios",
            to: { name: "mantenimiento-facturacion-catalogo-servicios" },
            clave: "FacturacionCatalogoServicios",
        },
    ],
};

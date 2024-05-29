export default {
    icon: "mdi-shield-lock",
    clave: "SG",
    title: "Seguridad",
    items: [
        {
            icon: "mdi-account-group",
            title: "Empleados",
            to: { name: "common.seguridad.empleados" },
            clave: "Empleado",
        },
        {
            icon: "mdi-tag-multiple",
            title: "Roles",
            to: { name: "common.seguridad.roles" },
            clave: "Roles",
        },
        {
            icon: "mdi-database-eye",
            title: "Auditoria",
            to: { name: "common.seguridad.auditoria" },
            clave: "AuditoriaSistema",
        },
    ],
};

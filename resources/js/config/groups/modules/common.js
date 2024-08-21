export default {
    icon: "mdi-shield-lock",
    clave: "SG",
    title: "Seguridad",
    items: [
        {
            // icon: "mdi-account-group",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Empleados",
            to: { name: "common.seguridad.empleados" },
            clave: "Empleado",
        },
        {
            // icon: "mdi-tag-multiple",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Roles",
            to: { name: "common.seguridad.roles" },
            clave: "Roles",
        },
        {
            // icon: "mdi-database-eye",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Auditoria",
            to: { name: "common.seguridad.auditoria" },
            clave: "AuditoriaSistema",
        },
    ],
};

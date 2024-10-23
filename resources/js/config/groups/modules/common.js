export default {
    icon: "mdi-shield-lock",
    clave: "SG",
    title: "Seguridad",
    items: [
        {
            icon: "mdi-account-group",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Empleados",
            to: { name: "common.seguridad.empleados" },
            clave: "Empleado",
        },
        {
            icon: "mdi-tag-multiple",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Roles",
            to: { name: "common.seguridad.roles" },
            clave: "Roles",
        },
        {
            icon: "mdi-key",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Tokens",
            to: { name: "common.seguridad.tokens" },
            clave: "Roles",
        },
        {
            icon: "mdi-database-eye",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Auditoria",
            to: { name: "common.seguridad.auditoria" },
            clave: "AuditoriaSistema",
        },
    ],
};

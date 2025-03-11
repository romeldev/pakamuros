export default {
    // icon: "img-config",
    icon: "mdi-cog",
    clave: "KG",
    title: "General",
    items: [
        {
            icon: "mdi-medication-outline",
            title: "Tipo de Diagnóstico",
            to: { name: "common.tipodiagnostico" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-loupe",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Diagnósticos",
            to: { name: "general.diagnosticos" },
            clave: "Diagnosticos",
        },


        // Fact - Config
        {
            icon: "mdi-pill",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Bienes e Insumos",
            to: { name: "general.bienes-insumos" },
            clave: "CatalogoBienes",
        },
        {
            icon: "mdi-needle",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Catálogo de Servicios",
            to: { name: "general.catalogo-servicios" },
            clave: "Servicios",
        },

        // General
        {
            // icon: "img-farmacia",
            icon: "mdi-hospital-building",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Establecimientos",
            to: { name: "general.establecimientos" },
            clave: "Especialidades", //???
        },
        {
            // icon: "img-farmacia",
            icon: "mdi-domain",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Departamentos",
            to: { name: "general.departamentos" },
            clave: "Especialidades", //???
        },
        {
            icon: "mdi-store-cog-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Servicios Hospital",
            to: { name: "common.servicio" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-store-cog-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Consultorios",
            to: { name: "general.consultorios" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-sitemap",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Catálogo de Especialidades",
            to: { name: "general.catalogo-especialidades" },
            clave:"CatalogoEspecialidades",
        },
        {
            icon: "mdi-format-paragraph",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Parámetros",
            to: { name: "general.parametros" },
            clave: "Parametros",
        },
                {
            icon: "mdi-shopping",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "UPS Hospital",
            to: { name: "common.ups" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-package-up",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Punto de Carga",
            to: { name: "common.puntoCarga" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-package",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Producto / Plan",
            to: { name: "common.productoPlan" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-cash-multiple",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Fuente de Financiamiento",
            to: { name: "common.fuenteFinanciamiento" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-folder-lock",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Cupos Ocupados",
            to: { name: "externa.cupos.ocupados" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-monitor",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Sistema",
            to: { name: "general.sistema" },
            clave: "Sistema",
        },
        {
            // icon: "img-comando",
            icon: "mdi-code-not-equal-variant",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Tareas Programadas",
            to: { name: "general.tareas-programadas" },
            clave:"Sistema",
        },
        {
            icon: "mdi-database-arrow-right",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Transacciones DB",
            to: { name: "general.transacciones" },
            clave:"Sistema",
        },

        {
            icon: "mdi-account-school",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Catálogo de Profesiones",
            to: { name: "general.catalogo-profesiones" },
            clave:"CatalogoProfesiones",
        },
        {
            icon: "mdi-account-group",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Tipo de Empleado",
            to: { name: "general.tipos-empleados" },
            clave:"TiposEmpleado",
        },
        {
            icon: "mdi-account-switch",
            title: "Tipo de Cargo",
            to: { name: "common.tipocargo" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-account-hard-hat",
            title: "Régimen Laboral",
            to: { name: "common.regimenlaboral" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-account-tie",
            title: "Condición Laboral",
            to: { name: "common.condiciontrabajo" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },

        {
            icon: "mdi-card-account-details-outline",
            title: "Tipo de Documento",
            to: { name: "common.tipodocumento" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },

        // 6 nuevoss modulos
        {
            icon: "mdi-marker-check",
            title: "Caja Estado de Comprobante",
            to: { name: "common.estadocomprobante" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },

        {
            icon: "mdi-cards",
            title: "Caja Tipo de Comprobante",
            to: { name: "common.tipocomprobante" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-file-export",
            title: "Caja Tipo de Orden",
            to: { name: "common.tiposorden" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-apple-safari",
            title: "Caja Turno",
            to: { name: "common.cajaturno" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-codepen",
            title: "Caja Ajustes",
            to: { name: "common.cajacaja" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-note-text",
            title: "Caja N° de Documento",
            to: { name: "common.numerodocumento" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-package",
            title: "Paquetes / Kits",
            to: { name: "common.factcatalogopaquete" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "CatalogoBienes",
        },
        // {
        //     icon: "mdi-pokeball",
        //     title: "Nuevo Nuevo",
        //     to: { name: "common.nuevonuevo" }, //debe coincidir con el name de mi routes.js de mi component
        //     clave: "Especialidades",
        // },
        // {
        //     icon: "mdi-pokeball",
        //     title: "Prueba",
        //     to: { name: "common.prueba" }, //debe coincidir con el name de mi routes.js de mi component
        //     clave: "Especialidades",
        // },
    ],
};

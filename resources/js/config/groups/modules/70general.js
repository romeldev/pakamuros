export default {
    // icon: "img-config",
    icon: "mdi-cog",
    clave: "KG",
    title: "General",
    items: [
        //servicios tua
        {
            icon: "mdi-hospital-box-outline",
            title: "Servicios TUA",
            to: { name: "common.serviciostua" },
            clave: "Especialidades",
        },
        // Agrupaciones de servicios
        {
            icon: "mdi-group",
            title: "Grupos servicios TUA",
            to: {name: "common.agrupaciones"},
            clave: "Especialidades"
        },
        // ref colegios
        {
            icon: "mdi-town-hall",
            title: "REF Colegios",
            to: {name: "common.refcolegios"},
            clave: "Especialidades"
        },
        // his colegios
        {
            icon: "mdi-history",
            title: " His Colegios",
            to: {name:"common.hiscolegios"},
            clave: "Especialidades"
        },
        //upsigh
        {
             icon: "mdi-hospital-box-outline",
             title: "UPSS",
             to: {name: "common.upsigh"},
             clave: "Especialidades"
         },
          //ups salud
        {
            icon: "mdi-shield-plus-outline",
            title: "UPS Su Salud",
            to: { name: "common.upssalud" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-medication-outline",
            title: "Tipo de Diagnóstico",
            to: { name: "common.tipodiagnostico" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-loupe",
            title: "Diagnósticos",
            to: { name: "general.diagnosticos" },
            clave: "Diagnosticos",
        },
        {
            icon: "mdi-pill",
            title: "Bienes e Insumos",
            to: { name: "general.bienes-insumos" },
            clave: "CatalogoBienes",
        },
        {
            icon: "mdi-needle",
            title: "Catálogo de Servicios",
            to: { name: "general.catalogo-servicios" },
            clave: "Servicios",
        },

        // General
        {
            icon: "mdi-hospital-building",
            title: "Establecimientos",
            to: { name: "general.establecimientos" },
            clave: "Especialidades", //???
        },
        {
            icon: "mdi-domain",
            title: "Departamentos",
            to: { name: "general.departamentos" },
            clave: "Especialidades", //???
        },
        {
            icon: "mdi-store-cog-outline",
            title: "Servicios Hospital",
            to: { name: "common.servicio" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-store-cog-outline",
            title: "Consultorios",
            to: { name: "general.consultorios" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-sitemap",
            title: "Catálogo de Especialidades",
            to: { name: "general.catalogo-especialidades" },
            clave:"CatalogoEspecialidades",
        },
        {
            icon: "mdi-bunk-bed",
            title: "Tipo de Cama",
            to: { name: "common.tipocama" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-bed",
            // icon: "mdi-checkbox-blank-circle-outline",
            // icon: "mdi-check-bold",
            title: "Gestión Camas",
            to: { name: "common.camas" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-format-paragraph",
            title: "Parámetros",
            to: { name: "general.parametros" },
            clave: "Parametros",
        },
                {
            icon: "mdi-shopping",
            title: "UPS Hospital",
            to: { name: "common.ups" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-package-up",
            title: "Punto de Carga",
            to: { name: "common.puntoCarga" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-package",
            title: "Producto / Plan",
            to: { name: "common.productoPlan" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-cash-multiple",
            title: "Fuente de Financiamiento",
            to: { name: "common.fuenteFinanciamiento" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-folder-lock",
            title: "Cupos Ocupados",
            to: { name: "externa.cupos.ocupados" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-monitor",
            title: "Sistema",
            to: { name: "general.sistema" },
            clave: "Sistema",
        },
        {
            icon: "mdi-monitor",
            title: "Stats",
            to: { name: "general.stats" },
            clave: "Sistema",
        },
        {
            icon: "mdi-code-not-equal-variant",
            title: "Tareas Programadas",
            to: { name: "general.tareas-programadas" },
            clave:"Sistema",
        },
        {
            icon: "mdi-database-arrow-right",
            title: "Transacciones DB",
            to: { name: "general.transacciones" },
            clave:"Sistema",
        },

        {
            icon: "mdi-account-school",
            title: "Catálogo de Profesiones",
            to: { name: "general.catalogo-profesiones" },
            clave:"CatalogoProfesiones",
        },
        {
            icon: "mdi-account-group",
            title: "Tipo de Empleado",
            to: { name: "general.tipos-empleados" },
            clave:"TiposEmpleado",
        },
        {
            icon: "mdi-account-switch",
            title: "Tipo de Cargo",
            to: { name: "common.tipocargo" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-account-hard-hat",
            title: "Régimen Laboral",
            to: { name: "common.regimenlaboral" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-account-tie",
            title: "Condición Laboral",
            to: { name: "common.condiciontrabajo" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-card-account-details-outline",
            title: "Tipo de Documento",
            to: { name: "common.tipodocumento" },
            clave: "Especialidades",
        },

        // 6 nuevoss modulos
        {
            icon: "mdi-marker-check",
            title: "Caja Estado de Comprobante",
            to: { name: "common.estadocomprobante" },
            clave: "Especialidades",
        },

        {
            icon: "mdi-cards",
            title: "Caja Tipo de Comprobante",
            to: { name: "common.tipocomprobante" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-file-export",
            title: "Caja Tipo de Orden",
            to: { name: "common.tiposorden" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-apple-safari",
            title: "Caja Turno",
            to: { name: "common.cajaturno" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-codepen",
            title: "Caja Ajustes",
            to: { name: "common.cajacaja" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-note-text",
            title: "Caja N° de Documento",
            to: { name: "common.numerodocumento" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-package",
            title: "Paquetes / Kits",
            to: { name: "common.factcatalogopaquete" },
            clave: "CatalogoBienes",
        },
        // {
        //     icon: "mdi-pokeball",
        //     title: "Nuevo Nuevo",
        //     to: { name: "common.nuevonuevo" },
        //     clave: "Especialidades",
        // },
        // {
        //     icon: "mdi-pokeball",
        //     title: "Prueba",
        //     to: { name: "common.prueba" },
        //     clave: "Especialidades",
        // },
    ],
};

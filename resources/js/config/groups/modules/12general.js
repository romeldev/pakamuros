export default {
    icon: "img-config",
    clave: "KG",
    title: "General",
    items: [
        {
            icon: "mdi-loupe",
            title: "Diagnosticos",
            to: { name: "general.diagnosticos" },
            clave: "Diagnosticos",
        },


        // Fact - Config
        {
            icon: "mdi-table",
            title: "Bienes e Insumos",
            to: { name: "general.bienes-insumos" },
            clave: "CatalogoBienes",
        },
        {
            icon: "mdi-table",
            title: "Catalogo de Servicios",
            to: { name: "general.catalogo-servicios" },
            clave: "Servicios",
        },

        // General
        {
            icon: "mdi-table",
            title: "Parametros",
            to: { name: "general.parametros" },
            clave: "Parametros",
        },
                {
            icon: "mdi-shopping",
            title: "Ups Hospital",
            to: { name: "common.ups" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-store-cog-outline",
            title: "Servicios Hospital",
            to: { name: "common.servicio" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-package-up",
            title: "Punto Carga",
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
            icon: "mdi-clipboard-account",
            title: "Fuente Financiamiento",
            to: { name: "common.fuenteFinanciamiento" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-store-cog-outline",
            title: "Consultorios",
            to: { name: "general.consultorios" },
            clave: "Especialidades",
        },
        {
            icon: "img-farmacia",
            title: "Establecimientos",
            to: { name: "general.establecimientos" },
            clave: "Especialidades", //???
        },
        {
            icon: "img-farmacia",
            title: "Departamentos",
            to: { name: "general.departamentos" },
            clave: "Especialidades", //???
        },
        {
            icon: "mdi-monitor",
            title: "Sistema",
            to: { name: "general.sistema" },
            clave: "Sistema",
        },
        {
            icon: "img-comando",
            title: "Tareas Programadas",
            to: { name: "general.tareas-programadas" },
            clave:"Sistema",
        },

        {
            icon: "mdi-table",
            title: "Catalogo de Profesiones",
            to: { name: "general.catalogo-profesiones" },
            clave:"CatalogoProfesiones",
        },
        {
            icon: "mdi-table",
            title: "Catalogo de Especialidades",
            to: { name: "general.catalogo-especialidades" },
            clave:"CatalogoEspecialidades",
        },
        {
            icon: "mdi-table",
            title: "Tipos de Empleados",
            to: { name: "general.tipos-empleados" },
            clave:"TiposEmpleado",
        },
        {
            icon: "mdi-bed theme--light",
            title: "Gestión de Camas",
            to: { name: "general.gestion-camas" },
            clave:"TiposEmpleado",
        },
        {
            icon: "mdi-monitor",
            title: "Transacciones DB",
            to: { name: "general.transacciones" },
            clave:"Sistema",
        },
        {
            icon: "mdi-folder-lock",
            title: "Cupos Ocupados",
            to: { name: "externa.cupos.ocupados" },
            clave: "Especialidades",
        },
        {
            icon: "mdi-account-tie",
            title: "Condicion de Trabajo",
            to: { name: "common.condiciontrabajo" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },

        // 6 nuevoss modulos
        {
            icon: "mdi-marker-check",
            title: "Caja de Estado Comprobante",
            to: { name: "common.estadocomprobante" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },

        {
            icon: "mdi-cards",
            title: "Caja de Tipos de Comprobante",
            to: { name: "common.tipocomprobante" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-file-export",
            title: "Caja Tipos Orden",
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
            title: "Caja Caja",
            to: { name: "common.cajacaja" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-note-text",
            title: "Caja de N° de Documento",
            to: { name: "common.numerodocumento" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-poll",
            title: "Factura Catalogo Paquete",
            to: { name: "common.factcatalogopaquete" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
        {
            icon: "mdi-pokeball",
            title: "Nuevo Nuevo",
            to: { name: "common.nuevonuevo" }, //debe coincidir con el name de mi routes.js de mi component
            clave: "Especialidades",
        },
    ],
};

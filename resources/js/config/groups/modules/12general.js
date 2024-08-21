export default {
    // icon: "img-config",
    icon: "mdi-cog",
    clave: "KG",
    title: "General",
    items: [
        {
            // icon: "mdi-loupe",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Diagnosticos",
            to: { name: "general.diagnosticos" },
            clave: "Diagnosticos",
        },


        // Fact - Config
        {
            // icon: "mdi-table",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Bienes e Insumos",
            to: { name: "general.bienes-insumos" },
            clave: "CatalogoBienes",
        },
        {
            // icon: "mdi-table",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Catalogo de Servicios",
            to: { name: "general.catalogo-servicios" },
            clave: "Servicios",
        },

        // General
        {
            // icon: "mdi-table",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Parametros",
            to: { name: "general.parametros" },
            clave: "Parametros",
        },
                {
            // icon: "mdi-shopping",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Ups Hospital",
            to: { name: "common.ups" },
            clave: "Especialidades",
        },
        {
            // icon: "mdi-store-cog-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Servicios Hospital",
            to: { name: "common.servicio" },
            clave: "Especialidades",
        },
        {
            // icon: "mdi-package-up",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Punto Carga",
            to: { name: "common.puntoCarga" },
            clave: "Especialidades",
        },
        {
            // icon: "mdi-package",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Producto / Plan",
            to: { name: "common.productoPlan" },
            clave: "Especialidades",
        },
        {
            // icon: "mdi-clipboard-account",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Fuente Financiamiento",
            to: { name: "common.fuenteFinanciamiento" },
            clave: "Especialidades",
        },
        {
            // icon: "mdi-store-cog-outline",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Consultorios",
            to: { name: "general.consultorios" },
            clave: "Especialidades",
        },
        {
            // icon: "img-farmacia",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Establecimientos",
            to: { name: "general.establecimientos" },
            clave: "Especialidades", //???
        },
        {
            // icon: "img-farmacia",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Departamentos",
            to: { name: "general.departamentos" },
            clave: "Especialidades", //???
        },
        {
            // icon: "mdi-monitor",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Sistema",
            to: { name: "general.sistema" },
            clave: "Sistema",
        },
        {
            // icon: "img-comando",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Tareas Programadas",
            to: { name: "general.tareas-programadas" },
            clave:"Sistema",
        },

        {
            // icon: "mdi-table",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Catalogo de Profesiones",
            to: { name: "general.catalogo-profesiones" },
            clave:"CatalogoProfesiones",
        },
        {
            // icon: "mdi-table",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Catalogo de Especialidades",
            to: { name: "general.catalogo-especialidades" },
            clave:"CatalogoEspecialidades",
        },
        {
            // icon: "mdi-table",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Tipos de Empleados",
            to: { name: "general.tipos-empleados" },
            clave:"TiposEmpleado",
        },
        {
            // icon: "mdi-monitor",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Transacciones DB",
            to: { name: "general.transacciones" },
            clave:"Sistema",
        },
        {
            // icon: "mdi-folder-lock",
            icon: "mdi-checkbox-blank-circle-outline",
            title: "Cupos Ocupados",
            to: { name: "externa.cupos.ocupados" },
            clave: "Especialidades",
        },
    ],
};

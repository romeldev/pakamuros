
export default [
    {
        path: "/spa/common/seguridad/empleados",
        name: "common.seguridad.empleados",
        component: require('./views/seguridad/empleados.vue').default,
    },
    {
        path: "/spa/common/seguridad/roles",
        name: "common.seguridad.roles",
        component: require('./views/seguridad/roles.vue').default,
    },
    {
        path: "/spa/common/seguridad/tokens",
        name: "common.seguridad.tokens",
        component: require('./views/seguridad/tokens/Index.vue').default,
    },
    {
        path: "/spa/common/seguridad/auditoria",
        name: "common.seguridad.auditoria",
        component: require('./views/seguridad/auditoria.vue').default,
    },
    {
        path: "/spa/common/cortecama",
        name: "cortecama",
        component: require('./views/report/cortecama').default,
    },

    {
        path: "/spa/common/ups",
        name: "common.ups",
        component: require('./views/ups.vue').default,
    },
    {
        path: "/spa/common/gestioncamas",
        name: "common.camas",
        component: require('./views/camas.vue').default,
    },
    {
        path: "/spa/common/camasprestamo",
        name: "common.camasprestamo",
        component: require('./views/camasprestamo.vue').default,
    },

    {
        path: "/spa/common/servicio",
        name: "common.servicio",
        component: require('./views/servicio.vue').default,
    },
    {
        path: "/spa/common/punto-carga",
        name: "common.puntoCarga",
        component: require('./views/PuntoCarga.vue').default,
    },
    {
        path: "/spa/common/producto-plan",
        name: "common.productoPlan",
        component: require('./views/TipoFinanciamiento.vue').default,
    },
    {
        path: "/spa/common/fuente-financiamiento",
        name: "common.fuenteFinanciamiento",
        component: require('./views/FuenteFinanciamiento.vue').default,
    },
    {
        path: "/spa/common/consultorios",
        name: "common.consultorios",
        component: require('./views/consultorios.vue').default,
        props: { clave: "Consultorios" },
    },

    {
        path: "/spa/common/establecimientos",
        name: "common.establecimientos",
        component: require('./views/establecimientos.vue').default,
        props: { clave: "Establecimientos" },
    },
    {
        path: "/spa/common/departamentos",
        name: "common.departamentos",
        component: require('./views/departamentos.vue').default,
        props: { clave: "Departamentos" },
    },
    // REPORTES
    {
        path: "/spa/common/rpt/indicadores",
        name: "rpt.indicadores",
        component: require('./views/report/RptIndicadores.vue').default,
    },
    {
        path: "/spa/common/hl7",
        name: "hl7.test",
        component: require('./components/hl7/Test.vue').default,
    },

    {
        path: "/spa/common/condiciontrabajo",
        name: "common.condiciontrabajo",
        component: require('./views/condicion.vue').default,

    },
    {
        path: "/spa/common/regimenlaboral",
        name: "common.regimenlaboral",
        component: require('./views/regimenlaboral.vue').default,

    },
    {
        path: "/spa/common/tipocargo",
        name: "common.tipocargo",
        component: require('./views/tipocargo.vue').default,
    },
    {
        path: "/spa/common/tipocama",
        name: "common.tipocama",
        component: require('./views/tipocama.vue').default,
    },
    {
        path: "/spa/common/tipodocumento",
        name: "common.tipodocumento",
        component: require('./views/tipodocumento.vue').default,

    },
    {
        path: "/spa/common/tipodiagnostico",
        name: "common.tipodiagnostico",
        component: require('./views/tipodiagnostico.vue').default,

    },
    // props: 6 modulos adicionales
    {
        path: "/spa/common/estadocomprobante",
        name: "common.estadocomprobante",
        component: require('./views/estadocomprobante.vue').default,
        // props: { clave: "Especialidad" },
    },
    {
        path: "/spa/common/tipocomprobante",
        name: "common.tipocomprobante",
        component: require('./views/tipocomprobante.vue').default,
        // props: { clave: "Especialidad" },
    },
    {
        path: "/spa/common/tiposorden",
        name: "common.tiposorden",
        component: require('./views/tiposorden.vue').default,
        // props: { clave: "Especialidad" },
    },
    {
        path: "/spa/common/cajaturno",
        name: "common.cajaturno",
        component: require('./views/cajaturno.vue').default,
        // props: { clave: "Especialidad" },
    },
    {
        path: "/spa/common/cajacaja",
        name: "common.cajacaja",
        component: require('./views/cajacaja.vue').default,
        // props: { clave: "Especialidad" },
    },
    {
        path: "/spa/common/numerodocumento",
        name: "common.numerodocumento",
        component: require('./views/numerodocumento.vue').default,
        // props: { clave: "Especialidad" }, CajaNroDocumentoController
    },
    {
        path: "/spa/common/factcatalogopaquete",
        name: "common.factcatalogopaquete",
        //  component: require('./views/ordenes.vue').default,
        //component: require('./views/paquetes-medicamentos.vue').default,
        component: require('./views/factcatalogopaquete.vue').default,
    },
    {
        path: "/spa/common/nuevonuevo",
        name: "common.nuevonuevo",
        //  component: require('./views/ordenes.vue').default,
        //component: require('./views/paquetes-medicamentos.vue').default,
        component: require('./views/nuevonuevo.vue').default,
    },

    {
        path: "/spa/common/upssalud",
        name: "common.upssalud",
        component: require('./views/upssalud.vue').default,
    },
    //modulos para trabajar CRUD
    {
        path: "/spa/common/refcolegios",
        name: "common.refcolegios",
        component: require('./views/refcolegios.vue').default,
    },
    {
        path: "/spa/common/hiscolegios",
        name: "common.hiscolegios",
        component: require('./views/hiscolegios.vue').default,
    },
    {
        path: "/spa/common/upsigh",
        name: "common.upsigh",
        component: require('./views/upsigh.vue').default,
    },
    // Agrupaciones de servicios
    {
        path: "/spa/common/agrupaciones",
        name: "common.agrupaciones",
        component: require('./views/agrupaciones.vue').default,
    },
    // Servicios TUA
    {
        path: "/spa/common/serviciostua",
        name: "common.serviciostua",
        component: require('./views/serviciostua.vue').default,
    },
    // SEM
    {
        path: "/spa/common/sem",
        name: "common.sem",
        component: require('./views/sem.vue').default,
    }

];

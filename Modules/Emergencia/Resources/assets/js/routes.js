export default [

    {
        path: "/spa/emergencia/orden_medica",
        name: "orden_medica",
        component: require('./views/orden_medica/Index').default,
    },

    {   // PACIENTES
        path: "/spa/emergencia/pacientes",
        name: "emer.pacientes",
        component: require('@moduleEmer/views/pacientes').default,
    },
    // ADMISIONES
    {
        path: "/spa/emergencia/admisiones",
        name: "emer.admisiones",
        component: require('@moduleEmer/views/admisiones').default,
    },
    // ANTENCIONES
    {
        path: "/spa/emergencia/atenciones",
        name: "emer.atenciones",
        component: require('@moduleEmer/views/atenciones').default,
    },

     //INGRESOS
     {
        path: "/spa/emergencia/ingresos",
        name: "emer.ingresos",
        component: require('@moduleEmer/views/ingresos').default,
    },

    // ANTENCION
    {
        path: "/spa/emergencia/atencion/:id",
        component: require('@moduleEmer/views/atencion/index').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "emer.atencion.index",
            },
            {
                path: "filiacion",
                name: "emer.atencion.filiacion",
                component: require('@moduleEmer/views/atencion/filiacion').default,
            },
            {
                path: "admision",
                name: "emer.atencion.admision",
                component: require('@moduleEmer/views/atencion/admision').default,
            },
            {
                path: "triaje",
                name: "emer.atencion.triaje",
                component: require('@moduleEmer/views/atencion/triaje').default,
            },
            {
                path: "consulta",
                name: "emer.atencion.consulta",
                component: require('@moduleEmer/views/atencion/consulta').default,
            },
            
            {
                path: "enfermeria",
                name: "emer.atencion.enfermeria",
                component: require('@moduleEmer/views/atencion/enfermeria').default,
            },
            {
                path: "derivacion",
                name: "emer.atencion.derivacion",
                component: require('@moduleEmer/views/atencion/derivacion').default,
            },
            {
                path: "interconsultas",
                name: "emer.atencion.interconsultas",
                component: require('@moduleEmer/views/atencion/interconsultas').default,
            },
            {
                path: "diagnosticos",
                name: "emer.atencion.diagnosticos",
                component: require('@moduleEmer/views/atencion/diagnosticos').default,
            },
            {
                path: "receta-servs",
                name: "emer.atencion.receta-servs",
                component: require('@moduleEmer/views/atencion/receta-servs').default,
            },
            {
                path: "receta-farms",
                name: "emer.atencion.receta-farms",
                component: require('@moduleEmer/views/atencion/receta-farms').default,
            },
            {
                path: "evolucion",
                name: "emer.atencion.evolucion",
                component: require('@moduleEmer/views/atencion/evolucion').default,
            },
        ]
    },

    // ESTANCIAS
    {
        path: "/spa/emergencia/atenciones/:id/estancias",
        name: "emer.estancias",
        component: require('@moduleEmer/views/estancias').default,
    },
    {
        path: "/spa/emergencia/example",
        name: "emer.example",
        component: require('@moduleEmer/views/example').default,
    },

    // REPORTES
    {
        path: "/spa/emergencia/reportes",
        name: "emer.reportes",
        component: require('@moduleEmer/views/reportes').default,
    },

    {
        path: "/spa/emergencia/reporte/ocupacion-camas",
        name: "emer.reporte.ocupacion-camas",
        component: require('@moduleEmer/views/reporte/OcupacionCamasRT').default,
    },

    {
        path: "/spa/emergencia/reportes/ingresos",
        name: "emer.reportes.ingresos",
        component: require('@moduleEmer/components/Reporte/ReporteIngresos').default,
    },
];

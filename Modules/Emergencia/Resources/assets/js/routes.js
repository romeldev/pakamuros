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
                redirect: "admision",
                name: "emer.atencion.index",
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
                path: "evolucion",
                name: "emer.atencion.evolucion",
                component: require('@moduleEmer/views/atencion/evolucion').default,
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
                path: "receta-servs",
                name: "emer.atencion.receta-servs",
                component: require('@moduleEmer/views/atencion/receta-servs').default,
            },
            {
                path: "receta-farms",
                name: "emer.atencion.receta-farms",
                component: require('@moduleEmer/views/atencion/receta-farms').default,
            },
        ]
    },

    // ESTANCIAS
    {
        path: "/spa/emergencia/atenciones/:id/estancias",
        name: "emer.estancias",
        component: require('@moduleEmer/views/estancias').default,
    },
    // VISITAS MEDICAS
    {
        path: "/spa/emergencia/atenciones/:id/visitas-medicas",
        name: "emer.visitas-medicas",
        component: require('@moduleEmer/views/visitas-medicas').default,
    },
    {
        path: "/spa/emergencia/example",
        name: "emer.example",
        component: require('@moduleEmer/views/example').default,
    },
];

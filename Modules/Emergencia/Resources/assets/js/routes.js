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

    // ANTENCION
    {
        path: "/spa/emergencia/atencion/:id",
        name: "emer.atencion",
        component: require('@moduleEmer/views/atencion').default,
    },

    // ESTANCIAS
    {
        path: "/spa/emergencia/atenciones/:id/estancias",
        name: "emer.estancias",
        component: require('@moduleEmer/views/estancias').default,
    },
    // CONSULTA
    {
        path: "/spa/emergencia/atenciones/:id/consulta",
        name: "emer.consulta",
        component: require('@moduleEmer/views/consulta').default,
    },
    // VISITAS MEDICAS
    {
        path: "/spa/emergencia/atenciones/:id/visitas-medicas",
        name: "emer.visitas-medicas",
        component: require('@moduleEmer/views/visitas-medicas').default,
    },
    // TRIAJE
    {
        path: "/spa/emergencia/triajes",
        name: "emer.triajes",
        component: require('@moduleEmer/views/triajes').default,
    },
    {
        path: "/spa/emergencia/example",
        name: "emer.example",
        component: require('@moduleEmer/views/example').default,
    },
];

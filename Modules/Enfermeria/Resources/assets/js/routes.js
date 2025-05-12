export default [
    {
        path: "/spa/enfermeria/camas",
        name: "enfermeria.camas",
        component: require('@moduleEnfermeria/views/camas').default,
    },

    {
        path: "/spa/enfermeria/atenciones",
        name: "enfermeria.atenciones",
        component: require('@moduleEnfermeria/views/atenciones').default,
    },

    {
        path: "/spa/enfermeria/turnos",
        name: "enfermeria.turnos",
        component: require('@moduleEnfermeria/views/turnos').default,
    },
    {
        path: "/spa/enfermeria/escala",
        name: "enfermeria.escala",
        component: require('@moduleEnfermeria/views/escala').default,
    },
    {
        path: "/spa/enfermeria/subescala",
        name: "enfermeria.subescala",
        component: require('@moduleEnfermeria/views/subescala').default,
    },
    {
        path: "/spa/enfermeria/rangosubescala",
        name: "enfermeria.rangosubescala",
        component: require('@moduleEnfermeria/views/rangosubescala').default,
    },
    {
        path: "/spa/enfermeria/camposubescala",
        name: "enfermeria.camposubescala",
        component: require('@moduleEnfermeria/views/camposubescala').default,
    },
    {
        path: "/spa/enfermeria/valorcampo",
        name: "enfermeria.valorcampo",
        component: require('@moduleEnfermeria/views/valorcampo').default,
    },

    // ANTENCION
    {
        path: "/spa/enfermeria/atencion/:id",
        component: require('./views/atencion/index.vue').default,
        children: [
            {
                path: "",
                redirect: "signos",
                name: "enfermeria.atencion.index",
            },
            {
                path: "signos",
                name: "enfermeria.atencion.signos",
                component: require('@moduleEnfermeria/views/atencion/signos').default,
            },
            {
                path: "notas",
                name: "enfermeria.atencion.notas",
                component: require('@moduleEnfermeria/views/atencion/notas').default,
            },
            {
                path: "gestioncamas",
                name: "enfermeria.atencion.gestioncamas",
                component: require('@moduleEnfermeria/views/atencion/gestioncamas').default,
            },

            {
                path: "visitas",
                name: "enfermeria.atencion.visitas",
                component: require('@moduleEnfermeria/views/atencion/visitas').default,
            },
            /*{
                path: "evoluciones",
                name: "enfermeria.atencion.evoluciones",
                component: require('@moduleEnfermeria/views/atencion/evoluciones').default,
            },*/
            {
                path: "insumos",
                name: "enfermeria.atencion.insumos",
                component: require('@moduleEnfermeria/views/atencion/insumos').default,
            },
            {
                path: "kardex",
                name: "enfermeria.atencion.kardex",
                component: require('@moduleEnfermeria/views/atencion/kardex').default,
            },
            {
                path: "kardex-recetas",
                name: "enfermeria.atencion.kardex-recetas",
                component: require('@moduleEnfermeria/views/atencion/kardex-recetas').default,
            },
            {
                path: "balance-hidrico",
                name: "enfermeria.atencion.balance-hidrico",
                component: require('@moduleEnfermeria/views/atencion/balance-hidrico').default,
            },
            {
                path: "escaladetalle",
                name: "enfermeria.atencion.escala-detalle",
                component: require('@moduleEnfermeria/views/atencion/escala-detalle').default,
            },
            /*{
                path: "dispositivos-medicos",
                name: "enfermeria.atencion.dispositivos-medicos",
                component: require('@moduleEnfermeria/views/atencion/dispositivos-medicos').default,
            },*/
            /*{
                path: "evoluciones/:IdEvolucion",
                component: require('./views/evolucion/index.vue').default,
                children: [
                    {
                        path: "",
                        name: "enf.atencion.evolucion.blank",
                        component: require('./views/evolucion/blank.vue').default,
                    },
                    {
                        path: "receta",
                        name: "enf.atencion.evolucion.receta",
                        component: require('./views/evolucion/recetas.vue').default,
                    },
                    
                ]
            },*/
        ]
    },
];

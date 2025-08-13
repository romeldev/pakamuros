import { validaEsRecibido } from "./guard/validate";
export default [
    {
        path: "/spa/emergencia/orden_medica",
        name: "orden_medica",
        component: require('./views/orden_medica/Index').default,
    },
    // PACIENTES
    {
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
        component: require('./views/atencion/index.vue').default,
        beforeEnter: validaEsRecibido,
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
                path: "derivacion",
                name: "emer.atencion.derivacion",
                component: require('@moduleEmer/views/atencion/derivacion').default,
            },
            {
                path: "egreso",
                name: "emer.atencion.egreso",
                component: require('./views/atencion/egreso.vue').default,
            },
            {
                path: "evoluciones/:IdEvolucion",
                component: require('./views/evolucion/index.vue').default,
                children: [
                    {
                        path: "",
                        name: "emer.atencion.evolucion.blank",
                        component: require('@moduleEmer/views/evolucion/blank').default,
                    },
                    {
                        path: "consulta",
                        name: "emer.atencion.evolucion.consulta",
                        component: require('@moduleEmer/views/evolucion/consulta').default,
                    },
                    {
                        path: "diagnosticos",
                        name: "emer.atencion.evolucion.diagnosticos",
                        component: require('@moduleEmer/views/evolucion/diagnosticos').default,
                    },
                    {
                        path: "procedimientos",
                        name: "emer.atencion.evolucion.procedimientos",
                        component: require('@moduleEmer/views/evolucion/procedimientos').default,
                    },
                    {
                        path: "prescripcion",
                        name: "emer.atencion.evolucion.prescripcion",
                        component: require('@moduleEmer/views/evolucion/prescripcion').default,
                    },
                    {
                        path: "dietas",
                        name: "emer.atencion.evolucion.dietas",
                        component: require('@moduleEmer/views/evolucion/dietas').default,
                    },
                    {
                        path: "recetas",
                        name: "emer.atencion.evolucion.recetas",
                        component: require('./views/evolucion/recetas.vue').default,
                    },
                    {
                        path: "solicitudes",
                        name: "emer.atencion.evolucion.solicitudes",
                        component: require('@moduleEmer/views/evolucion/solicitudes').default,
                    },
                    {
                        path: "interconsultas",
                        name: "emer.atencion.evolucion.interconsultas",
                        component: require('@moduleEmer/views/evolucion/interconsultas').default,
                    },
                    {
                        path: "escalas",
                        name: "emer.atencion.evolucion.escalas",
                        component: require('@moduleEmer/views/evolucion/escalas').default,
                    },
                ]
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
    {
        path: "/spa/emergencia/reporte/pacientesactuales",
        name: "emer.reportes.pacientesactuales",
        component: require('@moduleEmer/components/Reporte/PacientesActuales').default,
    },
    {
        path: "/spa/emergencia/reporte/diagnostico-ingreso",
        name: "emer.reportes.diagnostico-emergencia",
        component: require('@moduleEmer/components/Reporte/ReporteDiagnostico').default,
    },
    {
        path: "/spa/emergencia/reporte/diagnosticos-no-trasmisible",
        name: "emer.reportes.ingresos-diagnostico-no-trasmisible",
        component: require('@moduleEmer/components/Reporte/ReporteIngresosDiagnosticoNoTrasmisible').default,
    },
];

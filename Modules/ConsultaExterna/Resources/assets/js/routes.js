export default [
    {
        path: "/spa/ce/atencion_medica",
        name: "ce.atencion_medica",
        component: require('./views/atencion_medica/Index').default,
        props: { clave: "BS" },
    },
    // {
    //     path: "/spa/consulta_externa/odonto",
    //     name: "ce.odonto1",
    //     component: require('./views/odonto/Index').default,
    // },
    {
        path: "/spa/ce/ordenes",
        name: "ce.ordenes",
        component: require('./views/ordenes/OrdenesMedicasView').default,
    },
    {
        path: "/spa/ce/triajes",
        name: "ce.triajes",
        component: require('./views/triajes.vue').default,
    },
    {
        path: "/spa/externa/citas",
        name: "externa.citas",
        component: require('@moduleCE/views/citas.vue').default,
    },
    {
        path: "/spa/externa/reportes/his",
        name: "externa.reportes.his",
        component: require('@moduleCE/views/reportes/his.vue').default,
    },
    {
        path: "/spa/externa/reportes/citas",
        name: "externa.reportes.citas",
        component: require('@moduleCE/views/reportes/ReporteCitas.vue').default,
    },
    {
        path: "/spa/externa/reportes/his-reporte",
        name: "externa.reportes.his2",
        component: require('@moduleHis/views/reportes/his.vue').default,
    },
    { // armar his
        path: "/spa/externa/reportes/his-config",
        name: "externa.reportes.hisConfig",
        component: require('@moduleHis/views/HisConfig.vue').default,
    },
    { // atenciones hiseadas
        path: "/spa/externa/reportes/his-atenciones",
        name: "externa.reportes.his.atenciones",
        component: require('@moduleHis/views/HisAtenciones.vue').default,
    },
    {
        path: "/spa/externa/atenciones",
        name: "externa.atenciones",
        component: require('@moduleCE/views/atenciones').default,
    },
    {
        path: "/spa/externa/cupos-ocupados",
        name: "externa.cupos.ocupados",
        component: require('@moduleCE/views/CuposOcupados.vue').default,
    },

    // ANTENCION
    {
        path: "/spa/externa/atencion/:id",
        component: require('@moduleCE/views/atencion/index').default,
        children: [
            {
                path: "",
                redirect: "filiacion",
                name: "externa.atencion.index",
            },
            {
                path: "filiacion",
                name: "externa.atencion.filiacion",
                component: require('@moduleCE/views/atencion/filiacion').default,
            },
            {
                path: "consulta",
                name: "externa.atencion.consulta",
                component: require('@moduleCE/views/atencion/consulta').default,
            },
            {
                path: "procedimientos",
                name: "externa.atencion.procedimientos",
                component: require('@moduleCE/views/atencion/procedimientos').default,
            },
            {
                path: "diagnosticos",
                name: "externa.atencion.diagnosticos",
                component: require('@moduleCE/views/atencion/diagnosticos').default,
            },
            {
                path: "ordenes",
                name: "externa.atencion.ordenes",
                component: require('@moduleCE/views/atencion/ordenes').default,
            },
            {
                path: "egreso",
                name: "externa.atencion.egreso",
                component: require('@moduleCE/views/atencion/egreso').default,
            },
            {
                path: "historial",
                name: "externa.atencion.historial",
                component: require('@moduleCE/views/atencion/historial').default,
            },
            {
                path: "printer",
                name: "externa.atencion.printer",
                component: require('@moduleCE/views/atencion/printer').default,
            },
            {
                path: "materno",
                name: "externa.atencion.materno",
                component: require('@moduleCE/views/atencion/materno').default,
            },
            {
                path: "odonto",
                name: "externa.atencion.odonto",
                component: require('@moduleCE/views/atencion/odonto').default,
            },
        ],
    },
];

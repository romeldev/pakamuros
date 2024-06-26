export default [
    
    /*{
        path: "/spa/his/reportes/atenciones",
        name: "his.atenciones",
        //component: require('@moduleHis/views/hisConfig.vue').default,
        component: require('./views/hisConfig2.vue').default,
    },*/

    {
        path: "/spa/his/reportes/his-reporte",
        name: "his.reportes",
        //name: "externa.reportes.his2",
        component: require('@moduleHis/views/reportes/his.vue').default,
    },
    { // armar his
        path: "/spa/his/reportes/his-config",
        //name: "externa.reportes.hisConfig",
        name: "his.reportes.config",
        component: require('@moduleHis/views/HisConfig.vue').default,
    },
    { // atenciones hiseadas
        path: "/spa/his/reportes/his-atenciones",
        name: "his.reportes.atenciones",
        //name: "externa.reportes.his.atenciones",
        component: require('@moduleHis/views/HisAtenciones.vue').default,
    },
];

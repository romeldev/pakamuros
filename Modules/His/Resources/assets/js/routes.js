export default [
    
    {
        path: "/spa/his/reportes/his-reporte",
        name: "his.reportes",
        component: require('@moduleHis/views/reportes/his.vue').default,
    },
    { // armar his
        path: "/spa/his/reportes/his-config",
        name: "his.reportes.config",
        component: require('@moduleHis/views/HisConfig.vue').default,
    },
    { // atenciones hiseadas
        path: "/spa/his/reportes/his-atenciones",
        name: "his.reportes.atenciones",
        component: require('@moduleHis/views/HisAtenciones.vue').default,
    },
    { // REPORTE PRODUCTIVIDAD
        path: "/spa/his/reportes/productividad",
        name: "his.reportes.productividad",
        component: require('@moduleHis/views/reportes/productividad/Index.vue').default,
    },
    { 
        path: "/spa/his/auditoria/index",
        name: "his.auditoria.registro",
        component: require('@moduleHis/views/Auditoria/registros.vue').default,
    },
];

export default [
    {
        path: "/spa/laboratorio/orden",
        name: "laboratorio.orden.index",
        component: require('@moduleLab/views/OrdenView.vue').default,
    },
    {
        path: "/spa/laboratorio/resultados/:IdOrden",
        name: "laboratorio.orden.resultados",
        component: require('@moduleLab/components/resultados/ResultadoForm.vue').default,
        props: true
    },
    {
        path: "/spa/laboratorio/cargafua",
        name: "laboratorio.cargafua",
        component: require('./views/CargaFua/IndexView.vue').default,
    },
    {
        path: "/spa/laboratorio/plantilla/examen",
        name: "lab.plantilla.examen",
        component: require('./views/ExamenPlantillaView.vue').default,
    },
    {
        path: "/spa/laboratorio/plantilla/prueba",
        name: "lab.plantilla.prueba",
        component: require('./views/PruebaPlantillaView.vue').default,
    },
    {
        path: "/spa/laboratorio/reportes/produccion",
        name: "lab.reporte.produccion_area",
        component: require('./views/reports/ProduccionArea.vue').default,
    },
    //Examenes
     {
        path: "/spa/laboratorio/reportes/examenes",
        name: "laboratorio.reportes.examenes",
        component: require('@moduleLab/views/reports/ExamenesList.vue').default,
    },
];

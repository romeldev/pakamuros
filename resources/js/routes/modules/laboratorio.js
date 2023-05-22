export default [
    {
        path: "/spa/laboratorio/reportes",
        name: "laboratorio.orden.reportes",
        component: require('../../views/laboratorio/reportes/Index.vue').default,
    },
    {
        path: "/spa/laboratorio/orden",
        name: "laboratorio.orden.index",
        component: require('../../views/laboratorio/laboratorio/orden/Index.vue').default,
    },
    {
        path: "/spa/laboratorio/orden/registro",
        name: "laboratorio.orden.registro",
        component: require('../../views/laboratorio/laboratorio/orden/Formulario.vue').default,
    },
    {
        path: "/spa/laboratorio/resultados/:IdOrdenLaboratorio",
        name: "laboratorio.orden.resultados",
        component: require('../../views/laboratorio/laboratorio/resultados/FormularioResultados.vue').default,
        props: true
    },
    {
        path: "/spa/laboratorio/patologia/orden",
        name: "anatomiaPatologica.orden.index",
        component: require('../../views/laboratorio/anatomiaPatologica/orden/Index.vue').default
    },
    {
        path: "/spa/personal",
        name: "personal-index",
        component: require('../../views/laboratorio/personal/Index.vue').default,
    },
    {
        path: "/spa/examen-plantillas",
        name: "examen-plantillas",
        component: require('../../views/laboratorio/examenPlantillas/Index.vue').default,
    },
    {
        path: "/spa/items-plantilla",
        name: "items-plantilla",
        component: require('../../views/laboratorio/itemsPlantilla/Index.vue').default,
    },
    {
        path: "/spa/laboratorio/reportes/grupo-pruebas",
        name: "laboratorio.reportes.resultados.servicio",
        component: require('../../views/laboratorio/reportes/ResultadosServicio.vue').default
    },
    {
        path: "/spa/laboratorio/reportes/produccion",
        name: "laboratorio.reportes.produccion.area",
        component: require('../../views/laboratorio/reportes/ProduccionArea.vue').default
    },
    {
        path: "/spa/laboratorio/reportes/paciente",
        name: "laboratorio.reportes.examen.paciente",
        component: require('../../views/laboratorio/reportes/ExamenesPorPaciente.vue').default
    },
    {
        path: "/spa/laboratorio/reportes/consolidado-mensual-paciente",
        name: "laboratorio.reportes.consolidado.mensual.paciente",
        component: require('../../views/laboratorio/reportes/ConsolidadoMensualPaciente.vue').default
    },
    {
        path: "/spa/laboratorio/reportes/produccion-servicio",
        name: "laboratorio.reportes.produccion.servicio",
        component: require('@viewsModuleLaboratorio/reports/ProduccionServicio.vue').default
    },
    {
        path: "/spa/laboratorio/reportes/produccion-diaria",
        name: "laboratorio.reportes.produccion.diaria",
        component: require('@viewsModuleLaboratorio/reports/ProduccionDiaria.vue').default
    },
    {
        path: "/spa/laboratorio/reportes/atencion-diaria",
        name: "lb.reportes.atencion.diaria",
        component: require('@viewsModuleLaboratorio/reports/AtencionDiaria.vue').default
    },
];

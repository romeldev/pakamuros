export default [
    {
        path: "/spa/img/test",
        name: "img.test",
        component: require('@moduleImagenologia/views/Test.vue').default,
    },
    {
        path: "/spa/img/estudios",
        name: "img.estudios",
        component: require('@moduleImagenologia/views/ResultadosEstudiosView.vue').default,
    },
    {
        path: "/spa/img/programacion",
        name: "img.programacion",
        component: require('@moduleImagenologia/views/Programacion/ProgramacionView.vue').default,
    },
    // ANTENCION
    {
        path: "/spa/img/programacion/:id",
        component: require('@moduleImagenologia/views/Programacion/index').default,
        children: []
    }
];

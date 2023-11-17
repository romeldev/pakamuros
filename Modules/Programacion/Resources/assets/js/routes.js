export default [
    {
        path: "/spa/prog/turnos",
        name: "prog.turnos",
        component: require('./views/Turno/IndexView').default,      
    },
    {
        path: "/spa/prog/programacion",
        name: "prog.programacion",
        component: require('./views/Programacion/IndexView').default,      
    },
    {
        path: "/spa/prog/periodos",
        name: "prog.periodos",
        component: require('./views/Periodo/IndexView').default,      
    },
]
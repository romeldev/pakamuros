export default {
    icon: "mdi-calendar-clock", 
    clave: "KP",   
    title: "Programación",
    items: [
        {            
            // icon: "mdi-clipboard-check",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Gestión de Turnos",           
            to: { name: "prog.turnos" },           
        },
        {            
            // icon: "mdi-calendar-plus-outline",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Calendarizar",           
            to: { name: "prog.programacion" },           
        },
        {            
            // icon: "mdi-calendar",
            // icon: "mdi-checkbox-blank-circle-outline",
            icon: "mdi-check-bold",
            title: "Periodos",           
            to: { name: "prog.periodos" },           
        },
        
    ]
}
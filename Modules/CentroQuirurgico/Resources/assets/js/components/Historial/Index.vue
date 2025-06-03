<template>
    <div>
         <HistorialCirujano 
            :IdAtencion="IdAtencion"
            :Atencion="Atencion"
            :readMode="readMode"
            :IdProgramacion="Atencion?.ProgramacionCqx?.IdProgramacion"
        />
    </div>
</template>

<script>

import HistorialCirujano from './HistorialCirujano.vue'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
        
    },

    components: {
        HistorialCirujano,
    },

    methods:{

        submited(event){
            this.$emit('submited', { item: event.item, action : event.action })
        }
        
    }
}
</script>

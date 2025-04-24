<template>
    <v-row>
        <v-col cols="12" sm="6">
            <v-row>
                <v-col cols="12">
                    <FiliacionIngreso :atencion="atencion" />
                </v-col>
                <v-col cols="12">
                    <FiliacionPaciente :atencion="atencion" />
                </v-col>
            </v-row>
        </v-col>
         <v-col cols="12" sm="6">
            <FiliacionProgramacion :atencion="atencion" :programacion="programacion"/>
        </v-col> 
    
        
    </v-row>
</template>

<script>
import { mapState } from 'vuex';

import FiliacionIngreso from './../../components/Filiacion/FiliacionIngreso.vue'
import FiliacionPaciente from './../../components/Filiacion/FiliacionPaciente.vue'
import FiliacionProgramacion from './../../components/Filiacion/FiliacionProgramacion.vue'

export default {
    components: {
        FiliacionIngreso,
        FiliacionPaciente,
        FiliacionProgramacion,
    },

    computed: {
        ...mapState({
            atencion: state => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
        })
    },
    
    

}
</script>

<style>

</style>
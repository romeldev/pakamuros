<template>

    <v-card flat>
  
        <v-card-text>
            <InstrumentosEnfermeria 
                :programacion="programacion"
                @submited="submited"
            />
            
        </v-card-text>
    </v-card>
</template>

<script>
import InstrumentosEnfermeria from '../../components/InstrumentosEnfermeria/Index.vue'

//import Egresos24 from './../../components/Egreso24/Index.vue'

import {mapState} from 'vuex'

export default {
    components: {
        InstrumentosEnfermeria,
    },

    computed: {
        ...mapState({
            atencion: state => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion,
        })
    }

 
}
</script>

<style>

</style>

<template>
    <EscalaAtencionDetalle :IdAtencion="atencion.IdAtencion"  :Atencion="atencion"   :readMode="readMode"                  
    />
</template>

<script>
import EscalaAtencionDetalle from '../../../../../../Enfermeria/Resources/assets/js/components/EscalaAtencionDetalle/Index.vue'
import {mapState} from 'vuex'

export default {
    props: {
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },

    },
    components: {
        EscalaAtencionDetalle,
    },
    mounted() {
        console.log('Atención al montar:', this.atencion);
    },
    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion,
            paciente: (state) => state.emergencia.atencion.paciente,
        }),
      
     
    },


}
</script>

<style>

</style>

<template>
    <div>
        <VisitasMedicas ref="VisitasMedicas"
            :IdCuenta="atencion.IdCuenta"
            :IdAtencion="atencion.IdAtencion"
            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"

            :IdMedicoActual="estanciaActual.IdMedicoRecibe"
            :IdServicioActual="estanciaActual.IdServicio"
            :IdEstanciaActual="estanciaActual.IdEstanciaHospitalaria"
            :estanciaActual="estanciaActual"
        />
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import VisitasMedicas from './../../components/VisitaMedica/Index.vue'

export default {
    components: {
        VisitasMedicas,
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
        }),

        ...mapGetters({
            estanciaActual: 'emergencia/atencion/GET_ESTANCIA_ACTUAL'
        })
    },

    watch: {
        'estanciaActual.IdEstancia': {
            deep: true,
            immediate: true,
            handler(newVal, oldVal){
                // console.log({newVal, oldVal})
                if(oldVal===undefined && newVal!==undefined) {
                    const vm = this
                    setTimeout(function() {
                        vm.$refs.VisitasMedicas.getData()
                    }, 1000)
                }
            }
        }
    },

    mounted() {
        console.log(this.store)
    }
}
</script>

<style>

</style>

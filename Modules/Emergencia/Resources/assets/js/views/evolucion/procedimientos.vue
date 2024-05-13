<template>

    <div>
        <Procedimientos ref="Procedimientos"
            :IdAtencion="atencion.IdAtencion"
            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
            :IdPuntoCarga="0"
            :IdServicio="evolucion.IdServicio"
            :items="procedimientos"
            :diagnosticos="diagnosticos"
            :IdEvolucion="IdEvolucion"
            :readonly="!evoEmEditable"
        />
    </div>
</template>

<script>
import { mapState } from 'vuex'
import Procedimientos from './../../components/Procedimiento/Index.vue'

export default {
    components: {
        Procedimientos,
    },

    data() {
        return {
            loading: false,
            IdEvolucion: null,
        }
    },

    computed: {
        ...mapState({
            atencion: (state) => state.emergencia.atencion.atencion,
            evoluciones: (state) => state.emergencia.atencion.evoluciones,
            servicios: (state) => state.repo.maestras.servicios,
        }),

        evolucion() {
            return this.evoluciones.find(x => x.IdEvolucion == this.IdEvolucion) || {}
        },

        diagnosticos() {
            return this.evolucion.Diagnosticos || []
        },

        procedimientos() {
            return this.evolucion.Procedimientos || []
        },
    },

    watch: {
        '$route.params.IdEvolucion': {
            immediate: true,
            handler: function (val) {
                if(val!==undefined && val!==null){
                    this.IdEvolucion = parseInt(val)
                }else {
                    this.IdEvolucion = null
                }
            },
        }
    },
}
</script>

<style>

</style>

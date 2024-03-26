<template>
    <div>
        <ReporteAnestesiologo ref="ReporteAnestesiologo" />

        <v-text-field class="pa-5"
            outlined
            v-model="diagnostico"
            dense
            hide-details="auto"
            placeholder="Seleccione diagnostico"
        
        >
            <template v-slot:append-outer>
                <BuscarDiagnosticoDialog ref="BuscarDiagnosticoDialog" @select="handleBuscarDiagnostico"/>
            </template>
        </v-text-field>

    </div>
</template>

<script>
import ReporteAnestesiologo from '@moduleCQX/components/ReporteAnestesiologo/ReporteAnestesiologo.vue'
export default {
    components: {
        ReporteAnestesiologo,
    },

    data() {
        return {
            diagnostico: null,
        }
    },

    mounted() {
        this.$nextTick(() => {
            // this.$refs.ReporteAnestesiologo.open({ action: 'create', item: {IdSolicitudSop: 11470} })
            // return 

            const item = {
                IdSolicitudSop: 11470,
                IdReporteAc: 3,
            }

            this.$refs.ReporteAnestesiologo.open({ action: 'edit', item })
        })
    },

    methods: {
        handleBuscarDiagnostico(data) {
            console.log(data)
        }
    }
}
</script>

<style>

</style>
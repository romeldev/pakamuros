<template>
    <div>
        <ReporteAnastesiologo ref="ReporteAnastesiologo" />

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
import ReporteAnastesiologo from '@moduleCQX/components/ReporteAnastesiologo/ReporteAnastesiologo.vue'
export default {
    components: {
        ReporteAnastesiologo,
    },

    data() {
        return {
            diagnostico: null,
        }
    },

    mounted() {
        this.$nextTick(() => {
            this.$refs.ReporteAnastesiologo.open({ action: 'create', item: null })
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
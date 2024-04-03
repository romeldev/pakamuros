<template>
    <v-card outlined>
        <v-card-title>
            {{ title  }}

            <v-spacer></v-spacer>
            <v-btn class="cqx" @click="openReporteAnestesiologo('create')">
                Crear
            </v-btn>
        </v-card-title>
        <v-card-text>
            mostrar pdf
            {{  programacion }}
        </v-card-text>
        <ReporeteAnestesiologo ref="ReporeteAnestesiologo" />
    </v-card>
</template>

<script>
import ReporeteAnestesiologo from './../../components/ReporteAnestesiologo/ReporteAnestesiologo.vue'
import { mapState } from 'vuex'
export default {
    components: {
        ReporeteAnestesiologo,
    },
    
    data() {
        return {
            title: 'REPORTE - ANESTESIÓLOGO',
        }
    },

    computed: {
        ...mapState({
            programacion: state => state.cqx.atencion.data?.Programacion || {}
        })
    },

    methods: {
        openReporteAnestesiologo(action='create') {

            let item = null

            if(action == 'create') {
                item = {
                    IdProgramacion: this.programacion.IdProgramacion
                }
            }else {
                item = {
                    IdReporteAc: 123
                }
            }

            this.$refs.ReporeteAnestesiologo.open({action, item})
        }
    }
}
</script>

<style>

</style>
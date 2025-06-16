<template>
    <HistorialCirujano  v-if="programacionCqx" :programacionCqx="programacionCqx" :programacion="programacion"
        :atencion="atencion" :IdProgramacion="programacionCqx.IdProgramacion" :IdAtencion="IdAtencion" />
</template>

<script>
import { mapState } from 'vuex'
//import HistorialCirujano from '../../components/Historial/Index.vue'
import HistorialCirujano from '../../components/Historial/HistorialCirujano.vue'

export default {
    components: { HistorialCirujano },

    props: {
        IdAtencion: {
            type: Number,
            required: true
        }
    },
    data() {
        return {
            programacionCqx: null,
            form: new Form({
                IdReporteCirujano: null,
                IdProgramacion: null,
                IdAtencion: null,
            }),
        }
    },
    computed: {
        ...mapState({
            atencion: state => state.cqx.atencion.data,
            programacion: state => state.cqx.atencion.programacion
        })
    },
    async mounted() {
        if (!this.atencion || this.atencion.IdAtencion !== this.IdAtencion) {
            await this.$store.dispatch('cqx/atencion/fetchData', this.IdAtencion)
        }
        this.$nextTick(() => {
            console.log('anestesiologopadre', this.atencion);
            if (this.atencion.AtencionPrevia === null) {
                this.programacionCqx = this.atencion.ProgramacionCqx
            }
            this.programacionCqx = this.atencion.AtencionPrevia.ProgramacionCqx
            //console.log(' Evaluando programacionCqx:', this.programacionCqx); // <--- esto lo fuerza
        });
        console.log('🟢 atencion cargada:', this.atencion)
        console.log('🟢 programacion cargada:', this.programacion)
    },

}
</script>

<style></style>
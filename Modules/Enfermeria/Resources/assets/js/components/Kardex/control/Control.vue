<template>
    <v-card outlined>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6">
                    <DiagnosticoMed readonly :IdAtencion="atencion.IdAtencion" :IdClasificacionDx="1"
                        :items="diagnosticos" :IdFuenteFinanciamiento="data.IdFuenteFinanciamiento"
                        :OtrasActividades="OtrasActividades" :HisProgramas="atencion.HisProgramas" />
                </v-col>
                <v-col cols="12" sm="6">
                    <DiagnosticosEnfer :form="data" :readonly="readonly" />
                </v-col>
            </v-row>
        </v-card-text>
        <v-card-actions>
            <v-spacer></v-spacer>
            <v-btn color="enfermeria" text @click="onSave" :loading="busy" :disabled="readonly || busy">
                Guardar
            </v-btn>
        </v-card-actions>
    </v-card>
</template>
<script>
import DiagnosticosEnfer from "./DiagnosticosEnfer/DiagnosticosEnfer.vue";
import DiagnosticoMed from "./DiagnosticoMed";
import { mapState, mapActions } from "vuex";
export default {
    components: {
        DiagnosticosEnfer,
        DiagnosticoMed,
    },
    props: {
        readonly: { type: Boolean, default: false, },
    },
    data: () => ({
        busy: false,
    }),
    computed: {
        ...mapState({
            data: state => state.enfermeria.kardex.form || {}
        }),
        atencion() {
            return this.data.Atencion || {};
        },
        diagnosticos() {
            return this.atencion.Diagnosticos || [];
        },
        OtrasActividades() {
            return this.atencion.OtrasActividades || [];
        },
    },
    methods: {
        ...mapActions({
            resetDataOriginal: "enfermeria/kardex/resetDataOriginal",
        }),
        async onSave() {
            try {
                this.errors.clear();
                this.busy = true
                let params = this.data;
                const { data } = await axios.put(`/epidemio/diabetes/${this.idCuenta}/comorbilidad`, params)
                this.data.fill(data);
                this.$toast('success', 'Datos de consulta guardados!')
                this.$emit('success', this.data)
                this.resetDataOriginal()
            } catch (error) {
                this.$toast2('error', error)
                if (error.response && error.response.status === 422) {
                    this.errors.set(this.extractErrors(error.response));
                }
            } finally {
                this.busy = false
            }
        },
    },


}
</script>

<template>
    <v-row justify="center">
        <v-dialog
            v-model="dialog"
            persistent
            scrollable
            max-width="700px"
        >
            <v-card>
                <v-card-title>
                    <v-icon left>mdi-account</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn icon @click="close">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0"></v-divider>
                <v-card-text class="mt-2">
                    <v-row>
                        <v-col cols="12">
                            <pre>{{ solicitud }}</pre>
                        </v-col>
                        <v-col cols="12">
                            hallazgos
                        </v-col>
                        <v-col cols="12">
                            <RespuestaDiagnosticos
                                v-model="form.Diagnosticos"
                                :Tipo="2"
                                :IdInterconsulta="solicitud?.IdInterconsulta"
                                :IdFuenteFinanciamiento="solicitud?.IdFuenteFinanciamiento"
                                :IdTipoServicio="solicitud?.IdTipoServicio"
                            />
                        </v-col>
                        <v-col cols="12">
                            procedimientos
                        </v-col>
                    </v-row>
                </v-card-text>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
import RespuestaDiagnosticos from './RespuestaDiagnosticos.vue'
export default {
    components: {
        RespuestaDiagnosticos,
    },

    data() {
        return {
            icon: 'mdi-clipboard-edit-outline',
            title: 'Interconsulta - Respuesta',
            action: null,
            dialog: false,
            loading: false,
            saving: false,

            form: new Form({
                IdSolicitud: null,
                FechaRespuesta: null,
                Hallazgos: null,
                Sugerencias: null,
                Diagnosticos: [],
                Procedimientos: [],
            }),

            solicitud: null,
        }
    },

    mounted() {
        this.open({ action: 'edit', item: { IdInterconsulta: 121814}})
    },

    methods: {
        async open({action, item = null}) {
            this.dialog = true
            this.action = action
            
            const solicitud = await this.getSolicitud(item.IdInterconsulta)
            if(solicitud) {
                this.solicitud = solicitud
            }
        },

        close() {
            this.dialog = false
            this.solicitud = {}
            this.items = []
            this.selectedItem = null
        },

        async getSolicitud(id) {
            var item = null;
            try {
                this.loading = true
                const { data } = await axios.get(`/common/interconsultas/solicitudes/${id}`)
                item = data.data
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.loading = false
                return item
            }
        },

        async onSubmit() {
            if(!!this.saving) return
            try {
                this.saving = true
                const { data } = await this.form.put(`/common/interconsultas/${this.solicitud.IdInterconsulta}/especialista`)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.$toast("error", error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>
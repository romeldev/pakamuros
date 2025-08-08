<template>
    <v-dialog v-model="dialog" scrollable width="600" persistent>
        <v-card>
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Fecha -->
                    <v-col cols="6">
                        <v-autocomplete dense outlined label="Categoría" hide-details="auto" :loading="form.busy"
                            :clearable="clearable" :readonly="readonly"></v-autocomplete>
                    </v-col>
                    <v-col cols="6">
                        <v-text-field dense outlined type="datetime-local" label="Fecha"
                            hide-details="auto"></v-text-field>
                    </v-col>
                    <v-col cols="12">
                               <v-text-field dense outlined
                            label="Descripción" 
                            :value="form.Medico"
                            hide-details="auto"
                            readonly
                        >
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn color="primary" :loading="saving" block dark>
                    <v-icon left>mdi-content-save</v-icon>
                    Registrar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-timeline',
            title: 'NUEVO ANTECEDENTE',
            dialog: false,
            saving: false,
            form: new Form({
                IdEvolucion: null,
                IdAtencion: null,
                IdServicio: null,
                SecuenciaEstancia: null,
                IdMedico: null,
                Medico: null,
                Fecha: null,
            }),
        }
    },

    methods: {
        handleBuscadorMedico(medico) {
            this.form.IdMedico = medico.IdMedico
            this.form.Medico = medico.ApellidosNombres
        },

        open(data) {
            this.form.clear()
            this.form.reset()
            this.dialog = true

            this.form.IdAtencion = data.IdAtencion
            this.form.IdServicio = data.IdServicio
            this.form.SecuenciaEstancia = data.SecuenciaEstancia
            this.form.Fecha = data.Fecha

            //asignar medico automatico
            if (this.$user().IdMedico) {
                this.form.IdMedico = this.$user().IdMedico
                this.form.Medico = this.$user().ApellidosNombres
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                const { data } = await this.form.post(`/emergencia/evoluciones`)
                this.$emit('submited', data.data)
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

    }
}
</script>

<style></style>

<template>
    <v-dialog v-model="dialog"
        width="900"
        scrollable
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Quirurgico -->
                    <v-col cols="12" sm="6" md="4">
                        <v-textarea dense outlined :rows="rows"
                            label="Quirúrgicos"
                            v-model="form.Quirurgico"
                            hide-details="auto"
                            :error="form.errors.has('Quirurgico')"
                            :error-messages="form.errors.get('Quirurgico')"
                        ></v-textarea>
                    </v-col>
                    <!-- Alergico -->
                    <v-col cols="12" sm="6" md="4">
                        <v-textarea dense outlined :rows="rows"
                            label="Alergias"
                            v-model="form.Alergico"
                            hide-details="auto"
                            :error="form.errors.has('Alergico')"
                            :error-messages="form.errors.get('Alergico')"
                        ></v-textarea>
                    </v-col>
                    <!-- Patologico -->
                    <v-col cols="12" sm="6" md="4">
                        <v-textarea dense outlined :rows="rows"
                            label="Patológico"
                            v-model="form.Patologico"
                            hide-details="auto"
                            :error="form.errors.has('Patologico')"
                            :error-messages="form.errors.get('Patologico')"
                        ></v-textarea>
                    </v-col>

                    <!-- Familiar -->
                    <v-col cols="12" sm="6" md="4">
                        <v-textarea dense outlined :rows="rows"
                            label="Familiares"
                            v-model="form.Familiar"
                            hide-details="auto"
                            :error="form.errors.has('Familiar')"
                            :error-messages="form.errors.get('Familiar')"
                        ></v-textarea>
                    </v-col>
                    <!-- Obstetrico -->
                    <v-col cols="12" sm="6" md="4">
                        <v-textarea dense outlined :rows="rows"
                            label="Obstétrico"
                            v-model="form.Obstetrico"
                            hide-details="auto"
                            :error="form.errors.has('Obstetrico')"
                            :error-messages="form.errors.get('Obstetrico')"
                        ></v-textarea>
                    </v-col>
                    <!-- Otros -->
                    <v-col cols="12" sm="6" md="4">
                        <v-textarea dense outlined :rows="rows"
                            label="otros"
                            v-model="form.Otros"
                            hide-details="auto"
                            :error="form.errors.has('atecedentes.Otros')"
                            :error-messages="form.errors.get('Otros.Otros')"
                        ></v-textarea>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                >Guardar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-account-clock',
            title: 'PACIENTE - ANTECEDENTES',
            dialog: false,
            saving: false,
            loading: false,
            rows: 3,

            form: new Form({
                IdPaciente: null,
                Otros: null,
                Alergico: null,
                Obstetrico: null,
                Quirurgico: null,
                Familiar: null,
                Patologico: null,
            })
        }
    },

    methods: {
        openForm(IdPaciente) {
            this.form.IdPaciente = IdPaciente
            this.dialog = true
            this.getData()
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                const {data} = await this.form.get(`/emergencia/pacientes/${this.form.IdPaciente}/antecedentes`)
                this.form.fill(data.data)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const url = `/emergencia/pacientes/${this.form.IdPaciente}/antecedentes`
                const {data} = await this.form.post(url)
                this.form.fill(data.data)
                // return
                this.$toast('success', 'Datos guardados!')
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        }
    }
}
</script>

<style>

</style>

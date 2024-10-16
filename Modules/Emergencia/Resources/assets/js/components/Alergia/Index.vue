<template>
    <div>
        <v-btn dark rounded x-small depressed
            @click="open()"
            :color="paciente?.TieneAlergias=='SI'? 'orange': 'grey'"
        >
            <v-icon left small>{{icon}}</v-icon>
            {{ title }}
        </v-btn>

        <v-dialog v-model="dialog" width="420" scrollable persistent>
            <v-card :loading="loading">
                <v-card-title>
                    <v-icon left v-if="icon">{{icon}}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="close()">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>
                <v-card-text class="pt-3">
                    <v-row>
                        <!-- Respuesta -->
                        <v-col cols="12">
                            <v-select dense outlined
                                :items="tipoRespuestas"
                                label="Respuesta" clearable
                                v-model="form.TieneAlergias"
                                hide-details="auto"
                                :error="form.errors.has('TieneAlergias')"
                                :error-messages="form.errors.get('TieneAlergias')"
                                @change="form.Alergias = null"
                            ></v-select>
                        </v-col>

                        <!-- Alergias -->
                        <v-col cols="12" v-if="form.TieneAlergias=='SI'">
                            <v-textarea dense rows="2" outlined
                                label="Alergias" clearable
                                placeholder="Medicamentos o alimentos"
                                v-model="form.Alergias"
                                hide-details="auto"
                                :error="form.errors.has('Alergias')"
                                :error-messages="form.errors.get('Alergias')"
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

    </div>
</template>

<script>

export default {

    props: {
        paciente: { type: Object, default: () => {} }
    },

    data() {
        return {
            title: 'ALERGIAS',
            icon: 'mdi-allergy',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdPaciente: null,
                TieneAlergias: null, // null, 0:No especifica, 1:SI, 2: NO
                Alergias: null,
            }),

            tipoRespuestas: [ 'NO', 'SI', 'NO ESPECIFICA'],
        }
    },

    methods: {
        open() {
            this.form.clear()
            this.form.reset()
            this.dialog = true

            this.form.IdPaciente = this.paciente.IdPaciente
            this.form.TieneAlergias = this.paciente.TieneAlergias
            this.form.Alergias = this.paciente.Alergias
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },


        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `/emergencia/pacientes/${this.form.IdPaciente}/alergias`
                const {data} = await this.form.submit(method, url)
                this.$store.commit('emergencia/atencion/SET_PACIENTE_ALERGIAS', data.data)

                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    },
}
</script>

<style>

</style>

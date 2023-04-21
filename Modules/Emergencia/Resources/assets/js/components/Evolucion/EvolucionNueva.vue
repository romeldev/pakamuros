<template>
    <v-dialog
        v-model="dialog"
        scrollable width="480"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card>
            <v-card-title>
                <v-icon left>{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Fecha -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            type="datetime-local"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                        ></v-text-field>
                    </v-col>
                    <!-- IdMedico -->
                    <v-col cols="12">
                        <v-text-field dense outlined
                            :label="`Medico ${this.form.IdMedico || ''}`"
                            :value="form.Medico"
                            hide-details="auto"
                            :error="form.errors.has('IdMedico')"
                            :error-messages="form.errors.get('IdMedico')"
                            readonly
                        >
                            <template slot="append">
                                <BuscadorMedico btnText="" btnIcon @click:row="handleBuscadorMedico"/>
                            </template>
                        </v-text-field>
                    </v-col>
                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" block text>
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
            icon: 'mdi-chart-line-variant',
            title: 'NUEVA EVOLUCION',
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

        open(data){
            this.form.clear()
            this.form.reset()
            this.dialog = true

            this.form.IdAtencion = data.IdAtencion
            this.form.IdServicio = data.IdServicio
            this.form.SecuenciaEstancia = data.SecuenciaEstancia
            this.form.Fecha = data.Fecha
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
        },

        async onSubmit() {
            try {
                this.saving = true
                const {data} = await this.form.post(`/emergencia/evoluciones`)
                // console.log(data.data)

                // agregar evolucion al listado de evoluciones en la atencion
                this.$store.commit('emergencia/atencion/ADD_EVOLUCION', data.data)

                // cargar evolucion a la store evolucion
                this.$store.commit('emergencia/evo/SET_ID_ATENCION', data.data.IdAtencion)
                this.$store.commit('emergencia/evo/SET_ID_EVOLUCION', data.data.IdEvolucion)
                this.$store.commit('emergencia/evo/SET_EVOLUCION', data.data)
                this.$store.commit('emergencia/evo/SET_DIAGNOSTICOS', data.data.Diagnosticos)

                this.$store.commit('emergencia/evo/SET_DIETAS', [])
                this.$store.commit('emergencia/evo/SET_RECETAS_FARM', [])
                this.$store.commit('emergencia/evo/SET_RECETAS_SERV', [])
                this.$store.commit('emergencia/evo/SET_INTERCONSULTAS', [])

                // navegar a la evolucion creada con la accion "consulta"
                this.$router.push({
                    name: 'emer.atencion.evolucion.consulta',
                    params: {
                        id: data.data.IdAtencion,
                        IdEvolucion: data.data.IdEvolucion,
                    }
                })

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

<style>

</style>

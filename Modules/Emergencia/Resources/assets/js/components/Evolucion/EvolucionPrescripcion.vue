<template>
    <div>
        <v-row>
            <v-col cols="12">
                <v-card>
                    <v-card-subtitle>
                        {{ title }}
                    </v-card-subtitle>
                </v-card>
                <v-card-text>
                    <v-textarea
                        v-model="form.prescripcion"
                        label="Descripcion"
                        outlined
                        rows="5"
                    ></v-textarea>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="primary"
                        @click="onSubmit()"
                        v-if="action=='create'"
                        :loading="saving"
                    >Crear</v-btn>
                    <v-btn color="success"
                        @click="onSubmit()"
                        v-if="action=='edit'"
                        :loading="saving"
                    >Actualizar</v-btn>
                    <v-btn color="error"
                        @click="onSubmit()"
                        v-if="action=='edit'"
                        :loading="saving"
                    >Eliminar</v-btn>
                </v-card-actions>
            </v-col>

             <v-col cols="12">
                Historial de presceipciones por fecha y medico

                <v-row>
                    <v-col cols="12" v-for="(evolucion, key) in historialEvoluciones" :key="key">
                        <v-card>
                            <p>Evolucion Fecha: {{ evolucion.Fecha }}</p>
                            <p>Evolucion Medico: {{ evolucion.Medico }}</p>
                            <p>Evolucion Prescripcion: {{ evolucion.Prescripcion }}</p>
                        </v-card>
                    </v-col>
                </v-row>
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    props: {
        IdEvolucion: { type: Number },
        IdAtencion: { type: Number },
    },

    data() {
        return {
            title: 'Prescripción',
            saving: false,
            form: new Form({
                IdPrescripcion: null,
                IdEvolucion: null,
                Descripcion: null,
            }),

            historialEvoluciones: [],

            loadingHistorialPrescripcion: false,
        }
    },

    mounted() {
        // this.getEvolucionPrescripciones()
    },

    computed: {
        action() {
            return this.form.IdPrescripcion ? 'Modificar' : 'Guardar'
        },
    },

    methods: {
        async getEvolucionPrescripciones() {
            try {
                this.loadingHistorialPrescripcion = true

                const {data} = await axios.get('/emergencia/evolucion-prescripciones', {
                    params: {
                        IdEvolucion: this.IdEvolucion,
                    },
                })

            } catch (error) {
                this.$toast('error', 'Error al obtener historial de prescripciones')
            }  finally {
                this.loadingHistorialPrescripcion = false
            }
        },

        async getHistorialEvoluciones() {
            try {
                this.loadingHistorialPrescripcion = true
                const {data} = await this.form.get('/emergencia/evoluciones/historial/prescripciones', {
                    params: {
                        IdAtencion: this.IdAtencion,
                    },
                })
                this.historialEvoluciones = data.data
            } catch (error) {
                this.$toast('error', 'Error al obtener historial de prescripciones')
            }  finally {
                this.loadingHistorialPrescripcion = false
            }
        },

        async onsubmit() {
            this.form.post('/emergencia/evolucion/prescripcion', {
                params: {
                    IdEvolucion: this.IdEvolucion,
                },
            })
            .then((response) => {
                this.$emit('onsubmit')
            })
            .catch((error) => {
                console.log(error)
            })
        },
    }
}
</script>

<style>

</style>

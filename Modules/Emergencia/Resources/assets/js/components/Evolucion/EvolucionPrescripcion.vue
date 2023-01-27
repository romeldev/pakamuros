<template>
    <div>
        <v-row>
            <v-col cols="12" md="6">
                <v-card outlined>
                    <v-card-subtitle class="d-flex">
                        <v-icon left>{{icon}}</v-icon>
                        {{ title }} {{ this.form.IdPrescripcion?? ''}}

                        <v-spacer></v-spacer>
                        <!-- E: {{ form.IdEvolucion }} -->
                        <v-btn color="teal lighten-3" dark small
                            @click="onSubmit()"
                            v-if="action=='create'"
                            :loading="saving"
                        >Guardar</v-btn>
                        <v-btn color="purple lighten-3" dark small
                            @click="onSubmit()"
                            v-if="action=='edit'"
                            :loading="saving"
                        >Modificar</v-btn>
                    </v-card-subtitle>
                    <v-card-text>
                        <v-row>
                            <v-col cols="12">
                                <v-textarea outlined rows="5"
                                    v-model="form.Descripcion"
                                    label="Descripcion"
                                    hide-details="auto"
                                    :error="form.errors.has('Descripcion')"
                                    :error-messages="form.errors.get('Descripcion')"
                                ></v-textarea>
                            </v-col>
                        </v-row>
                    </v-card-text>
                </v-card>
            </v-col>

            <v-col cols="12" md="6">
                <v-card outlined :loading="loadingHistorialEvoluciones">
                    <v-card-subtitle>
                        <v-icon left>mdi-history</v-icon>
                        Historial de Prescripciones
                    </v-card-subtitle>
                    <v-card-text>
                        <v-timeline align-top dense>
                            <v-timeline-item
                                v-for="(prescripcion, key) in historialEvoluciones" :key="key"
                                :color="prescripcion.IdEvolucion==form.IdEvolucion? 'purple lighten-3': 'teal lighten-3'"
                                small
                            >
                                <v-row class="pt-1">
                                    <v-col cols="12" sm="3">
                                        <strong>
                                            {{ prescripcion.FechaEvolucion | moment('DD/MM/YYYY HH:mm A') }}
                                        </strong>
                                    </v-col>
                                    <v-col cols="12" sm="9">
                                        <strong>{{ prescripcion.MedicoEvolucion }}</strong>
                                        <v-chip small dark
                                            color="purple lighten-3"
                                            v-if="prescripcion.IdEvolucion==form.IdEvolucion"
                                        >actual</v-chip>
                                        <div style="white-space: pre;"
                                            v-html="prescripcion.Descripcion"
                                        ></div>
                                        <!-- v-html="prescripcion.Descripcion.replace(/(?:\r\n|\r|\n)/g, '<br />')" -->

                                    </v-col>
                                </v-row>
                            </v-timeline-item>

                        </v-timeline>
                    </v-card-text>
                </v-card>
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
            icon: 'mdi-prescription',
            title: 'PRESCRIPCION',
            saving: false,
            form: new Form({
                IdEvolucion: this.IdEvolucion,
                IdPrescripcion: null,
                Descripcion: null,
            }),

            historialEvoluciones: [],

            loadingHistorialEvoluciones: false,
        }
    },

    mounted() {
        // this.getEvolucionPrescripciones()
    },

    computed: {
        action() {
            return this.form.IdPrescripcion ? 'edit' : 'create'
        },
    },

    methods: {
        clearForm() {
            this.form.clear()
            this.form.reset()
        },

        async getHistorialEvoluciones() {
            try {
                this.loadingHistorialEvoluciones = true
                const {data} = await this.form.get('/emergencia/evoluciones/historial/prescripciones', {
                    params: {
                        IdAtencion: this.IdAtencion,
                    },
                })
                this.historialEvoluciones = data.data
                const evolucion = data.data.find(evolucion => evolucion.IdEvolucion == this.IdEvolucion)
                if(evolucion && evolucion.IdPrescripcion!=null){
                    this.form.fill(evolucion)
                }
            } catch (error) {
                console.log('error', error.message)
                this.$toast('error', 'Error al obtener historial de prescripciones')
            }  finally {
                this.loadingHistorialEvoluciones = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `/emergencia/evolucion-prescripciones`: `/emergencia/evolucion-prescripciones/${this.form.IdPrescripcion}`
                const {data} = await this.form.submit(method, url)
                // return;
                if( this.action== 'create'){
                    this.$toast('success', 'Prescripcion registrada!')
                    this.updateItem({action: this.action, item: data.data})
                    this.form.fill(data.data)
                    this.action = 'edit'
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Prescripcion actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.updateItem({action: this.action, item: data.data})
                    this.form.fill(data.data)
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Prescripcion eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                    this.closeForm()
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.historialEvoluciones.findIndex(x => x.IdPrescripcion==item.IdPrescripcion)
                this.historialEvoluciones.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdPrescripcion==item.IdPrescripcion)
                this.historialEvoluciones.splice(index, 1)
            }else{
                this.historialEvoluciones.unshift(item)
            }
        },
    }
}
</script>

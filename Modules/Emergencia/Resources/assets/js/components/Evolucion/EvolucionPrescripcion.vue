<template>
    <div>
        <v-row>
            <v-col cols="12" md="6">
                <v-card outlined>
                    <v-card-title>
                        <v-icon left>{{icon}}</v-icon>
                        {{ title }} {{ this.form.IdPrescripcion?? ''}}

                        <v-btn icon class="ml-2" small
                            color="primary"
                            @click="addLineaPrescripcion()"
                            v-if="readMode==false"
                        >
                            <v-icon>mdi-plus</v-icon>
                        </v-btn>

                        <v-spacer></v-spacer>
                        <!-- E: {{ form.IdEvolucion }} -->
                        <v-btn color="purple lighten-3" dark small
                            @click="onSubmit()"
                            v-if="action=='create' && readMode==false"
                            :loading="saving"
                        >Guardar</v-btn>
                        <v-btn color="purple lighten-3" dark small
                            @click="onSubmit()"
                            v-if="action=='edit' && readMode==false"
                            :loading="saving"
                        >Modificar</v-btn>
                    </v-card-title>
                    <v-card-text>
                        <v-row>
                            <v-col cols="12">
                                <table width="100%" border="1">
                                    <tr v-for="(item, key) in form.Descripcion" :key="key">
                                        <td width="30px" align="center">{{key+1}}</td>
                                        <td>
                                            <input
                                                v-model="item.text"
                                                :class="{
                                                    'input-cell': true,
                                                    'input-invalid': form.errors.has(`Descripcion.${key}`)
                                                }"
                                                :title="form.errors.get(`Descripcion.${key}`) || '' "
                                                :readonly="readMode"

                                                @keyup="handelKeyPress($event, item, key)"
                                                :ref="'input-'+key"
                                            >
                                        </td>
                                    </tr>
                                </table>
                            </v-col>
                        </v-row>
                    </v-card-text>
                </v-card>
            </v-col>


            <!-- historial -->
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
                                        <!-- <div style="white-space: pre;"
                                            v-html="prescripcion.Descripcion"
                                        ></div> -->
                                        <!-- v-html="prescripcion.Descripcion.replace(/(?:\r\n|\r|\n)/g, '<br />')" -->
                                        <ol>
                                            <li
                                                v-for="(item, key) in prescripcion.Descripcion" :key="key"
                                                v-html="item.text"
                                            ></li>
                                        </ol>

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
        readMode: { type: Boolean, default: false },
    },

    data() {
        return {
            icon: 'mdi-prescription',
            title: 'PRESCRIPCION',
            saving: false,
            form: new Form({
                IdEvolucion: this.IdEvolucion,
                PreDietas: null,
                PreMedicamentos: null,
                PreSolicitudes: null,

                Descripcion: [],
            }),

            historialEvoluciones: [],

            loadingHistorialEvoluciones: false,
        }
    },

    watch: {
        IdEvolucion: {
            inmediate: true,
            handler(value) {
                this.form.IdEvolucion = value
            },
        },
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

        handelKeyPress(e, item, index) {
            if(e.key=='Enter') {
                this.addLineaPrescripcion()
            }

            if(e.key=='Delete') {
                this.form.Descripcion.splice(index, 1)

                if(index>0){
                    this.$nextTick(() => {
                        this.$refs[`input-${index-1}`][0].focus()
                    })
                }
            }
        },

        addLineaPrescripcion(text=null) {
            if( this.readMode) return

            const index = this.form.Descripcion.length

            if(index==0) text = 'Dietas: '

            this.form.Descripcion.push({
                index: index,
                text: text,
            })

            this.$nextTick(() => {
                this.$refs[`input-${index}`][0].focus()
            })
        },

        removeLineaPrescripcion(index) {
            this.form.Descripcion.splice(index, 1)
        },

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
                    this.form.fill( JSON.parse(JSON.stringify(evolucion)))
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
                    this.form.fill(JSON.parse(JSON.stringify(data.data)))
                    // this.action = 'edit'
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Prescripcion actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.updateItem({action: this.action, item: data.data})
                    this.form.fill(JSON.parse(JSON.stringify(data.data)))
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

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        padding: 0 5px;
        /* text-align-last:center !important; */
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 0 0 2px 0!important;
        border-color: red !important
    }
</style>

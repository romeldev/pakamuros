<template>
    <v-row>
        <v-col cols="12" md="6">
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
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
                    <v-btn color="primary" dark x-small
                        rounded
                        @click="onSubmit()"
                        v-if="readMode==false"
                        :loading="saving"
                    >Guardard</v-btn>
                </v-card-subtitle>
                <v-card-text>
                    <v-row>
                        <v-col cols="12">
                            <table width="100%" border="0">
                                <tr v-for="(item, key) in form.Prescripcion" :key="key">
                                    <td width="30px" align="center">{{key+1}}</td>
                                    <td>
                                        <input
                                            v-model="item.text"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Prescripcion.${key}`)
                                            }"
                                            :title="form.errors.get(`Prescripcion.${key}`) || '' "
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
            <v-card outlined>
                <v-card-subtitle class="d-flex py-2">
                    <v-icon left>mdi-history</v-icon>
                    HISTORIAL
                </v-card-subtitle>
                <v-divider class="ma-0"></v-divider>
                <v-card-text class="pa-0">
                    <v-timeline align-top dense>
                        <v-timeline-item
                            v-for="(evolucion, key) in evoluciones" :key="key"
                            :color="evolucion.IdEvolucion==form.IdEvolucion? 'purple lighten-3': 'teal lighten-3'"
                            small
                        >
                            <v-row class="pt-1">
                                <v-col cols="12" sm="3">
                                    <strong>
                                        {{ evolucion.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                                    </strong>
                                </v-col>
                                <v-col cols="12" sm="9">
                                    <strong>{{ evolucion.Medico }}</strong>
                                    <v-chip small dark
                                        color="purple lighten-3"
                                        v-if="evolucion.IdEvolucion==IdEvolucion"
                                    >actual</v-chip>
                                    <ol>
                                        <li
                                            v-for="(item, key) in evolucion.Prescripcion" :key="key"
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
</template>

<script>
import { mapState } from 'vuex'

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
                Prescripcion: [],
            }),

            historialEvoluciones: [],
        }
    },

    watch: {
        Prescripcion: {
            inmediate: true,
            handler(value) {
                // console.log('watch Prescripcion', value)
                if(value){
                    this.form.IdEvolucion = this.IdEvolucion
                    this.form.Prescripcion = JSON.parse(JSON.stringify(value))
                }else {
                    this.form.IdEvolucion = null
                    this.form.Prescripcion = []
                }
            },
        },
    },

    computed: {
        action() {
            return this.form.IdPrescripcion ? 'edit' : 'create'
        },

        ...mapState({
            Prescripcion: state => state.emergencia.evolucion.form.Prescripcion,
            evolucionForm: state => state.emergencia.evolucion.form,
            evoluciones: state => state.emergencia.atencion.atencion.Evoluciones,
        }),
    },

    methods: {

        handelKeyPress(e, item, index) {
            if(e.key=='Enter') {
                if(index+1==this.form.Prescripcion.length){
                    this.addLineaPrescripcion()
                }
            }

            if(e.key=='Delete') {
                this.form.Prescripcion.splice(index, 1)

                if(index>0){
                    this.$nextTick(() => {
                        this.$refs[`input-${index-1}`][0].focus()
                    })
                }
            }
        },

        addLineaPrescripcion(text=null) {
            if( this.readMode) return

            if(!Array.isArray(this.form.Prescripcion)){
                this.form.Prescripcion = []
            }

            const index = this.form.Prescripcion.length

            if(index==0) text = 'Dieta: '

            this.form.Prescripcion.push({
                index: index,
                text: text,
            })

            this.$nextTick(() => {
                this.$refs[`input-${index}`][0].focus()
            })
        },

        removeLineaPrescripcion(index) {
            this.form.Prescripcion.splice(index, 1)
        },

        clearForm() {
            this.form.clear()
            this.form.reset()
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = 'PUT'
                const url = `/emergencia/evoluciones/${this.IdEvolucion}/prescripcion`
                const {data} = await this.form.submit(method, url)
                this.$store.state.emergencia.evolucion.form.Prescripcion = data.data

                this.updateItem({action: 'edit', item: data.data})
                this.$toast('success', 'Datos guardados!')
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        updateItem({action, item}){
            let editEvolucion = this.evoluciones.find(e => e.IdEvolucion == this.IdEvolucion)
            editEvolucion.Prescripcion = item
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

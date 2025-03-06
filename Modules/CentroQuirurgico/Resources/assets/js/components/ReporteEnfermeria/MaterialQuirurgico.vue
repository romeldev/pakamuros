<template>
    <v-dialog v-model="dialog" scrollable width="700" persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card outlined :loading="loading">
            <v-card-title class="d-flex align-center py-2">
                <div class="flex-grow-1 text-center font-weight-bold">
                {{ title }}
            </div>
                <!-- <v-spacer></v-spacer> -->
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row>
                    <v-col cols="12">
                        <Instrumentos :form="form" formKey="Instrumentos" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Instrumentos')"
                            v-html="form.errors.get('Instrumentos')"></div>
                    </v-col>
                    <v-col cols="12">
                        <Insumos :form="form" formKey="Insumos" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Insumos')"
                            v-html="form.errors.get('Insumos')"></div>
                    </v-col>
                    <v-col cols="12">
                        <Equipos :form="form" formKey="Equipos" />
                        <div class="red--text text-caption ml-3" v-if="form.errors.has('Equipos')"
                            v-html="form.errors.get('Equipos')"></div>
                    </v-col>


                    <!-- <v-col cols="12">
                        <v-card outlined>
                            <v-card-text class="pa-0">
                                <v-data-table dense :headers="headers" :items="form.Items" hide-default-footer
                                    disable-filtering disable-sort disable-pagination mobile-breakpoint="0">
                                    <template v-slot:[`item.Descripcion`]="{ item, index }">
                                        <input v-model="item.Descripcion" :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Items.${index}.Descripcion`)
                                            }" :title="form.errors.get(`Items.${index}.Descripcion`)"
                                            :disabled="item.Original==1">

                                    </template>

                                    <template v-slot:[`item.si`]="{ item }">
                                        <v-checkbox dense :value="item.Respuesta === 'SI'"
                                            @change="item.Respuesta = 'SI'" hide-details="auto"
                                            style="margin-top: 0"></v-checkbox>
                                    </template>
                                    <template v-slot:[`item.no`]="{ item }">
                                        <v-checkbox dense :value="item.Respuesta === 'NO'"
                                            @change="item.Respuesta = 'NO'" hide-details="auto"
                                            style="margin-top: 0"></v-checkbox>
                                    </template>
                                    <template v-slot:[`item.Observacion`]="{ item, index }">
                                        <input v-model="item.Observacion" :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Items.${index}.Observacion`)
                                            }" :title="form.errors.get(`Items.${index}.Observacion`)"
                                            :disabled="item.Original==1">

                                    </template>

                                    <template v-slot:[`item.Delete`]="{ item, index }">
                                        <v-icon v-if="item.Original==1">mdi-apps</v-icon>
                                        <v-btn icon small @click="removeItem(index)" color="error" v-else tabindex="-1">
                                            <v-icon>mdi-close</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-card-text>
                             <v-card-actions>
                                <v-btn class="cqx" x-small @click="addItem()">Nuevo</v-btn>
                            </v-card-actions> 
                        </v-card>
                    </v-col> -->
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer />
                <v-btn text class="cqx" v-if="action=='create'" @click="onSubmit()" :loading="saving">
                    Generar
                </v-btn>
                <v-btn text class="success" v-if="action=='edit'" @click="onSubmit()" :loading="saving">
                    Modificar
                </v-btn>
                <v-btn text class="error" v-if="action=='delete'" @click="onSubmit()" :loading="saving">
                    Eliminar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import Instrumentos from './Instrumentos.vue'
import Insumos from './Insumos.vue'
import Equipos from './Equipos.vue'


export default {
    components: {
        Instrumentos,
        Insumos,
        Equipos
        
    },
    data() {
        return {
            title: 'REGISTRO DE MATERIAL QUIRURGICO',
            dialog: false,
            saving: false,
            action: null,
            loading: false,
            apiResource: '/cqx/reportes-chequeos-pre-sop',

            form: new Form({
                IdReporte: null,
                IdProgramacion: null,
                FechaRegistro: null,
                DiagnosticosPreSop: [],
                CirugiasPropuestas: [],
                Paciente: {},
                Items: [],
                Instrumentos: [],
                Insumos: [],
                Equipos: [], 
                Insumos: [],
            }),

         
        }
    },

    computed: {
        readonly() {
            return ['delete', 'show'].includes(this.action)
        }
    },

    methods: {
        toggleRespuesta(item) {
        item.Respuesta = item.Respuesta === 'SI' ? 'NO' : 'SI';
    },
        // addItem() {
        //     this.form.Items.push({
        //         IdItem: null,
        //         Descripcion: null,
        //         Observacion: null,
        //         Respuesta: 'NO',
        //         Original: 0,
        //     })
        // },
        addItem() {
            const nextIndex = this.form.Items.length; // Obtener la posición siguiente
            if (nextIndex < this.items.length) { // Evitar sobrepasar la lista
                this.form.Items.push({
                    IdItem: this.items[nextIndex].value,
                    Descripcion: this.items[nextIndex].text,
                    Observacion: null,
                    Respuesta: 'NO',
                    Original: 0,
                });
            }
        },

        removeItem(index){
            this.form.Items.splice(index, 1)
        },
        
        async open({action, id, atencion}) {
            this.dialog = true
            this.action = action

            if(action=='create'){
                this.form.IdProgramacion = atencion.Programacion.IdProgramacion
                this.form.FechaRegistro = this.$moment().format('YYYY-MM-DD\THH:mm')

                this.form.Items = this.items.map(item => {
                    return {
                        IdItem: item.value,
                        Descripcion: item.text,
                        Respuesta: 'NO',
                        Original: 1,
                    }
                })

                this.form.Paciente = JSON.parse(JSON.stringify(atencion.Paciente))
                this.form.DiagnosticosPreSop = JSON.parse(JSON.stringify(atencion.Programacion.Diagnosticos))
                this.form.CirugiasPropuestas = JSON.parse(JSON.stringify(atencion.Programacion.Procedimientos))
            }else {
                const reporte = await this.getItem(id)
                if(reporte) {
                    this.form.fill(reporte)
                }
            }
        },

        close() {
            this.dialog = false
            this.form.clear()
            this.form.reset()
            this.action = null
        },

        async getItem(id) {
            try {
                this.loading = true
                this.form.clear()
                const {data} = await axios.get(`${this.apiResource}/${id}`)
                return data.data
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al obtener datos del Chequeo Pre SOP')
                return null
            } finally {
                this.loading = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReporte}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Chequeo SOP registrado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Chequeo SOP actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Chequeo SOP eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data() })
                }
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

<style scoped>
    .custom-ul {
        list-style-type: none;
        padding: 0;
        margin: 0;
    }

    .input-cell {
        width: 100% !important;
        outline: 0 !important;
        /* text-align-last:center !important; */
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>
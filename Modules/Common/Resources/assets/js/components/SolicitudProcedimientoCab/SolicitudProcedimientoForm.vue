<template>
    <v-dialog v-model="dialog" width="60rem" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="form.busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" sm="3">
                        <v-row>
                            <!-- Fecha -->
                            <v-col cols="12">
                                <v-text-field dense outlined type="datetime-local" label="Fecha" v-model="form.Fecha"
                                    hide-details="auto" :error="form.errors.has('Fecha')"
                                    :error-messages="form.errors.get('Fecha')" readonly></v-text-field>
                            </v-col>
                            <!-- Indicaciones -->
                            <v-col cols="12">
                                <v-textarea dense outlined rows="3" label="Indicaciones" v-model="form.Indicaciones"
                                    hide-details="auto" :error="form.errors.has('Indicaciones')"
                                    :error-messages="form.errors.get('Indicaciones')"></v-textarea>
                            </v-col>
                        </v-row>
                    </v-col>
                    <v-col cols="12" sm="9">
                        <v-row>
                            <!-- Detalles -->
                            <v-col cols="12">
                                <v-data-table dense :headers="procHeaders" :items="form.Detalles"
                                    :single-expand="singleExpand" :expanded.sync="expanded" item-key="IdProcedimiento"
                                    show-expand class="elevation-1 custom-table" disable-filtering disable-pagination
                                    disable-sort hide-default-footer>
                                    <template v-slot:top>
                                        <v-toolbar flat>
                                            <SelectProcedimiento ref="SelectProcedimiento" label="Procedimiento"
                                                :IdTipoFinanciamiento="IdTipoFinanciamiento"
                                                @change="onAddProcedimiento" :IdPuntoCarga="IdPuntoCarga" />
                                        </v-toolbar>
                                    </template>

                                    <template v-slot:expanded-item="{ headers, item }">
                                        <td :colspan="headers.length" class="px-1">
                                            <v-textarea dense rows="2" placeholder="Observacion"
                                                v-model="item.Observacion" hide-details="auto"></v-textarea>
                                        </td>
                                    </template>

                                    <template v-slot:[`item.Cantidad`]="{ item }">
                                        <v-text-field class="rm-inputline" v-model="item.Cantidad" dense
                                            hide-details="auto" v-mask="'##'" single-line>
                                        </v-text-field>
                                    </template>

                                    <template v-slot:[`item.IdDiagnostico`]="{ item }">
                                        <div style="width: 10rem;">
                                            <v-select :items="diagnosticos" item-value="IdDiagnostico"
                                                placeholder="Diagnostico" v-model="item.IdDiagnostico"
                                                item-text="Diagnostico" class="rm-inputline" dense hide-details="auto"
                                                single-line>
                                            </v-select>
                                        </div>
                                    </template>

                                    <template v-slot:[`item.action`]="{ item, index }">
                                        <v-btn small icon @click="onRemoveProcedimiento(item, index)">
                                            <v-icon color="error">mdi-close</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-col>
                        </v-row>
                    </v-col>
                </v-row>

            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'"
                    :loading="form.busy">Guardar</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'"
                    :loading="form.busy">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="form.busy">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import SelectProcedimiento from '@moduleCommon/components/Select/SelectProcedimiento.vue'
export default {
    props: {
        readMode: { type: Boolean, default: false },
        IdTipoFinanciamiento: { type: Number },
        IdPuntoCarga: { type: Number },
        IdCuenta: { type: Number },
        IdPaciente: { type: Number },
        diagnosticos: { type: Array, default: () => [] },
    },
    components: {
        SelectProcedimiento,
    },

    data() {
        return {
            icon: 'mdi-file',
            title: 'SOLICITUD DE PROCEDIMIENTO',
            dialog: false,
            apiResource: '/common/solicitudes-procedimientos-cab',

            form: new Form({
                Fecha: null,
                IdCuenta: null,
                IdEstado: 1, // REGISTRADO
                IdEvolucion: null, // REGISTRADO
                Indicaciones: null,

                Detalles: [],
            }),

            index: null,
            action: null,

            procHeaders: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Procedimiento', value: 'Nombre' },
                { text: 'Cant', value: 'Cantidad' },
                { text: 'Diagnostico', value: 'IdDiagnostico', width: '5rem' },
                { text: '', value: 'action' },
            ],
            expanded: [],
            singleExpand: false,
        }
    },

    methods: {
        onAddProcedimiento(item) {
            console.log('onAddProcedimiento', item)
            const foundItem = this.form.Detalles.find(x => x.IdProducto == item.IdProducto)
            if (foundItem) {
                this.$toast('warning', 'El procedimiento ya fue agregado')
                return
            }
            this.form.Detalles.push({
                IdCuenta: this.IdCuenta,
                IdProducto: item.IdProducto,
                Codigo: item.Codigo,
                Nombre: item.Nombre,
                Cantidad: 1,
                Observacion: null,
                IdDiagnostico: null,
            })
        },

        onRemoveProcedimiento(item, index) {
            this.form.Detalles.splice(index, 1)
        },

        async open({ action = 'create', item = null, index = null }) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if (action === 'create') {
                this.form.IdAtencion = item.IdAtencion
                this.form.IdServicio = item.IdServicio
                this.form.IdMedico = item.IdMedico
                this.form.IdCuenta = item.IdCuenta
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            } else {
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }

            if (!this.loadedMeta) {
                // await this.getMeta()
            }
        },

        close() {
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        // async getMeta() {
        //     try {
        //         this.form.busy = true
        //         const params = {
        //             service: 'getMetaOrdenTerapiaForm',
        //         }
        //         const { data } = await axios.get(`/rehabilitacion/common`, { params })
        //         this.meta = data
        //         this.loadedMeta = true
        //     } catch (error) {
        //         console.error(error.message)
        //         this.$toast('error', 'Error al obtener los datos meta')
        //     } finally {
        //         this.form.busy = false
        //     }
        // },

        async onSubmit() {
            try {
                this.form.clear()

                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdOrdenTerapia}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Terapia registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Terapia actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Terapia eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
                this.$emit('submited', { item: data.data })
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            }
        },
    }
}
</script>

<style scoped>
.text-center>>>input {
    text-align: center
}

.custom-table>>>.v-data-table__expanded__content {
    box-shadow: none !important;
}

.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>

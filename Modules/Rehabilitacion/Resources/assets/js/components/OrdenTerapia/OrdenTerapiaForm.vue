<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} 
                <!-- - {{ IdTipoFinanciamiento }} -->
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- <v-col cols="12" sm="12" md="6">
                        <v-row> -->
                            <!-- Fecha -->
                            <v-col cols="12" sm="6" md="6">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="Fecha"
                                    v-model="form.Fecha"
                                    hide-details="auto"
                                    :error="form.errors.has('Fecha')"
                                    :error-messages="form.errors.get('Fecha')"
                                    readonly
                                ></v-text-field>
                            </v-col>
                            <!-- IdTerapia -->
                            <v-col cols="12" sm="6" md="6">
                                <v-select dense outlined
                                    :items="meta.terapias"
                                    item-value="IdTerapia"
                                    item-text="Descripcion"
                                    label="Terapia"
                                    v-model="form.IdTerapia"
                                    hide-details="auto"
                                    :error="form.errors.has('IdTerapia')"
                                    :error-messages="form.errors.get('IdTerapia')"
                                    :readonly="form.Procedimientos.length>0"
                                    :loading="loadingMeta"
                                    :clearable="action =='create'"
                                ></v-select>
                            </v-col>
                            <!-- Frecuencia -->
                            <v-col cols="6" md="6">
                                <v-text-field dense outlined
                                    label="Frecuencia"
                                    v-model="form.Frecuencia"
                                    hide-details="auto"
                                    :error="form.errors.has('Frecuencia')"
                                    :error-messages="form.errors.get('Frecuencia')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-text-field>
                            </v-col>
                            <!-- Cantidad -->
                            <v-col cols="6" md="6">
                                <v-text-field dense outlined
                                    label="Número de sesiones"
                                    v-model="form.Cantidad"
                                    hide-details="auto"
                                    :error="form.errors.has('Cantidad')"
                                    :error-messages="form.errors.get('Cantidad')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-text-field>
                            </v-col>
                            <!-- Indicaciones -->
                            <v-col cols="12" md="12">
                                <v-textarea dense outlined rows="2" auto-grow
                                    label="Indicaciones"
                                    v-model="form.Indicaciones"
                                    hide-details="auto"
                                    :error="form.errors.has('Indicaciones')"
                                    :error-messages="form.errors.get('Indicaciones')"
                                    :readonly="readonly"
                                    :clearable="clearable"
                                ></v-textarea>
                            </v-col>
                        <!-- </v-row>
                    </v-col>
                    <v-col cols="12" sm="12" md="6">
                        <v-row> -->
                            <!-- Procedimientos -->
                            <v-col cols="12">
                                <v-data-table dense
                                    :headers="procHeaders"
                                    :items="form.Procedimientos"
                                    :single-expand="singleExpand"
                                    :expanded.sync="expanded"
                                    item-key="IdProcedimiento"
                                    show-expand
                                    class="elevation-1 custom-table"
                                    disable-filtering
                                    disable-pagination
                                    disable-sort
                                    hide-default-footer
                                >
                                    <template v-slot:top>
                                        <v-toolbar flat v-if="!readonly">
                                            <v-autocomplete dense outlined rounded
                                                :items="meta.procedimientos.filter(x => x.IdTerapia==form.IdTerapia)"
                                                item-value="IdProcedimiento"
                                                :item-text="item => `[${item.Codigo}] - ${item.Descripcion}`"
                                                label="Buscar procedimientos"
                                                hide-details="auto"
                                                return-object
                                                @change="onAddProcedimiento"
                                                ref="BuscarProcedimiento"
                                                :readonly="readonly"
                                                :clearable="clearable"
                                            >
                                            <!-- Slot para personalizar los ítems del dropdown -->
                                            <template v-slot:item="data">
                                                <v-list-item-content>
                                                    <v-list-item-title>
                                                        {{ truncateText(`[${data.item.Codigo}] - ${data.item.Descripcion}`, 145) }}
                                                    </v-list-item-title>
                                                </v-list-item-content>
                                            </template>
                                            </v-autocomplete>
                                        </v-toolbar>
                                        <!-- cambiar el menuprops por un truncate text para que se acomple al tamaño de pantalla -->
                                    </template>
                                    <template v-slot:expanded-item="{ headers, item }">
                                        <td :colspan="headers.length" class="px-1">
                                            <v-textarea dense rows="2"
                                                label="Indicaciones"
                                                v-model="item.Indicaciones"
                                                hide-details="auto"
                                                :readonly="readonly"
                                                :clearable="clearable"
                                            ></v-textarea>
                                        </td>
                                    </template>
                                    <template v-slot:[`item.action`]="{ item, index }" >
                                        <v-btn small icon @click="onRemoveProcedimiento(item, index)" :disabled="readonly">
                                            <v-icon small color="error">mdi-delete</v-icon>
                                        </v-btn>
                                    </template>
                                </v-data-table>
                            </v-col>
                        <!-- </v-row>
                    </v-col> -->
                </v-row>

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
                    v-if="action=='delete'"
                    :loading="saving"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    props: {
        readMode: { type: Boolean, default: false },
        Diagnosticos: { type: Array, default: () => [] },
        IdTipoFinanciamiento: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-gymnastics',
            title: 'ORDEN DE TERAPIA',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/rehabilitacion/ordenes-terapias',

            form: new Form({
                IdOrdenTerapia: null,
                Estado: 1, // REGISTRADO
                IdAtencion: null,
                IdServicio: null,
                IdMedico: null,
                Fecha: null,
                Indicaciones: null,

                IdTerapia: null,
                Cantidad: null,
                Frecuencia: null,

                Procedimientos: [],
            }),

            index: null,
            action: null,

            meta: {
                terapias: [],
                procedimientos: [],
            },
            loadingMeta: false,
            loadedMeda: false,

            procHeaders: [
                { text: 'Código', value: 'Codigo', align: 'center' },
                { text: 'Procedimiento', value: 'Descripcion' },
                { text: 'Precio', value: 'Precio', align: 'center' },
                { text: 'Acciones', value: 'action', align: 'center' },
            ],
            expanded: [],
            singleExpand: false,
        }
    },

    mounted() {
        // this.open({
        //     action: 'create',
        //     item: {
        //         IdAtencion: 460407,
        //         IdEmpleado: 4792,
        //         SecuenciaEstancia: 2,
        //     },
        //     index: 0,
        // })
    },
    computed: {
        readonly() {
            return ['show', 'delete'].includes(this.action)
        },
        clearable() {
            return ['create', 'edit'].includes(this.action)
        },
    },

    methods: {
        truncateText(text, maxLength) {
            if (!text) return '';
            if (text.length <= maxLength) return text;
            
            const truncated = text.substr(0, maxLength);
            const lastSpace = truncated.lastIndexOf(' ');
            
            return lastSpace > 0 
                ? truncated.substr(0, lastSpace) + '...' 
                : truncated + '...';
        },
        onAddProcedimiento(item){
            const foundItem = this.form.Procedimientos.find(x => x.IdProcedimiento==item.IdProcedimiento)
            if(foundItem){
                this.$toast('warning', 'El procedimiento ya fue agregado')
                this.$refs.BuscarProcedimiento.reset()
                return
            }
            this.form.Procedimientos.push({
                IdProcedimiento: item.IdProcedimiento,
                Codigo: item.Codigo,
                Descripcion: item.Descripcion,
                Indicaciones: null,
                Precio: item.Precio
            })
            this.$refs.BuscarProcedimiento.reset()
        },

        onRemoveProcedimiento(item, index){
            this.form.Procedimientos.splice(index, 1)
        },

        async open({action='create', item=null, index=null}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.IdServicio = item.IdServicio
                this.form.IdMedico = item.IdMedico
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
            }

            if(!this.loadedMeta){
                await this.getMeta(this.IdTipoFinanciamiento)
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaOrdenTerapiaForm',
                    idTipoFinanciamiento: this.IdTipoFinanciamiento 
                }
                const {data} = await axios.get(`/rehabilitacion/common`, {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdOrdenTerapia}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Terapia registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Terapia actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Terapia eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.$emit('submited', { item: data.data })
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
    .text-center >>> input {
        text-align: center
    }

    .custom-table >>> .v-data-table__expanded__content {
        box-shadow: none !important;
    }
</style>

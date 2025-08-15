<template>
    <v-dialog v-model="dialog" width="1000" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }} - {{ _puntoCarga.Descripcion }}

                <BuscadorServMed class="ml-3" style="margin-top: -4px;"
                    :TienePaquetes="_puntoCarga.TienePaquetes||false"
                    :IdPuntoCarga="form.IdPuntoCarga"
                    :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                    @click:row="handleBuscar"
                    v-if="!readonly"
                />

                <SelectorPaqueteFarmacia class="ml-3" style="margin-top: -4px;"
                    ref="SelectorPaqueteFarmacia"
                    :IdPuntoCarga="this.form.IdPuntoCarga"
                    :IdFarmacia="null"
                    :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                    :diagnosticos="diagnosticos"
                    @click:select="handleSelectPack"
                    v-if="!readonly"
                />

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12">
                        <v-data-table dense
                            :headers="headers"
                            :items="form.Detalles"
                            hide-default-footer
                            disable-filtering
                            disable-pagination
                            disable-sort
                            class="elevation-2 rounded"
                        >
                            <!-- IdDiagnostico -->
                            <template v-slot:[`item.IdDiagnostico`]="{ item, index }" >
                                <select
                                    v-model="item.IdDiagnostico"
                                    :class="{
                                        'input-cell': true,
                                        'input-invalid': form.errors.has(`Detalles.${index}.IdDiagnostico`)
                                    }"
                                    :title="form.errors.get(`Detalles.${index}.IdDiagnostico`) || '' "
                                    :disabled="readonly"
                                >
                                    <option :value="null">Select</option>
                                    <option
                                        v-for="(x, key) in diagnosticos"
                                        :key="key"
                                        :value="x.IdDiagnostico"
                                        v-html="x.Codigo"
                                        :title="x.Diagnostico"
                                    ></option>
                                </select>
                            </template>

                            <!-- Cantidad -->
                            <template v-slot:[`item.Cantidad`]="{ item, index }">
                                <input type="number"
                                    min="1"
                                    v-model="item.Cantidad"
                                    :class="{
                                        'input-cell': true,
                                        'input-invalid': form.errors.has(`Detalles.${index}.Cantidad`)
                                    }"
                                    :title="form.errors.get(`Detalles.${index}.Cantidad`) || '' "
                                    :disabled="readonly"
                                >
                            </template>

                            <!-- Observaciones -->
                            <template v-slot:[`item.Observaciones`]="{ item, index }">
                                <textarea rows="1"
                                    v-model="item.Observaciones"
                                    :class="{
                                        'input-cell': true,
                                        'input-invalid': form.errors.has(`Detalles.${index}.Observaciones`)
                                    }"
                                    placeholder="..."
                                    :disabled="readonly"
                                />
                            </template>

                            <!-- Actions -->
                            <template v-slot:[`item.actions`]="{ item, index }" >
                                <v-btn @click="removeItem(item, index )" icon small tabindex="-1" :disabled="readonly">
                                    <v-icon color="error" small>mdi-delete</v-icon>
                                </v-btn>

                                <v-btn icon small tabindex="-1" v-if="[2, 3].includes(form.IdEstado)" title="Resultado" @click="openResultado(item)">
                                    <v-icon small>mdi-folder-text-outline</v-icon>
                                </v-btn>

                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn
                    @click="generateTicket()"
                    v-if="form.IdReceta"
                    dark color="info"
                >
                    <v-icon left>mdi-printer</v-icon>
                    Ticket
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

                <v-btn color="success"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='edit'"
                >Actualizar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='delete'"
                >Eliminar</v-btn>
            </v-card-actions>

            <DialogSync ref="prompt" width="500">
                <template slot-scope="{ value }">
                    <v-select color
                        v-model="value.diagnostico"
                        :items="diagnosticos.map(x => ({ ...x, text: `${x.Codigo} - ${x.Diagnostico}`, value: x.IdDiagnostico }))"
                        label="Seleccione un diagnostico"
                        return-object
                    ></v-select>
                </template>
            </DialogSync>

            <ResultadoImagenologia ref="ResultadoImagenologia" />
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

import SelectorPaqueteFarmacia from '@moduleCommon/components/Common/SelectorPaqueteFarmacia.vue'

export default {
    props: {
        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdServicio: { type: Number, default: null },
        IdOrden: { type: Number },
    },

    components: {
        SelectorPaqueteFarmacia,
    },

    data() {
        return {
            icon: 'mdi-ab-testing',
            title: 'SOLICITUD',
            apiResource: '/common/receta-servs',
            dialog: false,
            saving: false,
            loading: false,

            form: new Form({
                IdReceta: null,
                Fecha: null,
                IdPuntoCarga: null,
                IdServicio: null,
                IdMedico: null,
                IdEstado: 1,
                Detalles: [],
                IdCuenta: null,
                IdAtencion: null,
                SecuenciaEstancia: null,
                IdEvolucion: null,
                PuntoCarga: null,
                IdOrdenProcedimiento: null,
            }),

            index: null,
            action: null,

            headers: [
                { value: 'Nombre', text: 'NOMBRE' },
                { value: 'IdDiagnostico', text: 'DX', width: '100', align: 'center' },
                { value: 'Cantidad', text: 'CANTIDAD', width: '80', align: 'center' },
                { value: 'Observaciones', text: 'OBSERVACIONES', width: '200', align: 'center' },
                { value: 'actions', text: 'ACCIONES', width: '50', align: 'center' },
            ],

            meta: {
                vias: [],
                dosis: [],
                puntosConPaquetes: [],
                farmacias: [],
            },
            metaLoaded: false,
            loadingMeta: false,
        }
    },

    computed: {
        ...mapState({
            puntosOrdenesMedicas: (state) => state.repo.maestras.puntosOrdenesMedicas,
        }),

        _puntoCarga() {
            return this.puntosOrdenesMedicas.find(x => x.IdPuntoCarga == this.form.IdPuntoCarga) || {}
        },

        readonly(){
            return ['delete', 'show'].includes(this.action)
        },
    },

    methods: {
        handleSelectPack({paquete, diagnostico}){

            this.$refs.SelectorPaqueteFarmacia.close()

            paquete.Detalles.forEach(detalle => {
                // console.log(detalle)
                const item = {
                    IdItem: detalle.IdProducto,
                    Cantidad: detalle.Cantidad,
                    Precio: detalle.Precio,
                    IdEstadoDetalle: 1, // Recetado
                    Observaciones: null,
                    IdDiagnostico: diagnostico?.IdDiagnostico || null,
                    Nombre: detalle.Nombre,
                }

                let findItem = this.form.Detalles.find(x => x.IdItem == item.IdItem && x.IdDiagnostico == item.IdDiagnostico)

                if(findItem) {
                    findItem.Cantidad += item.Cantidad
                }else {
                    this.form.Detalles.push(item)
                }
            })
        },

        openResultado(item) {
            console.log('openResultado', item)
            this.$refs.ResultadoImagenologia.open(this.form.IdReceta, item.IdItem)
        },

        /*generateTicket(item) {
            const url = `/emergencia/solicitud-procedimientos/ticket?IdCuenta=${this.IdCuenta}`
            window.open(url, '_blank')
        },*/

        generateTicket(item) {
            window.open(`/common/receta-servs/${this.form.IdReceta}/ticket`,'_blank');
        },

        async handleBuscar({item, isPack}) {
            if(isPack) {

                let noAdded = [], added = []
                const pack = item

                let IdDiagnostico = null

                if(this.diagnosticos.length==1) {
                    IdDiagnostico = this.diagnosticos[0].IdDiagnostico
                }

                if(this.diagnosticos.length > 1) {
                    const response = await this.$refs.prompt.open();
                    if(response && response.diagnostico) {
                        IdDiagnostico = response.diagnostico.IdDiagnostico
                    }else{
                        return
                    }
                }


                pack.Detalles.forEach(detalle => {
                    const foundItem = this.form.Detalles.find(x => x.IdItem == detalle.Producto.IdProducto)
                    if(foundItem){
                        noAdded.push(detalle.Producto.Nombre)
                    }else{
                        this.addItem(
                            detalle.Producto.IdProducto,
                            detalle.Producto.Nombre,
                            detalle.Producto.Precio,
                            parseInt(detalle.Cantidad),
                            IdDiagnostico
                        )
                        added.push(detalle.Producto.Nombre)
                    }
                })

                if(added.length > 0)  this.$toast('info', `Items agregados: <br>- ${added.join('<br>- ')}`)

                if(noAdded.length > 0)  this.$toast('warning', `Items ya existen: <br>- ${noAdded.join('<br>- ')}`)

            }else {
                const foundItem = this.form.Detalles.find(x => x.IdItem == item.IdProducto)
                if(foundItem){
                    this.$toast('warning', `El item ${item.Nombre} ya fue agregado`, {position: 'toast-top-center'})
                }else{
                    const IdDiagnostico = this.diagnosticos.length==1 ? this.diagnosticos[0].IdDiagnostico : null
                    this.addItem(
                        item.IdProducto,
                        item.Codigo+' - '+item.Nombre,
                        item.Precio,
                        1,
                        IdDiagnostico
                    )
                    this.$toast('info', `Item ${item.Nombre} agregado!`)

                }
            }
        },

        addItem(IdProducto, Nombre, Precio, Cantidad, IdDiagnostico=null){
            const item = {
                IdItem: IdProducto,
                Cantidad: Cantidad,
                Precio: Precio,
                IdEstadoDetalle: 1, // Recetado
                Observaciones: null,
                IdDiagnostico: IdDiagnostico,
                Nombre: Nombre,
            }
            this.form.Detalles.push(item)
        },

        removeItem(item, index) {
            this.form.Detalles.splice(index, 1)
        },

        openForm({action, item, index}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index
            this.form.fill(item)
            if(!this.loadedMeta){
                this.getMeta()
            }
        },

        closeForm(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.index = null
        },

        async onSubmit() {
            if( this.action=='delete' && !confirm("¿Desea eliminar el registro?")) { return }

            try {
                this.saving = true
                this.form.clear()
                this.form.IdOrdenProcedimiento = this.IdOrden
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReceta}`
                const {data} = await this.form.submit(method, url)

                if( this.action== 'create'){
                    this.$toast('success', 'Solicitud Registrada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Solicitud Actualizada!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Solicitud Eliminada!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFormRecetas',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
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

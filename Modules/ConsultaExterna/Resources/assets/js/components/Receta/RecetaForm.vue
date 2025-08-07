<template>
    <v-dialog v-model="dialog" width="1000" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}

                <BuscadorServMed class="ml-3" style="margin-top: -4px;"
                    :TienePaquetes="true"
                    :IdFarmacia="IdFarmacia"
                    :IdServicio="IdServicio"
                    :IdPuntoCarga="this.form.IdPuntoCarga"
                    :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                    @click:row="handleBuscar"
                    title="Farmacia"
                    v-if="!readonly && !form.EsRecetaEspecial"
                    ref="BuscadorServMed"
                />

                <SelectorPaqueteFarmacia class="ml-3" style="margin-top: -4px;"
                    ref="SelectorPaqueteFarmacia"
                    :IdPuntoCarga="5"
                    :IdFarmacia="8"
                    :IdServicio="IdServicio"
                    :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento"
                    :diagnosticos="diagnosticos"
                    @click:select="handleSelectPack"
                    v-if="!readonly && !form.EsRecetaEspecial"
                />

                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <!-- Productos -->
                    <v-col cols="12">
                        <table class="table table-bordered table-sm" style="margin-bottom: 0px;">
                            <thead style="background-color: #115884; color: white !important;">
                                <tr class="text-center">
                                    <th width="50">DX</th>
                                    <th>MEDICAMENTOS</th>
                                    <th width="100">VIA</th>
                                    <th>DOSIS</th>
                                    <th width="80">UM</th>
                                    <th>FRECUENCIA</th>
                                    <th>DURACION</th>
                                    <th width="50">CANT</th>
                                    <th>HAY</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody style="background-color: #f3faff;">
                                <tr v-for="(item, index) in form.Detalles.filter(x => x.TipoProducto==0)" :key="`med-${index}`" :style="item.EsControlado ? 'background-color: #faebd7;' : ''">
                                    <!-- DIAGNOSTICO -->
                                    <td>
                                        <select
                                            v-model="item.IdDiagnostico"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.IdDiagnostico`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.IdDiagnostico`) || '' "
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
                                    </td>

                                    <!-- NOMBRE -->
                                    <td>
                                        {{item.Nombre}}
                                    </td>

                                    <!-- VIA -->
                                    <td>
                                        <select
                                            v-model="item.IdVia"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.IdVia`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.IdVia`) || '' "
                                            :disabled="readonly"
                                        >
                                            <option :value="null">Select</option>
                                            <option
                                                v-for="(x, key) in meta.vias"
                                                :key="key"
                                                :value="x.value"
                                                v-html="x.text"
                                            ></option>
                                        </select>
                                    </td>
                                    <!-- DOSIS UNITARIA -->
                                    <td>
                                        <input type="number"
                                            v-model="item.DosisUnitaria"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.DosisUnitaria`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.DosisUnitaria`) || '' "
                                            :disabled="readonly"
                                        >
                                    </td>
                                    <!-- UNIDAD MEDIDA -->
                                    <td>
                                        <select
                                                v-model="item.UnidadMedida"
                                                :class="{
                                                    'input-cell': true,
                                                    'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.UnidadMedida`)
                                                }"
                                                @change="changeUnidadMedida($event, item)"
                                                :disabled="readonly"
                                            >
                                                <option
                                                    v-for="(x, key) in meta.unidadMedidas"
                                                    :key="key"
                                                    :value="x.abrev"
                                                    v-html="x.text"
                                                ></option>
                                        </select>
                                        <!--input
                                            v-model="item.UnidadMedida"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.UnidadMedida`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.UnidadMedida`) || '' "
                                            :disabled="readonly"
                                        -->
                                    </td>
                                    <!-- FRECUENCIA -->
                                    <td>
                                        <select
                                                v-model="item.IdFrecuencia"
                                                :class="{
                                                    'input-cell': true,
                                                    'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.IdFrecuencia`)
                                                }"
                                                @change="changeFrecuencia(item)"
                                                :disabled="readonly"
                                            >
                                                <option
                                                    v-for="(x, key) in meta.frecuencias"
                                                    :key="key"
                                                    :value="x.IdFrecuencia"
                                                    v-html="x.Descripcion"
                                                ></option>
                                            </select>

                                            <input v-if="item.IdFrecuencia==1"
                                                v-model="item.Observaciones"
                                                :class="{
                                                    'input-cell': true,
                                                    'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.Observaciones`)
                                                }"
                                                :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.Observaciones`) || '' "
                                            >
                                    </td>
                                    <!-- DURACION -->
                                    <td>
                                        <input
                                            v-model="item.DuracionTratamiento"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.DuracionTratamiento`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.DuracionTratamiento`) || '' "
                                            :disabled="readonly"
                                        >
                                    </td>
                                    <!-- CANTIDAD -->
                                    <td>
                                        <input type="number"
                                            v-model="item.Cantidad"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.Cantidad`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.Cantidad`) || '' "
                                            :disabled="readonly"
                                        >
                                    </td>
                                    <!-- HAY -->
                                    <td class="text-center">
                                        <input type="checkbox" v-model="item.Hay" tabindex="-1" :disabled="readonly">
                                    </td>
                                    <!-- actions -->
                                    <td class="text-center">
                                        <v-btn @click="removeItem(item)" icon class="mt-n1" x-small tabindex="-1" :disabled="readonly || form.EsRecetaEspecial">
                                            <v-icon color="error" small>mdi-delete</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                            </tbody>
                            <!-- INSUMOS -->
                            <thead style="background-color: #115884; color: white !important;">
                                <tr class="text-center">
                                    <th>DX</th>
                                    <th colspan="6">INSUMOS</th>
                                    <th>CANT</th>
                                    <th>HAY</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody style="background-color: #f3faff;">
                                <tr v-for="(item, key) in form.Detalles.filter(x => x.TipoProducto==1)" :key="`med-${key}`">
                                    <!-- DIAGNOSTICO -->
                                    <td>
                                        <select
                                            v-model="item.IdDiagnostico"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.IdDiagnostico`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.IdDiagnostico`) || '' "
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
                                    </td>

                                    <!-- NOMBRE -->
                                    <td colspan="6">{{item.Nombre}}</td>

                                    <!-- CANTIDAD -->
                                    <td>
                                        <input type="number"
                                            v-model="item.Cantidad"
                                            :class="{
                                                'input-cell': true,
                                                'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.Cantidad`)
                                            }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.Cantidad`) || '' "
                                            :disabled="readonly"
                                        >
                                    </td>

                                    <!-- HAY -->
                                    <td class="text-center">
                                        <input type="checkbox" v-model="item.Hay" tabindex="-1" :disabled="readonly">
                                    </td>
                                    <!-- actions -->
                                    <td class="text-center">
                                        <v-btn @click="removeItem(item)" icon class="mt-n1" x-small tabindex="-1" :disabled="readonly || form.EsRecetaEspecial">
                                            <v-icon color="error" small>mdi-delete</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                        <error-message :message="form.errors.get('Detalles')" class="ml-3"></error-message>
                    </v-col>
                    <!-- IdMedico -->
                    <v-col cols="12">
                        <v-autocomplete dense outlined
                            :items="medicos"
                            :label="`Prescriptor ${this.form.IdMedico}`"
                            v-model="form.IdMedico"
                            hide-details="auto"
                            :error="form.errors.has('IdMedico')"
                            :error-messages="form.errors.get('IdMedico')"
                            :readonly="readonly"
                            :disabled="!enablePrescriptor"
                        ></v-autocomplete>
                    </v-col>
                    <!-- Inidicaciones no farmacologicas -->
                    <!-- <v-col cols="12">
                        <v-textarea dense outlined
                            rows="2"
                            label="Inidicaciones no farmacológicas"
                            v-model="form.InicacionesNoFarm"
                            hide-details="auto"
                            :error="form.errors.has('InicacionesNoFarm')"
                            :error-messages="form.errors.get('InicacionesNoFarm')"
                            :readonly="readonly"
                        ></v-textarea>
                    </v-col> -->
                    <v-col cols="12">
                        <v-alert dense outlined 
                            type="error"
                            class="m-0" 
                            v-if="this.form.errors.has('message')" 
                            icon="mdi-alert">
                            {{ this.form.errors.get('message') }}
                        </v-alert>
                    </v-col>
                    
                </v-row>
            </v-card-text>
            <v-card-actions>
                <!-- <v-btn
                    @click="$emit('generaTicket', form.data())"
                    v-if="form.IdReceta"
                    text
                    color="info"
                >
                    <v-icon left>mdi-receipt</v-icon>
                    Ticket
                </v-btn> -->
                <v-btn
                    @click="$emit('generaPrescripcion', form.data())"
                    v-if="form.IdReceta"
                    dark
                    color="info"
                >
                    <v-icon left>mdi-book-open</v-icon>
                    Prescripción
                </v-btn>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="validar()"
                    :loading="saving"
                    v-if="action=='create'"
                >Crear</v-btn>

                <v-btn color="success"
                    @click="validar()"
                    :loading="saving"
                    v-if="action=='edit'"
                >Actualizar</v-btn>

                <v-btn color="error"
                    @click="onSubmit()"
                    :loading="saving"
                    v-if="action=='delete'"
                >Eliminar</v-btn>

                <v-btn color="error"
                    @click="anular()"
                    :loading="saving"
                    v-if="action=='anular'"
                >Anular</v-btn>
            </v-card-actions>
        </v-card>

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
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

import SelectorPaqueteFarmacia from '@moduleCommon/components/Common/SelectorPaqueteFarmacia.vue'

export default {
    props: {
        atencion: { type: Object, default: () => {} },
        diagnosticos: { type: Array, default: () => [] },
        IdFarmacia: { type: Number },
        IdServicio: { type: Number },
        enablePrescriptor: { type: Boolean, default: false },
    },

    components: {
        SelectorPaqueteFarmacia,
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'RECETA - DETALLE',
            apiResource: '/common/receta-farms',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            form: new Form({
                IdReceta: null,
                Fecha: null,
                IdPuntoCarga: null,
                IdServicio: null,
                IdMedico: null,
                IdEstado: 1,
                IdCuenta: null,
                IdAtencion: null,
                SecuenciaEstancia: null,
                IdEvolucion: null,
                PuntoCarga: null,
                Detalles: [],
                EsRecetaEspecial: false,
                IdTipoRecetaAtencion: null,
            }),

            index: null,
            action: null,

            headers: [
                { text: 'NOMBRE', value: 'Nombre', },
                { text: 'DX', value: 'IdDiagnostico', width: '100', align: 'center' },
                { text: 'HAY', value: 'Hay', width: '30', align: 'center' }, //Hay haySaldo
                { text: 'VIA', value: 'IdVia', width: '130', align: 'center'  },
                // { value: 'IdDosis', text: 'DOSIS', width: '80', align: 'center'  },
                { text: 'DOSIS(U)', value: 'DosisUnitaria', width: '80', align: 'center'  },
                { text: 'UM', value: 'UnidadMedida', width: '80', align: 'center'  },
                { text: 'FRECUENCIA', value: 'IdFrecuencia', width: '200', align: 'center' },
                { text: 'CANT', value: 'Cantidad', width: '80', align: 'center' },
                { text: 'DURACION', value: 'DuracionTratamiento', width: '80', align: 'center' },
                { text: '', value: 'actions', width: '50', align: 'center'  }
            ],

            meta: {
                vias: [],
                dosis: [],
                farmacias: [],
                frecuencias: [],
                unidadMedidas: [],
            },
            metaLoaded: false,
        }
    },

    computed: {
        ...mapState({
            puntosOrdenesMedicas: (state) => state.repo.maestras.puntosOrdenesMedicas,
            medicos: (state) => state.repo.maestras.medicos,
        }),

        _puntoCarga() {
            return this.puntosOrdenesMedicas.find(x => x.IdPuntoCarga == this.form.IdPuntoCarga) || {}
        },

        readonly(){
            return ['delete', 'show'].includes(this.action)
        },

        recetaControlada(){
            const items =  this.form.Detalles.filter(item => item.EsControlado)
            return items.length
        }
    },

    methods: {
        handleSelectPack({paquete, diagnostico}){

            this.$refs.SelectorPaqueteFarmacia.close()

            paquete.Detalles.forEach(detalle => {
                // console.log(detalle)

                const esInsumo = detalle.TipoProducto == '1'
                const item = {
                    IdItem: detalle.IdProducto,
                    Cantidad: detalle.Cantidad,
                    Precio: detalle.Precio,
                    IdEstadoDetalle: 1, // Recetado
                    IdDiagnostico: diagnostico?.IdDiagnostico || null,
                    Nombre: detalle.Nombre,
                    IdDosis: 0, // deprecated
                    IdVia: 0,
                    Hay: detalle.SaldoFarm > 0,

                    IdFrecuencia: esInsumo? 1: null,
                    Observaciones: null,

                    DosisUnitaria: null,
                    UnidadMedida: null,
                    DuracionTratamiento: null,
                    TipoProducto: detalle.TipoProducto,
                    EsControlado: detalle.EsControlado,
                }

                let findItem = this.form.Detalles.find(x => x.IdItem == item.IdItem && x.IdDiagnostico == item.IdDiagnostico)

                if(findItem) {
                    findItem.Cantidad += item.Cantidad
                }else {
                    this.form.Detalles.push(item)
                }
            })
        },

        realIndex(IdItem) {
            return this.form.Detalles.findIndex(x => x.IdItem == IdItem)
        },


        changeFrecuencia(item) {
            const frecuencia = this.meta.frecuencias.find(x => x.IdFrecuencia == item.IdFrecuencia)
            item.Observaciones = frecuencia.IdFrecuencia==1? null: frecuencia.Descripcion
            // this.calcularCantidad(item)
        },

        changeUnidadMedida(event, item) {
            const unidaMedida = this.meta.unidadMedidas.find(x => x.abrev == event.target.value)
            item.IdUnidadMedidaDosis = unidaMedida.value
        },

        calcularCantidad(item) {
            // const frecuencia = this.meta.frecuencias.find(x => x.IdFrecuencia == item.IdFrecuencia)
            // let dosis = parseInt(item.IdDosis)
            // if( isNaN(dosis)) dosis = 0
            // if(frecuencia && frecuencia.SeCalcula) {
            //     item.Cantidad = dosis * 24/parseInt(frecuencia.Factor)
            // }else {
            //     item.Cantidad = 0
            // }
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
                            detalle.Producto.Codigo+' - '+detalle.Producto.Nombre,
                            detalle.Producto.Precio,
                            parseInt(detalle.Cantidad),
                            IdDiagnostico,
                            null,
                            null,
                            null,
                            detalle.Producto.EsControlado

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
                        IdDiagnostico,
                        item.SaldoFarm,
                        7, // cada 24 horas
                        item.TipoProducto,
                        item.EsControlado,
                    )
                    this.$toast('info', `Item ${item.Nombre} agregado!`)

                    // this.$refs.BuscadorServMed.clearData()
                    this.$refs.BuscadorServMed.$refs.search.focus()
                }
            }
        },

        generateTicket(item) {
            const url = `/emergencia/solicitud-procedimientos/ticket?IdCuenta=${this.IdCuenta}`
            window.open(url, '_blank')
        },

        addItem(IdProducto, Nombre, Precio, Cantidad, IdDiagnostico=null, Saldo=0, IdFrecuencia=null, TipoProducto, EsControlado=false){

            const frecuencia = IdFrecuencia? this.meta.frecuencias.find(x => x.IdFrecuencia == IdFrecuencia): null

            const med = {
                IdItem: IdProducto,
                Cantidad: Cantidad,
                Precio: Precio,
                IdEstadoDetalle: 1, // Recetado
                IdDiagnostico: IdDiagnostico,
                Nombre: Nombre,
                IdDosis: 0, // deprecated
                IdVia: 0,
                Hay: Saldo>0,

                IdFrecuencia: IdFrecuencia,
                Observaciones: frecuencia? frecuencia.Descripcion: null,

                DosisUnitaria: null,
                UnidadMedida: null,
                DuracionTratamiento: null,
                TipoProducto: TipoProducto,
                EsControlado: EsControlado
            }
            this.form.Detalles.push(med)
        },

        removeItem(item) {
            const index = this.form.Detalles.findIndex(x => x.IdItem == item.IdItem)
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

        async validar(){
            if(!this.form.EsRecetaEspecial && this.recetaControlada > 0){
                const message = `La receta generará ${this.recetaControlada} receta${this.recetaControlada> 1 ? 's' : ''} especial${this.recetaControlada> 1 ? 'es' : ''}`
                this.$store.dispatch("DIALOG_CONFIRM", {
                    title: "Receta Especial",
                    message: message,
                    callback: () => {
                        this.onSubmit()
                    },
                });
                return
            }
            await this.onSubmit()
        },

        async onSubmit() {
            if( this.action=='delete' && !confirm("¿Desea eliminar el registro?")) { return }
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdReceta}`
                const {data} = await this.form.submit(method, url)
                // return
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

        async anular(){
            try {
                this.saving = true
                const { data } = await axios.put(`${this.apiResource}/${this.form.IdReceta}/anular`)
                this.$toast('info', 'Receta Anulada!')
                this.$emit('submited', {action: this.action, item: data.data, index: this.index })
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
                //console.log('meta::'+JSON.stringify(this.meta))
                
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

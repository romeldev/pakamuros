<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row class="mt-1">
                    <!-- formulario parte #1 -->
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- IdOrden -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    label="N° Orden"
                                    v-model="form.IdOrden"
                                    hide-details="auto"
                                    :error="form.errors.has('IdOrden')"
                                    :error-messages="form.errors.get('IdOrden')"
                                    disabled
                                ></v-text-field>
                            </v-col>
                            <!-- IdOrdenPago -->
                            <v-col cols="12" sm="6">
                                <v-text-field dense outlined
                                    label="N° Orden Pago"
                                    v-model="form.IdOrdenPago"
                                    hide-details="auto"
                                    :error="form.errors.has('IdOrdenPago')"
                                    :error-messages="form.errors.get('IdOrdenPago')"
                                    disabled
                                ></v-text-field>
                            </v-col>
                            <!-- TipoVenta -->
                            <v-col cols="12" sm="6">
                                <v-select dense outlined
                                    :items="['Venta Directa', 'PreVenta']"
                                    label="Tipo de venta"
                                    v-model="form.TipoVenta"
                                    hide-details="auto"
                                    :error="form.errors.has('TipoVenta')"
                                    :error-messages="form.errors.get('TipoVenta')"
                                    disabled
                                ></v-select>
                            </v-col>
                            <!-- PlanNoCubre -->
                            <v-col cols="12" sm="6">
                                <v-checkbox dense outlined
                                    label="Plan no cubre"
                                    v-model="form.PlanNoCubre"
                                    hide-details="auto"
                                    :error="form.errors.has('PlanNoCubre')"
                                    :error-messages="form.errors.get('PlanNoCubre')"
                                    @change="changePlanNoCubre"
                                    :disabled="cabeceraNoEditable"
                                ></v-checkbox>
                            </v-col>
                            <!-- Cuenta -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Cuenta"
                                    v-model="form.IdCuentaAtencion"
                                    hide-details="auto"
                                    :error="form.errors.has('IdCuentaAtencion')"
                                    :error-messages="form.errors.get('IdCuentaAtencion')"
                                    @keyup.enter="searchCuenta"
                                    :loading="buscandoCuenta"
                                    :disabled="cabeceraNoEditable"
                                ></v-text-field>
                            </v-col>
                            <!-- Paciente -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Paciente"
                                    :value="_InfoPaciente"
                                    hide-details="auto"
                                    disabled
                                ></v-text-field>
                            </v-col>

                            <!-- IdFuenteFinanciamiento -->
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="fuentesFinanciamiento"
                                    label="Fuente Financiamiento"
                                    v-model="form.IdFuenteFinanciamiento"
                                    hide-details="auto"
                                    :error="form.errors.has('IdFuenteFinanciamiento')"
                                    :error-messages="form.errors.get('IdFuenteFinanciamiento')"
                                    disabled
                                ></v-select>
                            </v-col>

                            <!-- F.Despacho -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="FechaDespacho"
                                    v-model="form.FechaDespacho"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaDespacho')"
                                    :error-messages="form.errors.get('FechaDespacho')"
                                    :disabled="cabeceraNoEditable"
                                ></v-text-field>
                            </v-col>
                        </v-row>
                    </v-col>
                    <!-- formulario parte #2 -->
                    <v-col cols="12" sm="6">
                        <v-row>
                            <!-- IdEstadoFacturacion -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Estado"
                                    :value="form.EstadoFacturacion"
                                    hide-details="auto"
                                    :error="form.errors.has('IdEstadoFacturacion')"
                                    :error-messages="form.errors.get('IdEstadoFacturacion')"
                                    disabled
                                ></v-text-field>
                            </v-col>
                            <!-- FechaHoraRealizaCpt -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    type="datetime-local"
                                    label="F.Realiza CPT"
                                    v-model="form.FechaHoraRealizaCpt"
                                    hide-details="auto"
                                    :error="form.errors.has('FechaHoraRealizaCpt')"
                                    :error-messages="form.errors.get('FechaHoraRealizaCpt')"
                                ></v-text-field>
                            </v-col>
                            <!-- IdPuntoCarga -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Punto de Carga"
                                    value="Consumo en el Servicio"
                                    hide-details="auto"
                                    :error="form.errors.has('IdPuntoCarga')"
                                    :error-messages="form.errors.get('IdPuntoCarga')"
                                    disabled
                                ></v-text-field>
                            </v-col>
                            <!-- Atencion -->
                            <v-col cols="12">
                                <v-text-field dense outlined
                                    label="Atencion"
                                    :value="_InfoAtencion"
                                    hide-details="auto"
                                    disabled
                                ></v-text-field>
                            </v-col>
                            <!-- Procedencia -->
                            <v-col cols="12">
                                <v-select dense outlined
                                    :items="servicios"
                                    item-value="IdServicio"
                                    item-text="DservicioHosp"
                                    label="Procedencia"
                                    v-model="form.IdServicioPaciente"
                                    hide-details="auto"
                                    :error="form.errors.has('IdServicioPaciente')"
                                    :error-messages="form.errors.get('IdServicioPaciente')"
                                    :disabled="cabeceraNoEditable"
                                ></v-select>
                            </v-col>
                        </v-row>
                    </v-col>
                    <!-- Detalles -->
                    <v-col cols="12">
                        <v-card outlined>
                            <v-card-text v-if="form.Atencion.IdAtencion && readonly==false">
                                <v-row>
                                    <v-col cols="12">
                                        <SelectServicio
                                            ref="SelectServicio"
                                            label="Producto"
                                            v-model="formItem.Producto"
                                            :error="formItem.errors.has('Producto')"
                                            :error-messages="formItem.errors.get('Producto')"
                                            return-object

                                            :IdPuntoCarga="_IdPuntoCargaServicio"
                                            :IdTipoFinanciamiento="form.IdTipoFinanciamiento"
                                        />
                                    </v-col>
                                    <v-col cols="12" sm="5">
                                        <v-select dense outlined
                                            :items="form.Atencion.Diagnosticos"
                                            item-value="IdDiagnostico"
                                            :item-text="(item) => item.Codigo + ' - ' + item.Descripcion"
                                            label="Diagnóstico"
                                            v-model="formItem.Diagnostico"
                                            hide-details="auto"
                                            :error="formItem.errors.has('Diagnostico')"
                                            :error-messages="formItem.errors.get('Diagnostico')"
                                            return-object
                                        ></v-select>
                                    </v-col>
                                    <v-col cols="12" sm="5">
                                        <v-text-field dense outlined
                                            type="number" min="1"
                                            label="Cantidad"
                                            v-model="formItem.Cantidad"
                                            hide-details="auto"
                                            :error="formItem.errors.has('Cantidad')"
                                            :error-messages="formItem.errors.get('Cantidad')"
                                        ></v-text-field>
                                    </v-col>
                                    <v-col cols="12" sm="2">
                                        <v-btn color="primary" text block @click="addItem()">
                                            <v-icon>mdi-plus</v-icon>
                                        </v-btn>
                                    </v-col>
                                </v-row>
                            </v-card-text>

                            <v-data-table
                                :headers="headers"
                                :items="form.Detalles"
                                disable-filtering
                                disable-pagination
                                disable-sort
                                hide-default-footer
                            >
                                <template v-slot:[`item.SubTotal`]="{ item }" >
                                    {{ parseFloat(item.Cantidad * item.Precio).toFixed(2) }}
                                </template>
                                <template v-slot:[`item.actions`]="{ item }" >
                                    <v-btn @click="removeItem(item)" icon small tabindex="-1" v-if="!readonly">
                                        <v-icon>mdi-close</v-icon>
                                    </v-btn>
                                </template>
                            </v-data-table>
                        </v-card>
                    </v-col>
                    <!-- <v-col cols="12">
                        <pre>{{form.data()}}</pre>
                    </v-col> -->
                </v-row>
            </v-card-text>
            <v-card-actions>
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
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
import SelectServicio from './SelectServicio.vue'
export default {
    components: {
        SelectServicio
    },

    data() {
        return {
            icon: 'mdi-cube-outline',
            title: 'CONSUMO EN EL SERVICIO',
            apiResource: '/facturacion/ordenes-servicio',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,

            formItem: new Form({
                Producto: null,
                Diagnostico: null,
                Cantidad: null,
            }),

            form: new Form({
                IdOrden: null,
                IdCuentaAtencion: null,
                IdPaciente: null,
                IdPuntoCarga: 1, // Consumo en el Servicio
                IdServicioPaciente: null,
                FechaHoraRealizaCpt: null,
                IdTipoFinanciamiento: null,
                IdFuenteFinanciamiento: null,
                FechaDespacho: null,
                FechaHoraRealizaCpt: null,

                IdOrdenPago: null,
                IdEstadoFacturacion: null,
                EstadoFacturacion: null,
                TipoVenta: null,
                PlanNoCubre: false,
                Detalles: [],

                Paciente: {
                    IdPaciente: null,
                    ApellidosNombres: null,
                    NroHistoria: null,
                },

                Atencion: {
                    IdAtencion: null,
                    IdCuenta: null,
                    IdServicioActual: null,
                    IdTipoFinanciamiento: null,
                    IdFuenteFinanciamiento: null,
                    FechaIngreso: null,
                    Estado: null,
                    TipoServicio: null,
                    Diagnosticos: []
                },
            }),

            action: null,

            headers: [
                { text: 'Codigo', value: 'Codigo', },
                { text: 'Descripcion', value: 'Descripcion', },
                { text: 'DX', value: 'CodigoDx', width: '100', align: 'center' },
                { text: 'Cantidad', value: 'Cantidad', width: '100', align: 'center' },
                { text: 'P.U.(S/.)', value: 'Precio', width: '100', align: 'center' },
                { text: 'SubTotal', value: 'SubTotal', width: '100', align: 'center' },
                { text: '', value: 'actions', width: '50', align: 'center' }
            ],

            meta: {
                vias: [],
                dosis: [],
                farmacias: [],
                frecuencias: [],
            },
            metaLoaded: false,
            buscandoCuenta: false,

            atencion: null,
            servicios: [],
        }
    },

    mounted() {
        // this.open({'action': 'create'})
    },

    computed: {
        readonly(){
            return ['delete', 'show'].includes(this.action)
        },

        cabeceraNoEditable() {
            return this.action!=='create'
        },

        ...mapState({
            fuentesFinanciamiento: state => state.repo.maestras.fuentesFinanciamiento,
        }),

        _InfoPaciente() {
            if(this.form.Paciente.IdPaciente) {
                return `${this.form.Paciente.NroHistoria} - ${this.form.Paciente.ApellidosNombres}`
            } else {
                return ''
            }
        },

        _InfoAtencion() {
            if(this.form.Atencion.IdAtencion) {
                return `F.Ingr: ${this.$moment(this.form.Atencion.FechaIngreso).format('DD/MM/YYYY')} - ${this.form.Atencion.TipoServicio} - (${this.form.Atencion.Estado})`
            } else {
                return ''
            }
        },

        _IdPuntoCargaServicio(){
            const servicio = this.servicios.find(x => x.IdServicio == this.form.IdServicioPaciente)
            return servicio ? servicio.IdPuntoCarga : null
        }
    },

    methods: {
        changePlanNoCubre() {
            if(this.form.PlanNoCubre) {
                this.form.IdTipoFinanciamiento = 1 //Particular
                this.form.IdFuenteFinanciamiento = 1
            }else {
                if(this.form.Atencion.IdAtencion){
                    this.form.IdFuenteFinanciamiento = this.form.Atencion.IdFuenteFinanciamiento
                    this.form.IdTipoFinanciamiento = this.form.Atencion.IdTipoFinanciamiento
                }else {
                    this.form.IdFuenteFinanciamiento = null
                    this.form.IdTipoFinanciamiento = null
                }
            }
        },



        addItem(){
            if( !this.validateFormItem() ) return

            const item = this.formItem.data()

            this.form.Detalles.push({
                IdProducto: item.Producto.IdProducto,
                Cantidad: item.Cantidad,
                Precio: item.Producto.Precios[0].PrecioUnitario,
                LabConfHIS: '',
                GrupoHIS: 0,
                SubGrupoHIS: 0,
                IdReceta: null,
                IdDiagnostico: item.Diagnostico.IdDiagnostico,

                Codigo: item.Producto.Codigo,
                Descripcion: item.Producto.Nombre,
                CodigoDx: item.Diagnostico.Codigo,
                DescripcionDx: item.Diagnostico.Descripcion,
            })

            this.formItem.clear()
            this.formItem.reset()
            this.$refs.SelectServicio.initFocus()
        },

        removeItem(item) {
            const index = this.form.Detalles.findIndex(x => x.IdItem == item.IdItem)
            this.form.Detalles.splice(index, 1)
        },

        async open({action, item}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(action=='create'){
                this.form.IdCuentaAtencion = 543340
                this.form.IdPuntoCarga = 1
                this.form.TipoVenta = 'Venta Directa'
                this.form.IdEstadoFacturacion = 1 // 1: Atendido, 12: Registrado
                this.form.EstadoFacturacion = 'Registrado' // 1: Atendido, 12: Registrado
                this.form.FechaDespacho = this.$moment().format('YYYY-MM-DDTHH:mm')
                this.form.FechaHoraRealizaCpt = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                this.getItem(item.IdOrden)
            }

            // if(!this.loadedMeta) this.getMeta()
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.servicios = []
        },

        async onSubmit() {
            if( this.action=='delete' && !confirm("¿Desea eliminar el registro?")) { return }
            try {
                this.saving = true
                this.form.clear()
                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdOrden}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Consumo registrado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Consumo actualizado!')
                    this.$emit('submited', {action: this.action, item: data.data })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Consumo eliminado!')
                    this.$emit('submited', {action: this.action, item: this.form.data() })
                }
                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getItem(id) {
            try {
                this.loading = true
                const {data} = await this.form.get(`${this.apiResource}/${id}`)
                let item = data.data
                item.FechaDespacho = this.$moment(item.FechaDespacho).format('YYYY-MM-DDTHH:mm')
                item.FechaHoraRealizaCpt = this.$moment(item.FechaHoraRealizaCpt).format('YYYY-MM-DDTHH:mm')
                this.form.fill(item)

                this.servicios = item.Servicios
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar el recurso')
            } finally {
                this.loading = false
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
                console.error(error.message)
                this.$toast('error', 'Error al consultar el los datos meta')
            } finally {
                this.loadingMeta = false
            }
        },

        async searchCuenta(e) {
            const IdCuenta = e.target.value
            try {
                this.buscandoCuenta = true
                const params = {
                    IdCuenta,
                }
                const {data} = await this.form.get('/facturacion/ordenes-servicio/buscar/cuenta', {params})

                const atencion = data.data

                if(atencion){
                    this.atencion = atencion
                    this.form.IdCuentaAtencion = atencion.IdCuenta
                    this.form.IdPaciente = atencion.IdPaciente
                    this.form.IdFuenteFinanciamiento = atencion.IdFuenteFinanciamiento
                    this.form.IdTipoFinanciamiento = atencion.IdTipoFinanciamiento
                    this.form.IdServicioPaciente = atencion.IdServicioActual


                    this.form.Paciente = {
                        IdPaciente: atencion.Paciente.IdPaciente,
                        ApellidosNombres: atencion.Paciente.ApellidosNombres,
                        NroHistoria: atencion.Paciente.NroHistoria,
                    }

                    this.form.Atencion = {
                        IdAtencion: atencion.IdAtencion,
                        IdCuenta: atencion.IdCuenta,
                        IdServicioActual: atencion.IdServicioActual,
                        IdTipoFinanciamiento: atencion.IdTipoFinanciamiento,
                        IdFuenteFinanciamiento: atencion.IdFuenteFinanciamiento,
                        FechaIngreso: atencion.FechaIngreso,
                        Estado: atencion.Estado,
                        TipoServicio: atencion.TipoServicio,
                        Diagnosticos: atencion.Diagnosticos,
                    }

                    this.form.PlanNoCubre = false

                    this.servicios = atencion.Servicios
                }else {
                    this.$toast('warning', 'No se encontro ninguna cuenta con ese codigo')
                }

            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurio un error al buscara por cuenta')
            } finally {
                this.buscandoCuenta = false
            }
        },

        validateFormItem() {
            this.formItem.clear()
            if(!this.formItem.Producto) {
                this.formItem.errors.set('Producto', 'El campo es obligatorio')
            }else {
                // verificar que el producto no se haya agregado a la lista de detalles antes
                const detalle = this.form.Detalles.find(x => x.IdProducto == this.formItem.Producto.IdProducto)
                if(detalle) {
                    this.formItem.errors.set('Producto', 'El producto ya se encuentra en la lista')
                }
            }

            if(!this.formItem.Diagnostico) {
                this.formItem.errors.set('Diagnostico', 'El campo es obligatorio')
            }

            if(this.formItem.Cantidad==null || this.formItem.Cantidad=='') {
                this.formItem.errors.set('Cantidad', 'El campo es obligatorio')
            }else{
                // verificar que la cantidad sea un numero entero
                if(!Number.isInteger( parseFloat(this.formItem.Cantidad) ) ){
                    this.formItem.errors.set('Cantidad', 'El valor debe ser un número entero')
                }
                // verificar que la cantidad sea mayor a cero
                if(this.formItem.Cantidad<=0) {
                    this.formItem.errors.set('Cantidad', 'El valor debe ser mayor a cero')
                }
            }

            return !this.formItem.errors.any()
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

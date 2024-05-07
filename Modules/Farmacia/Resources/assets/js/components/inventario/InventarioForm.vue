<template>
    <CDataForm dialogWidth="110rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>

  <template v-slot:body>
     <v-row dense>
        <v-row style="width: 1000px; height: 10;">
            <v-col cols="12">
                <!-- <v-card outlined raised tile color='gradient gray'> -->
                  <v-card-text >
                    <v-row dense>
                        <v-col cols="6">
                            <v-text-field label="N° Inventario" hide-details="auto" dense outlined
                                v-model="form.numeroInventario" :readonly="action !='create'" :loading="form.busy"
                                :error-messages="form.errors.get('numeroInventario')" :disabled="disabledForm">
                            </v-text-field>
                        </v-col>
                        <!-- <v-col cols="6">
                          
                            <v-text-field label="Fecha Registro" hide-details="auto" dense outlined :readonly="readonly"
                                type="date" v-model="form.FechaCreacion" :loading="form.busy"
                                :error-messages="form.errors.get('FechaCreacion')">
                            </v-text-field>
                        </v-col> -->
                        <v-col cols="6">
                          
                            <v-text-field label="Fecha Registro" hide-details="auto" dense outlined  :readonly="action !='create'"
                                type="date" v-model="form.FechaCreacion" :loading="form.busy"
                                :error-messages="getFechaCreacionError()">
                            </v-text-field>
                        </v-col>
                    </v-row>
                        
                    <v-row dense>
                            <v-col cols="4">
                                <!-- <v-autocomplete label="Farmacias" hide-details="auto" dense outlined v-model="form.IdTipoConcepto"
                                :items="almacenes" :readonly="readonly" :loading="form.busy"
                                :error-messages="form.errors.get('idAlmacen')"  @change="changeConcepto()">
                                </v-autocomplete> -->
                                    <v-autocomplete label="Farmacias" hide-details="auto" dense outlined
                                            v-model="form.IdTipoConcepto" :items="almacenes" item-text="text" item-value="value"
                                            :readonly="readonly" :loading="form.busy" :error-messages="form.errors.get('idAlmacen')"
                                            @change="changeConcepto()" persistent style="position: absolute; " >
                                    </v-autocomplete>
                            </v-col>
                             <v-col cols="8" class="text-left" v-if="showFarmBtn"
                                    style="display: flex; align-items: flex-end;">
                                    <v-btn color="info" dark rounded small @click="$refs.BuscarMedicamento.open()">
                                    <v-icon left>mdi-magnify</v-icon>
                                    FARMACIA
                                    </v-btn>
                                    <BuscarMedicamento ref="BuscarMedicamento" @click:select="handleBuscarMedicamento"
                                    :closeAfterSelect="false" :tipoPrecioNiNs="form.TipoPrecioNiNs" />
                             </v-col>
                    </v-row>
                    <br>
                    <br>
                    <br>
                    <v-row dense>
                        <v-col cols="6" >
                            <!-- <v-text-field label="Fecha Modificación" hide-details="auto" dense outlined
                            :readonly="readonly" v-model="form.FechaModificacion"
                            :loading="form.busy"  type="date" :error-messages="form.errors.get('FechaModificacion')" :disabled="disabledForm">
                            </v-text-field> -->
                
                                <v-text-field label="Fecha Modificación" hide-details="auto" dense outlined
                                        :readonly="readonly" type="date" v-model="form.FechaModificacion" :loading="form.busy"
                                        :error-messages="form.errors.get('FechaModificacion')" :disabled="disabledForm" >
                                </v-text-field>
                            <!-- <v-text-field label="Fecha Modificación" hide-details="auto" dense outlined
                                    :readonly="readonly"
                                    v-model="form.FechaModificacion" :loading="form.busy" 
                                    :error-messages="form.errors.get('FechaModificacion')" :disabled="disabledForm">
                            </v-text-field> -->
                            <!-- <v-text-field label="Fecha Modificación" hide-details="auto" dense outlined readonly
                                    v-model="form.FechaModificacion" :loading="form.busy"
                                    :error-messages="form.errors.get('FechaModificacion')">
                                </v-text-field> -->
                        </v-col>
                        
                        <v-col cols="6">
                            <v-autocomplete label="Tipo Inventario" hide-details="auto" dense outlined
                                    v-model="form.idTipoInventario" :items="tipoInventario" :readonly="readonly"
                                    :loading="form.busy" :error-messages="form.errors.get('idTipoInventario')">
                            </v-autocomplete>
                        </v-col>
                    </v-row>
        </v-card-text>    
    </v-col>
</v-row>
            <v-row justify="end" align="start">
                <v-col cols="9">
                    <v-row dense>
                        <v-card outlined raised tile color='gradient gray'>
                            <v-card-text>
                        <!-- <v-card-subtitle class="mb-3">DATOS</v-card-subtitle> -->
                        <!-- Estado -->
                                <v-col cols="18">
                                    <v-text-field label="Estado" hide-details="auto" dense outlined
                                    v-model="form.estadoI" :disabled="true" :readonly="readonly"
                                        :items="estadoInventario" :loading="form.busy"
                                        :error-messages="form.errors.get('idEstadoInventario')">
                                    </v-text-field>
                                    </v-col>
                                <v-col cols="12">
                                <v-text-field label="Fecha Cierre" hide-details="auto" dense outlined
                                        :readonly="readonly" type="date" v-model="form.FechaCierre"
                                        :loading="form.busy" :error-messages="form.errors.get('FechaCierre')"
                                        :disabled="disabledForm">
                                    </v-text-field>
                                </v-col>
                            <v-col cols="6">
                                <v-btn @click="addClose" :disabled="disabledForm" color="primary">
                                    <v-col><v-row>Cierre</v-row></v-col>
                                </v-btn>
                                </v-col>
                            </v-card-text>
                        </v-card>
                    </v-row>
            </v-col>
        </v-row>
    </v-row>
                
                

                <!-- DATOS HISTORIA -->
                <!-- <v-col cols="8" >
                    <v-card outlined>
                        <v-card-subtitle class="mb-3">DATOS</v-card-subtitle>
                        <v-card-text>
                            <v-row>
                              
                                <v-col cols="3">
                                    <v-text-field label="Estado" hide-details="auto" dense outlined
                                    v-model="form.estadoI"
                                        :disabled="true" :readonly="readonly" :items="estadoInventario" 
                                        :loading="form.busy" :error-messages="form.errors.get('idEstadoInventario')" >
                                    </v-text-field>
                                </v-col>
                                <v-col cols="3">
                                  
                                    <v-text-field label="Fecha Cierre" hide-details="auto" dense outlined 
                                    :readonly="readonly" type="date"  v-model="form.FechaCierre"  :loading="form.busy" 
                                    :error-messages="form.errors.get('FechaCierre')" :disabled="disabledForm">
                                </v-text-field>
                                </v-col>
                                <v-col cols="3">
                                    <v-btn @click="addClose"  :disabled="disabledForm"
                                        color="primary"><v-col><v-row>Cierre</v-row></v-col></v-btn>
                                </v-col>
                            </v-row>
                        </v-card-text>
                    </v-card>
                </v-col> -->

                <!-- <v-row justify="end">
                    <v-col cols="8">
                        <v-card outlined>
                            <v-card-subtitle class="mb-3">DATOS</v-card-subtitle>
                            <v-card-text>
                                <v-row>
                                   
                                    <v-col cols="3">
                                        <v-text-field label="Estado" hide-details="auto" dense outlined v-model="form.estadoI"
                                            :disabled="true" :readonly="readonly" :items="estadoInventario" :loading="form.busy"
                                            :error-messages="form.errors.get('idEstadoInventario')">
                                        </v-text-field>
                                    </v-col>
                                    <v-col cols="3">
                                        <v-text-field label="Fecha Cierre" hide-details="auto" dense outlined :readonly="readonly"
                                            type="date" v-model="form.FechaCierre" :loading="form.busy"
                                            :error-messages="form.errors.get('FechaCierre')" :disabled="disabledForm">
                                        </v-text-field>
                                    </v-col>
                                    <v-col cols="3">
                                        <v-btn @click="addClose" :disabled="disabledForm" color="primary">
                                            <v-col><v-row>Cierre</v-row></v-col>
                                        </v-btn>
                                    </v-col>
                                </v-row>
                            </v-card-text>
                        </v-card>
                    </v-col>
                </v-row> -->


                <v-col cols="12" v-if="ocultoetiquetas">
                    <CSlimDataTable :items="form.Detalles" :respHeaders="respHeaders"
                        :readonly="readonly || disable.DetallesCant" :perPage="-1">
                        <template #Nombre="{ item, index }">
                            <span>
                                <strong class="primary--text">({{ item.Item ?? index + 1 }})
                                </strong> {{ item.Nombre }}
                            </span><br>
                            <ErrorsMsg :errors="form.errors.get(`Detalles.${item.idx_xyz}.Cantidad`)" />
                            <!-- <v-text-field dense hide-details="auto" class="rm-inputline" readonly
                              :error-messages="form.errors.get(`Detalles.${item.idx_xyz}.Cantidad`)"
                              v-model="item.Nombre">
                          </v-text-field> -->
                        </template>

                        <!-- <template #Lote="{ item }">
                            <v-text-field dense hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.Lote"
                                :readonly="disableDetails || readonly">
                            </v-text-field>
                        </template> -->

                        <!-- <template #FechaVencimiento="{ item }">
                            <v-text-field dense hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.FechaVencimiento"
                                :readonly="disableDetails || readonly" type="date">
                            </v-text-field>
                        </template> -->

                        <template #RegistroSanitario="{ item }">
                            <v-text-field dense hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.RegistroSanitario"
                                :readonly="disableDetails || readonly">
                            </v-text-field>
                        </template>

                        <!-- <template #Cantidad="{ item }">
                            <v-text-field dense v-mask="'############'" hide-details="auto" class="rm-inputline"
                                :background-color="detailsColor" v-model="item.Cantidad" @keyup="changeCantidad(item)"
                                :readonly="disable.DetallesCant || readonly">
                            </v-text-field>
                        </template> -->

                        <template #actions="{ item }">
                            <v-btn icon @click="removeDetail(item)" x-small :disable="readonly">
                                <v-icon color="error">mdi-delete</v-icon>
                            </v-btn>
                        </template>
                        <!-- <template #EsPreVenta="{ item }" >
                            <input type="checkbox" v-model="item.EsPreVenta" :disabled="readonly">
                        </template> -->

                        <template #EsPreVenta="{ item }">
                            <v-btn icon @click="selectItem(item)" x-small :disable="readonly">
                                <input type="checkbox" :checked="isSelected(item)">
                                <!-- <v-icon>mdi-cursor-pointer</v-icon> -->
                            </v-btn>
                        </template>
                        <!--                      
                            <template v-slot:[`item.select`]="{ item }">
                               <v-btn icon @click="selectItem(item)" title="Seleccionar"
                                :loading="loadingCiex.includes(item.CodigoSinPto)">
                                <v-icon>mdi-cursor-pointer</v-icon>
                               </v-btn>
                            </template> -->

                    </CSlimDataTable>
                </v-col>
                <v-col cols="10" v-if="ocultoetiquetas">
                    <v-row dense>
                        <v-col cols="3">
                            <v-text-field label="Reg. Sanitario" hide-details="auto" dense outlined
                                v-model="form.RegistroSanitario" :disabled="disable.RegistroSanitario"
                                :error-messages="form.errors.get('RegistroSanitario')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="6">
                         
                            <v-text-field label="Fecha Vencimiento" hide-details="auto" dense outlined
                                :readonly="readonly" type="date" v-model="form.FechaVencimiento" :loading="form.busy"
                                :error-messages="form.errors.get('FechaVencimiento')" @change="validafecha(form.FechaVencimiento)">
                            </v-text-field>
                          
                        </v-col>
                        <v-col cols="3">
                            <v-text-field label="Tipo Salida" hide-details="auto" dense outlined
                                v-model="form.idTipoSalidaBienInsumo" :disabled="disable.idTipoSalidaBienInsumo"
                                :error-messages="form.errors.get('idTipoSalidaBienInsumo')" disabled>
                            </v-text-field>
                        </v-col>
                        <v-col cols="3">
                            <v-text-field label="Cantidad" hide-details="auto" dense outlined v-model="form.Cantidad"
                                :disabled="disable.Cantidad" :error-messages="form.errors.get('Cantidad')">
                            </v-text-field>
                        </v-col>
                        <v-col cols="3">
                            <v-text-field label="Precio Venta" hide-details="auto" dense outlined v-model="form.Precio"
                                :disabled="disable.Precio" :error-messages="form.errors.get('Precio')" disabled>
                            </v-text-field>
                        </v-col>
                        <v-col cols="3">
                            <v-text-field label="Lote" hide-details="auto" dense outlined v-model="form.Lote"
                                :disabled="disable.Lote" :error-messages="form.errors.get('Lote')">
                            </v-text-field>
                        </v-col>
                        <!-- <v-btn @click="addAll" :loading="saving" :disabled="loadingForm"
                            color="primary"><v-col><v-row>Agregar</v-row></v-col></v-btn> -->
                        <v-btn @click="addAll" color="primary"><v-col><v-row>Agregar</v-row></v-col></v-btn>
                        <!-- <v-btn @click="updateAll" color="primary"><v-col><v-row>Modificacr</v-row></v-col></v-btn> -->
                    </v-row>
                </v-col>
            </v-row>
            <v-row class="ma-2" v-if="ocultoetiquetas">
                <center> <b style="position: absolute;margin-top: 25px;margin-left: 27px;z-index: 999999;">{{
                        form.cabecnom }}</b></center>
                <v-col cols="12">
                    <DetalleProductos :form="form.DetallesProductos" :detallePr="meta.detallePr" :form_detalle="form.Detalles" :handleChange="selectItem" />
                </v-col>
            </v-row>
        </template>

        <template #prepend.actions>
            <v-card-actions class="py-0">
                <v-spacer></v-spacer>
                <strong>TOTAL: {{ form.Total }}</strong>
            </v-card-actions>
        </template>

    </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
import BuscarMedicamento from './BuscarMedicamento.vue'
import DetalleProductos from './DetalleProductos.vue'
export default {
    
    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
        // tipoPrecioNiNs: {
        //     type: Number,
        // }
    },
    
    components: {
        BuscarMedicamento,
        DetalleProductos,
    },

    
    data: () => ({
   
        disabledForm: true,
        ocultoetiquetas: true,
        title: "FORMULARIO INVENTARIO",
        dialog: false,
        saving: false,
        action: "create",
        apiUrl: "/farmacia/inventario",
        i : 0,
        selectedItem: null,
        meta: [],
        detalleProductos: [],
        metaLoaded: false,
       
        form: new Form({
            idInventario: null,
           // idProducto: 684,
           // Cantidad: 2,
           Cantidad:null,
           idProducto:null,
           Nombre: null,
           idUsuario:738,
           numeroInventario:null,
           // FechaCreacion: Moment().format('YYYY-MM-DD HH:mm:ss'),
           FechaCreacion: Moment().format('Y-m-d H:i'),
           // FechaCreacion: Moment().format('d-m-Y'),
         //   FechaCreacion: null,
           // FechaCierre: Moment().format('Y-m-d H:i'),
                // FechaCierre: Moment().format('Y-m-d H:i'),
                // FechaModificacion: Moment().format('Y-m-d H:i'),
           // FechaVencimiento: Moment().format('Y-m-d H:i'),

          
     
      
            idAlmacen:null,
            idEstadoInventario:1,
            idTipoInventario:null,
            idFarmNIFDefault:null,
            estadoI:null,
            cabecnom:null,
            idProductoSeleccionado:null,
            
          //  IdAlmacenDestino: null,
           // TipoSalidaBienInsumo: null,
           // RegistroSanitario: null,

           // FechaVencimiento: null,
          //  IdTipoSalidaBienInsumo: null,
            idTipoSalidaBienInsumo: null,
  
            //PrecioDistribucion: null,
            IdTipoConcepto: null,
            
            Detalles: [],
      
            TipoPrecioNiNs: null,
            EsUnaDonacionOestrategico: null,
            Total: 0,
            DetallesProductos: []
        }),

        detallePr: [],
        readonly: false,
        disable: new Form({
           // IdAlmacenDestino: false,
            idAlmacen: false,
            IdTipoConcepto: false,
            Detalles: false,
            DetallesCant: false,
            DetallesHeaderAdd: false,
        })

    }),
    computed: {
        ...mapState({
            idFarmNIFDefault: state => state.farmacia.maestras.IdFarmNIF,
            almacenes: state => state.farmacia.maestras.meta.almacenes || [],
            tipoInventario: state => state.farmacia.maestras.meta.tipoInventario || [],
            estadoInventario: state => state.farmacia.maestras.meta.estadoInventario || [],

        }),
           
        respHeaders() {
            let headers = [
                { text: 'Seleccionar', value: 'EsPreVenta', sortable: false, "width": "5rem"  },
              //  { text: '', value: 'select', width: 40 },
                { text: "Código", value: "codigo", sortable: false, "width": "5rem" },
                { text: "Nombre Producto", value: "nombreProducto", sortable: false },
                { text: "Cantidad", value: "Cantidad", sortable: false, "width": "5rem" },
                { text: "Precio", value: "Precio", sortable: false, "width": "5rem" },
             //   { text: "Tipo Salida", value: "TipoSalida", sortable: false, "width": "10rem" },
              //  { text: "Precio", value: "PrecioDistribucion", sortable: false, "width": "5rem" },
                { text: "", value: "actions", sortable: false, "width": "24px" }
            ];
            // if (this.action !== 'create') {
            //     return headers.filter(x => ![ 'AlmacenOrigen', 'actions'].includes(x.value));
            // }
            // if (this.disable.DetallesHeaderAdd) {
            //     return headers.filter(x => ![ 'AlmacenOrigen'].includes(x.value));
            // }
            return headers;
        },

        conceptos() {
            if (!this.form.idAlmacen) return [];
            if (!this.meta['conceptos']) return [];
            let almacen = this.almacenes.find(x => x.value === this.form.idAlmacen);
            return this.meta['conceptos'].filter(x => x.TipoMov === 'E'
                && x.TipoAlmacen === almacen.TipoAlmacen
                && x.TipoSuministro === almacen.TipoSuministro
            ).map(x => ({ ...x, disabled: [4, 19].includes(x.value) }));
        },
        concepto() {
            if (!this.form.IdTipoConcepto) return null;
            return this.conceptos.find(x => x.value === this.form.IdTipoConcepto);
        },
        tiposCompra() {
            if (!this.concepto) return [];
            if (this.concepto.NiEsCompra) return this.meta['tiposCompra'].filter(x => x.value != 1);
            return this.meta['tiposCompra'] || [];
        },
        procesos() {
            if (!this.concepto) return [];
            if (this.concepto.NiEsCompra) return this.meta['procesos'].filter(x => x.value != 1);
            return this.meta['procesos'] || [];
        },
        readonly() {
            return this.action === 'read' || this.action === 'delete';
        },
        isCreate() {
            return this.action === 'create';
        },
        icon() {
            return this.action === 'create' ? 'mdi-file-plus' : 'mdi-pencil';
        },
        isCentroSalud() {
            return this.meta['config']?.[282] === 'S';
        },
        disableDetails() {
            return this.disable.Detalles || this.readonly;
        },
        detailsColor() {
            return this.disableDetails ? null : 'blue lighten-5';
        },
        showFarmBtn() {
            return this.isCreate && this.form.idAlmacen && this.form.IdTipoConcepto && !(!this.isNull(this.form.CuentaInfo) || !this.isNull(this.form.IdComprobantePago))
        }
    },
    created() {
        this.getResources();
    },
    methods: {
      
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
           // this.form.IdAlmacenDestino = this.idFarmNIFDefault;
           this.form.idAlmacen = this.idFarmNIFDefault;
        },
        getFechaCreacionError() {
            const fechaCreacion = new Date(this.form.FechaCreacion);
            const hoy = new Date();
            
            // Verifica si la fecha de creación está vacía o es inválida
            if (!this.form.FechaCreacion || isNaN(fechaCreacion.getTime())) {
                return ['Por favor, introduce una fecha de hoy.'];
            }
            
            // Verifica si la fecha de creación no es igual a la fecha de hoy
            if (fechaCreacion.toDateString() !== hoy.toDateString()) {
                return ['La fecha de creación debe ser igual a la fecha de hoy.'];
            }
            
            // No hay errores
            return [];
         },
    
        clearCuenta() {
            this.form.IdCuenta = null;
            this.form.CuentaInfo = null;
            this.form.HC = null;
            this.form.Paciente = null;
            this.form.Detalles = [];
            this.$refs.atencionFieldRef.clear();
            this.disable.HC = false;
        },
        clearDetalleProductos() {
            this.form.RegistroSanitario = null;
            this.form.FechaVencimiento = null;
           // this.form.IdTipoSalidaBienInsumo = null;
            this.form.Cantidad = null;
            this.form.Lote = null;
          //  this.form.PrecioDistribucion = null;
    
        },
        clearComprobante() {
            this.form.IdComprobantePago = null;
            this.form.Serie = null;
            this.form.Correlativo = null;
            this.form.RazonSocial = null;
            this.clearCuenta();
            this.form.Detalles = [];
        },
        async addAll() {

        try {
            if (!this.form.RegistroSanitario || !this.form.Lote || !this.form.Cantidad || !this.form.FechaVencimiento) {
            throw new Error('Todos los campos obligatorios deben ser llenados.');
        }
        // Validar que la cantidad sea mayor que 0
        if (this.form.Cantidad <= 0) {
            throw new Error('La cantidad debe ser mayor que 0.');
        }
            // Validar que el Lote tenga al menos 6 dígitos
            if (this.form.Lote.length < 6) {
            throw new Error('El Lote debe tener al menos 6 dígitos.');
        }

            this.form.DetallesProductos.push({
                cont: this.i++,
                // IdPuntoCarga: e.value,
                // RegistroSanitario: text,
                // EsPreVenta: false,
                RegistroSanitario: this.form.RegistroSanitario,
                idProducto: this.form.idProducto,
              //  Lote: this.form.Lote,
                FechaVencimiento: this.form.FechaVencimiento,
             //   IdTipoSalidaBienInsumo: this.form.IdTipoSalidaBienInsumo,
                idTipoSalidaBienInsumo: this.form.idTipoSalidaBienInsumo, 
                Cantidad: this.form.Cantidad,
                Precio: this.form.Precio,
                Lote: this.form.Lote,
                nombreProducto: this.form.Nombre,
                total: this.form.Cantidad * this.form.Precio,
                
               
                })
                let almaceno = this.form.DetallesProductos;
                let totalcantidad = 0;
                let seleccionado = this.selectedItem.idProducto;
                console.log('this.form.FechaVencimiento--->',this.form.DetallesProductos)
                console.log('selectedItem--->',this.selectedItem)
                almaceno.forEach(cant => {

                    if(cant.idProducto == seleccionado){
                        totalcantidad += parseInt(cant.Cantidad);
                    }

                });
                this.selectedItem.Cantidad = totalcantidad;
                this.clearDetalleProductos();
                totalcantidad = 0;

        }
            catch (error) {
                this.$toast2('error', error);
                
            }
        },

         async updateAll() {
                try {
                // Verifica si hay detalles de productos para actualizar
                if (this.form.DetallesProductos.length > 0) {
                    // Itera sobre los detalles de productos y actualiza los valores correspondientes
                    this.form.DetallesProductos.forEach(detalle => {
                        detalle.RegistroSanitario = this.form.RegistroSanitario;
                        detalle.idProducto = this.form.idProducto;
                        detalle.FechaVencimiento = this.form.FechaVencimiento;
                        detalle.idTipoSalidaBienInsumo = this.form.idTipoSalidaBienInsumo;
                        detalle.Cantidad = this.form.Cantidad;
                        detalle.Precio = this.form.Precio;
                        detalle.Lote = this.form.Lote;
                        detalle.total = this.form.Cantidad * this.form.Precio;
                    });

                    // Calcula el total de la cantidad de todos los detalles de productos
                        let totalCantidad = this.form.DetallesProductos.reduce((total, detalle) => {
                            return total + parseInt(detalle.Cantidad);
                        }, 0);

                    // Actualiza el valor de la cantidad en el objeto selectedItem
                        this.selectedItem.Cantidad = totalCantidad;

                    // Limpia el formulario de detalles de productos
                        this.clearDetalleProductos();
                } else {
                    // Si no hay detalles de productos para actualizar, muestra un mensaje de error
                    throw new Error('No hay detalles de productos para actualizar.');
                }
                } catch (error) {
                // Captura y maneja cualquier error que ocurra durante la actualización
                this.$toast2('error', error.message);
                }
        },

        async addClose() {
            
            try {
                let fecha_cierre = this.form.FechaCierre;
                let fecha_modificacion = this.form.FechaModificacion;
                let id_inventario = this.form.idInventario;
                const params = { service: "getCierreInventario", fecha_cierre, fecha_modificacion,id_inventario };
                const { data } = await this.form.get("/common", { params });
                console.log(data);
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            }
            catch (error) {
                this.$toast2('error', error);
                
            }
            setTimeout(() => {
                    window.location.reload();
                }, 10);
       
        },
        async openForm(action = 'create', data) {
           // this.form.IdAlmacenDestino = this.idFarmNIFDefault;
            this.form.idAlmacen = this.idFarmNIFDefault;
            console.log('->',this.idFarmNIFDefault);
            this.form.idTipoInventario = this.idTipoInventario;
           // this.form.idEstadoInventario = this.idEstadoInventario;
           
            this.action = action;
            this.dialog = true;
            console.log('-----data------->',data);
            if (data) {
                this.form.fillMatch(data);
                //this.form.fill(itemTemp);
                //await this.find(data.MovNumero);
                await this.find(data.idInventario);
                this.form.idAlmacen = data.idAlmacen;
                this.form.IdTipoConcepto = data.idAlmacen;
              //  this.form.nombreCatalogo = data.nombreCatalogo;
          
                
                if(data.idEstadoInventario != "Cerrado"){
                    this.disabledForm = false;
                }
                //edito
               // this.ocultoetiquetas = false; //ocultame etiquetas;

               //inventario
               let cabecera = data.inventarioCabeceras;
               cabecera.forEach(cab => {
                    
                    this.form.Detalles.push({
                       // Nombre: cab.Nombre,
                       codigo: cab.catalogo_bien_insumo.Codigo,
                       nombreProducto: cab.catalogo_bien_insumo.Nombre,
                     //  nombre: cab.catalogo_bien_insumo.Nombre,
                      //  codigo: cab.codigo,
                       // nombreCatalogo: data.nombreCatalogo,
                       // Cantida: cab.Cantidad,
                        Precio: cab.Precio,
                        idProducto: cab.idProducto,
                        Cantidad: cab.Cantidad,
                        tipoSalida: cab.tipoSalida,
                        idCabecera:cab.idCabecera,
                        Total: 0,
                    });
               });

                        let cabeceradetalle = data.inventarioCabeceraDetalle;
                        cabeceradetalle.forEach(det => {
                         console.log('det--->',det);
                
                        this.form.DetallesProductos.push({
                    
                        RegistroSanitario: det.RegistroSanitario,
                        idProducto: det.idProducto,
                        FechaVencimiento:  det.FechaVencimiento.split(' ')[0],
                        idTipoSalidaBienInsumo: det.IdTipoSalidaBienInsumo, 
                        Cantidad: det.Cantidad,
                        Precio: det.Precio,
                        Lote: det.Lote,
                        total: det.Cantidad * det.Precio,
                        idCabeceraDetalle: det.idCabeceraDetalle,
                        nombreProducto: det.catalogo_bien_insumo.Nombre,
                       
                    })
               });
               this.$emit('habilita', false);
            }else{
                this.disabledForm = true;
                this.ocultoetiquetas = true; //ocultame etiquetas;

            }
            if(action!='create', data){
                  try{                    
                     // this.loading=true;
                      const itemTemp=  JSON.parse(JSON.stringify(item));
                       console.log(itemTemp);
                      this.form.fillMatch(data);
                     // this.form.idAlmacen = data.idFarmNIFDefault
                    //   this.form.idTipoInventario = this.idTipoInventario;
                  }catch(error){
                      this.toast('error', 'No se pudo recuperar la informacion de turnos.')
                  }finally{
                      this.loading=false
                  }
              }
        },
        
        async elijeSiEsEstrategicoDevuelveId(IdTipoSalidaBienInsumo) {
            //sghVentaEstrategico
            // if (IdTipoSalidaBienInsumo == 3) {
            //     let { value } = await Swal.fire({
            //        // text: "El tipo de salida es: 'IntervSanitarias/Ventas', lo registrará como VENTAS?",
            //        // icon: 'question',
            //         //showDenyButton: true,
            //       //  confirmButtonText: "Si, solo VENTA!",
            //        // denyButtonText: "No, solo ESTRATEGICO!",
            //     });
            //     if (value) return 1;
            //     return 2;
            // } else {
            //     return IdTipoSalidaBienInsumo;
            // }
        },
        async handleBuscarMedicamento({ item }) {
            this.disable.DetallesHeaderAdd = true;
            this.form.idTipoSalidaBienInsumo = this.idTipoSalidaBienInsumo;
            let IdTipoSalidaBienInsumo = await this.elijeSiEsEstrategicoDevuelveId(item.IdTipoSalidaBienInsumo);
           //let IdTipoSalidaBienInsumo = await this.elijeSiEsEstrategicoDevuelveId(item.IdTipoSalidaBienInsumo);
          //  if (this.form.Detalles.find(x => x.Codigo === item.Codigo)) return;
          if (this.form.Detalles.find(x => x.codigo === item.codigo)) return;
            this.form.Detalles.push({
             //   IdTipoSalidaBienInsumo: IdTipoSalidaBienInsumo,
                Nombre: item.nombreProducto,
               // Nombre: item.Descripcion,
                codigo: item.codigo,
                nombreProducto: item.nombreProducto,
                Cantidad: item.Cantidad,
                Precio: item.Precio,
                idProducto: item.idProducto,
              //  IdProducto: item.IdProducto,
              //  PrecioDistribucion: item.PrecioDistribucion,
                Cantidad: 0,
                 // Cantidad: item.Cantidad,
              //  TipoSalida:item.TipoSalida,
                tipoSalida:item.tipoSalida,
              //  Cantidad: item.Cantidad,
                Total: 0,
            });
            // let tt = await this.select(item.PrecioDistribucion);
                console.log('---->',item);
            // this.form.IdTipoSalidaBienInsumo = item.TipoSalida
            // this.form.PrecioDistribucion = item.PrecioDistribucion
        },
        selectItem(itemIndex) {
            console.log('itemIndex--->',itemIndex)
            console.log('this.selectedItem--->',this.selectedItem)
            if (itemIndex === this.selectedItem) {
                // Deseleccionar el ítem
                this.selectedItem = null;
                this.form.idTipoSalidaBienInsumo = "";
                this.form.Precio = "";
                this.form.Nombre = "";
                this.form.cabecnom = "";
                this.form.idProductoSeleccionado = null;
                this.form.idProducto = null;
            } else {
                // Seleccionar el ítem
                this.selectedItem = itemIndex;
                console.log("Datos del ítem seleccionado:", itemIndex);

                this.form.idTipoSalidaBienInsumo = itemIndex.tipoSalida;
                this.form.Precio = itemIndex.Precio;
               // this.form.cabecnom = '';
                this.form.cabecnom = itemIndex.Nombre; // noombre
                this.form.idProductoSeleccionado = itemIndex.IdProducto;
                this.form.idProducto = itemIndex.idProducto;
                this.form.Nombre = itemIndex.Nombre;
               // this.form.DetallesProductos = [];
            }
            },

        isSelected(item) {
            return item === this.selectedItem;
        },
         async addAll2() {

          try {
               this.form.DetallesProductos.push({
             
              // PrecioDistribucion: this.form.PrecioDistribucion,
               nombreDistribucion: this.form.cabecnom,
               productoIdSeleccionado: this.form.idProductoSeleccionado,
                
            })
            
            this.clearDetalleProductos();

        }
            catch (error) {
                this.$toast2('error', error);
                
            }
        },

        closeForm() {
            this.clearForm();
           // this.reset()
            this.dialog = false;
            this.tab = 'tab-1';
        },

    //     async refreshForm() {
    //     // Realizar una solicitud para obtener los datos actualizados de la API
    //           axios.get(this.apiUrl)
    //          .then(response => {
    //         // Actualizar el estado del formulario con los datos obtenidos
    //           this.form = response.saving; // Suponiendo que response.data contiene los datos actualizados
    //           })
    //         .catch(error => {
    //           console.error('Error al obtener los datos actualizados:', error);
    //         // Manejar cualquier error que ocurra al obtener los datos
    //       });
    //    },
        
        async submit() {
            console.log('envio--->',this.form);
           // return;
            try {
                this.saving = true
                this.form.clear()
               // if (!this.validateForm()) return;
                  if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?"))
                    return;
                  if (this.action === 'create') {
                    let cabecera = this.form.Detalles; //producto
                    let cabeceraDetalles = this.form.DetallesProductos; //producto
                    if(cabecera.length !== 0 && cabeceraDetalles.length !== 0 ){
                    //  const params = { service: "getRInventario",  id_inventario };
                    // let id_inventario = this.form.idInventario;
                        let { data } = await this.form.post(this.apiUrl);
                        this.$emit("event:success", data);  
                        console.log('holamundo'+data)
                    }else{
                         this.$toast('info', "Debes agregar almenos un detalle producto");
                        return;
                    }
                  } 
 
                    if (this.action === 'edit') {
                        let { data } = await this.form.put(this.apiUrl + '/' + this.form.idInventario) ;
                        this.$emit("event:success", data);
                        console.log('holaworld'+data)
                        
                    }
                    if (this.action === 'delete') {
                        let { data } = await this.form.delete(this.apiUrl + '/' + this.form.idInventario);
                        // axios.get(`/farmacia/detalle_del/${idCabecera}`)
                        this.$emit("event:success", data);
                    }
                    
                    this.$toast('success', "Operación realizada con éxito");
                    this.closeForm();

                    // setTimeout(() => {
                    //     window.location.reload();
                    // }, 100);

            //    this.refreshForm();
                
                    }
                    catch (error) {
                        this.$toast2('error', error);
                    }
                    finally {
                    this.saving = false;
            
      }
        },
      
        async getResources() {
            if (this.metaLoaded) return;
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('CRUDInventario');
                this.meta = data;
                this.metaLoaded = true;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async fetchProveedor() {
            this.form.Proveedor = null;
            this.form.IdProveedor = null;
            if (!this.form.RUC) return;
            try {
                this.form.busy = true;
                let params = { service: 'BuscarProveedor' }
                params.params = { ruc: this.form.RUC };
                let { data } = await this.fetchCommon(params);
                this.form.Proveedor = data.RazonSocial;
                this.form.IdProveedor = data.IdProveedor;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async findMovVentaDetallesPorCuenta() {
            try {
                this.form.busy = true;
                let params = { service: 'findMovVentaDetallesPorCuenta' }
                params.params = { IdCuenta: this.form.IdCuenta };
                let { data } = await this.fetchCommon(params);
                this.handleVentasWithDetails(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async searchComprobante() {
            try {
                this.form.busy = true;
                let params = { service: 'findMovVentaPorComprobante' }
                params.params = { Serie: this.form.Serie };
                params.params.Correlativo = this.form.Correlativo;
                let { data } = await this.fetchCommon(params);
                if (data.length > 0) {
                    this.form.RazonSocial = data[0].RazonSocial;
                    this.form.IdComprobantePago = data[0].IdComprobantePago;
                    this.form.IdCuenta = data[0].IdCuenta;
                    this.handleVentasWithDetails(data);
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async getAlmacenesFiltrados(filter) {
            try {
                this.form.busy = true;
                this.meta['almacenesFiltrados'] = [];
                this.form.IdAlmacenOrigen = null;
                let params = { service: 'almacenesFiltrar' }
                params.params = { filter: filter };
                let { data } = await this.fetchCommon(params);
                this.meta['almacenesFiltrados'] = data;
                if (data.length === 1) {
                    this.form.IdAlmacenOrigen = data[0].value;
                }
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async find(numero) {
            try {
                this.form.busy = true;
                let { data } = await this.form.get(`${this.apiUrl}/${numero}`);
                this.form.IdTipoConcepto = data.IdTipoConcepto;
                //this.form.IdAlmacenDestino = data.IdAlmacenDestino;
                  this.form.idAlmacen = data.idAlmacen;
                // await this.changeConcepto();
                await this.getAlmacenesByConcept();
                this.form.fillMatch(data);
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async searchCuenta() {
            if (this.isNull(this.form.IdCuenta) || this.$refs.atencionFieldRef.searched) return;
            await this.$refs.atencionFieldRef.search()
        },
        async handleAtencion(item) {
            if (item.IdEstadoCuenta != 1) {
                this.$toast2('warning', 'La cuenta no se encuentra ABIERTA');
                this.form.IdCuenta = null;
                return;
            }
                this.form.IdCuenta = item.IdCuenta;
                this.form.CuentaInfo = item.CuentaInfo;
                this.form.HC = item.Paciente.NroHistoriaClinica;
                this.form.Paciente = item.Paciente.ApellidosNombres;
                this.disable.HC = true;
                if (this.form.IdTipoConcepto == 21) {
                //DEVOLUCION PACIENTE
                await this.findMovVentaDetallesPorCuenta();
            }
        },
        handleVentasWithDetails(ventas) {
            this.disable.Detalles = true;
            this.disable.DetallesHeaderAdd = false;
            this.form.Detalles = [];
            for (let venta of ventas) {
                for (let item of venta.Detalles) {
                    // if (this.form.Detalles.find(x => x.Codigo === item.Codigo)) continue;
                    let Cantidad = item.Cantidad - item.CantidadDevuelta;
                    if (Cantidad <= 0) continue;
                    let Total = Cantidad * item.Precio;
                    Total = parseFloat(Total).toFixed(2);
                    let CantidadMax = Cantidad;
                    let DocumentoNumero = venta.DocumentoNumero;
                    let FechaDocumento = venta.FechaDocumento;
                    let AlmacenOrigen = venta.AlmacenOrigen;
                    let IdAlmacenOrigen = venta.IdAlmacenOrigen;
                    this.form.Detalles.push({
                        ...item,
                        Cantidad,
                        Total,
                        CantidadMax,
                        DocumentoNumero,
                        FechaDocumento,
                        AlmacenOrigen,
                        IdAlmacenOrigen,
                    });
                }
            }
        },
        changeAlmacen(value) {
            this.clearForm();
            if (value) {
                this.$store.commit("farmacia/maestras/SET_ID_FARM_NIF", value);
            }
           // this.form.IdAlmacenDestino = value;
              this.form.idAlmacen = value;
        },
        changeForaneo() {
            this.form.Foraneo = !this.form.Foraneo;
            // this.form.RUC = null;
            // this.form.Proveedor = null;
        },
        clearByConcepto() {
            this.form.DocumentoIdTipo = null;
            this.form.DocumentoOrigenId = null;
            this.form.IdTipoCompra = null;
            this.form.Observaciones = null;
            this.form.DocumentoNumero = null;
            this.form.FechaRecepcion = Moment().format('YYYY-MM-DD');
            this.form.DocumentoOrigenNumero = null;
         //   this.form.FechaDocOrigen = null;
            this.form.IdTipoProceso = null;
            this.form.NumeroProceso = null;
            this.form.IdProveedor = null;
            this.form.RUC = null;
            this.form.Proveedor = null;
            this.form.Foraneo = false;
            this.form.IdCuenta = null;
            this.form.CuentaInfo = null;
            this.form.HC = null;
            this.form.Paciente = null;
            this.form.Detalles = [];
        },
        async changeConcepto() {
            this.form.idAlmacen  = this.form.IdTipoConcepto;

            this.clearByConcepto();
            //if (!this.form.IdTipoConcepto) return;
            if (!this.form.IdTipoConcepto) return;
            if (!this.concepto) return;
            let item = this.concepto;
            this.disable.Detalles = false;
            this.form.DocumentoIdTipo = item.DocumentoId;
            this.form.DocumentoOrigenId = item.NiDocumentoOrigenId;

            // /**NINGUN DOCUMENTO */
            // let docNinguno = item.DocumentoId == this.IdTipoDocumentoNINGUNO;
            // let docONinguno = item.NiDocumentoOrigenId == this.IdTipoDocumentoNINGUNO;
            // this.disable.DocumentoNumero = docNinguno;
            // this.disable.FechaRecepcion = docNinguno;
            // this.disable.DocumentoOrigenNumero = docONinguno;
            // this.disable.FechaDocOrigen = docONinguno;

            // /**ES COMPRA */
            // let NiEsCompra = this.concepto?.NiEsCompra;
            // if (NiEsCompra) {
            //     let notConcept01 = item.ConceptoCodigo != '01';
            //     this.disable.IdTipoProceso = notConcept01;
            //     this.disable.IdTipoCompra = notConcept01;
            //     this.disable.NumeroProceso = notConcept01;
            //     this.disable.RUC = false;
            // } else {
            //     this.disable.IdTipoProceso = true;
            //     this.disable.IdTipoCompra = true;
            //     this.disable.NumeroProceso = true;
            //     this.disable.RUC = true;
            //     this.form.IdTipoCompra = 1;
            //     this.form.IdTipoProceso = 1;
            // }

            // /**ES DEVOLUCION PACIENTE*/
            // this.form.Foraneo = false;
            // this.disable.Foraneo = true;
            // let NiEsDevolucionPaciente = item.NiEsDevolucionPaciente;
            // this.disable.Foraneo = !NiEsDevolucionPaciente;
            // this.disable.HC = !NiEsDevolucionPaciente;
            // this.disable.IdCuenta = !NiEsDevolucionPaciente;
            // if (NiEsDevolucionPaciente) {
            //     this.disable.DocumentoOrigenNumero = true;
            //     this.disable.FechaDocOrigen = true;
            //     this.disable.FechaRecepcion = false;
            // }
            await this.getAlmacenesByConcept();
            /**PRODUCTOS*/
            this.form.TipoPrecioNiNs = item.TipoPrecioParaNiNs;
            // if (item.value == 3) {
            //     //Donaciones
            //     this.form.EsUnaDonacionOestrategico = 4;
            //     this.disable.RUC = false;
            // } else if (item.value == 8) {
            //     //Estrategicos
            //     this.form.EsUnaDonacionOestrategico = 2;
            // } else {
            //     this.form.EsUnaDonacionOestrategico = 0;
            // }
        },

        async getAlmacenesByConcept() {
            if (!this.concepto) return;
            if (this.isCentroSalud) {
                await this.getAlmacenesFiltrados(this.concepto.NiFiltroAlmacenOrigenCS);
            } else {
                await this.getAlmacenesFiltrados(this.concepto.NiFiltroAlmacenOrigen);
            }
        },

        changeCantidad(item) {
            if (item.hasOwnProperty('CantidadMax') && item.Cantidad > item.CantidadMax) {
                item.Cantidad = item.CantidadMax;
            }
            let total = item.Cantidad * item.Precio;
            item.Total = parseFloat(total).toFixed(2);
            this.calcTotal();
        },

        calcTotal() {
            let total = 0;
            this.form.Detalles.forEach(x => {
                total += parseFloat(x.Total);
            });
            this.form.Total = total.toFixed(2);
        },
         removeDetail(index) {
                let idCabecera = index.idCabecera;
             //  let idCabecera = this.form.idCabecera;
                console.log('---->',index.Cantidad)

                if(index.Cantidad !=0){
                    this.$toast('waning','debe borrar su detalle....');
                    return;
                }

                if(idCabecera != undefined){

                    // Realizar la solicitud para eliminar el detalle al backend
                     //  axios.post(`/farmacia/inventario/eliminarDetalle/${idCabecera}`)
                    axios.get(`/farmacia/detalle_del/${idCabecera}`)
                            .then(response => {
                                // Manejar la respuesta del servidor, si es necesario
                                let rpta = response.data;
                                console.log(rpta); // Puedes imprimir la respuesta del servidor en la consola
                                console.log(rpta.response); // Puedes imprimir la respuesta del servidor en la consola
                            

                                if(rpta.response == 'success')
                                {
                                    console.log('elimino1'); // Puedes imprimir la respuesta del servidor en la consola

                                    this.$toast('success',rpta.message);
                                    this.form.Detalles.splice(index.idx_xyz, 1);
                                    this.form.Detalles
                                }else{
                                    console.log('elimino2'); // Puedes imprimir la respuesta del servidor en la consola
                                    
                                    this.$toast('error',rpta.message);
                                }
                                
                            })
                            .catch(error => {
                                // Manejar errores en la solicitud
                                console.error('Error al eliminar detalle:', error);
                            });
                    
                }else{
                    this.form.Detalles.splice(index.idx_xyz, 1);
                }
            },

        // removeDetail(index) {
        //     let rm = this.form.Detalles.splice(index, 1);
        //     let idCabecera = index.idCabecera;

        //     // Realizar la solicitud para eliminar el detalle al backend
        //     if (idCabecera !== undefined) {
        //         axios.delete(`/farmacia/inventario/${idCabecera}`)
        //             .then(response => {
        //                 // Manejar la respuesta del servidor, si es necesario
        //                 console.log(response.data); // Puedes imprimir la respuesta del servidor en la consola

        //                 // Eliminar el detalle localmente en el formulario después de la respuesta exitosa del servidor
        //                 this.form.splice(index, 1);
        //             })
        //             .catch(error => {
        //                 // Manejar errores en la solicitud
        //                 console.error('Error al eliminar detalle:', error);
        //             });
        //     } else {
        //         // Si no hay un id definido, simplemente elimina el detalle localmente en el formulario
        //         this.form.splice(index, 1);
        //     }
         
           
        // },
        // removeDetail(index) {
        //     let rm = this.form.Detalles.splice(index, 1);
          
           
        // },
                

        validateForm() {
            this.form.errors.clear();
            let pass = true;
            //validate only one farmacia
            // this.form.Detalles.forEach(x => {
            //     if (!this.isNull(x.IdAlmacenOrigen) && x.IdAlmacenOrigen != this.form.IdAlmacenDestino) {
            //         this.form.errors.set(`Detalles.${x.idx_xyz}.IdAlmacenOrigen`, 'Debe ser igual que la farmacia destino');
            //         pass = false;
            //     }
            // });
            if (this.action == 'delete' && this.isNull(this.form.IdMotivoAnulacion)) {
                this.form.errors.set('IdMotivoAnulacion', 'El motivo de anulación es requerido');
                pass = false;
            }
            return pass;
        },


        validafecha(val){
            let fechaSeleccionada = new Date(val);
            let fechaHoy = new Date();
    
            if (fechaSeleccionada < fechaHoy) {
                this.$toast2('error', 'La Fecha de Vencimiento debe ser mayor a la fecha actual');
                this.form.FechaVencimiento = ""
            }
        },
        validafechaActual(val){
                    // Obtener la fecha actual
            const fechaActual = new Date();
            // Obtener la fecha del valor pasado como parámetro
            const FechaCreacion = new Date(val);

            // Comparar si la fecha de registro es diferente al día actual
            if (
                FechaCreacion.getFullYear() !== fechaActual.getFullYear() ||
                FechaCreacion.getMonth() !== fechaActual.getMonth() ||
                FechaCreacion.getDate() !== fechaActual.getDate()
            ) {
                // La fecha de registro no es el día actual
                throw new Error('La fecha de registro debe ser el día actual.');
            }
        
        }
    },
}
</script>

<style scoped>
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}

.pt-0-fix>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}

.fix-check-lbl>>>label {
    margin-bottom: 20px !important;
}
</style>

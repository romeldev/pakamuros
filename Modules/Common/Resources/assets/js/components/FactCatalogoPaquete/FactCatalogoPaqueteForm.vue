<template>
    <CDataForm dialogWidth="90rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title.prepend>
            <span class="headline">
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>
        <template v-slot:body>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col>
                        <v-row>
                            <!-- Codigo -->
                            <v-col cols="3">
                                <v-text-field dense outlined
                                    label="Codigo"
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :error="form.errors.has('Codigo')"
                                    :error-messages="form.errors.get('Codigo')"
                                    :loading="form.busy"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>

                            <!-- Descripcion -->
                            <v-col >
                                <v-text-field dense outlined
                                    label="Descripcion Fact Paquete"
                                    v-model="form.Descripcion"
                                    hide-details="auto"
                                    :error="form.errors.has('Descripcion')"
                                    :error-messages="form.errors.get('Descripcion')"
                                    :loading="form.busy"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>
                        </v-row>


                        <v-row>
                            <!-- PuntoCarga -->
                            <v-col cols="10">
                                <v-autocomplete dense outlined clearable
                                    :items="meta.PuntoCarga"
                                    label="Punto Carga"
                                    v-model="form.idPuntoCarga"

                                    :items="PuntoCarga"
                                    item-text="text"
                                    item-value="value"

                                    hide-details="auto"
                                    :loading="form.busy"

                                    :error-messages="form.errors.get('idPuntoCarga')"
                                    :readonly="readonly"
                                    @change="changeConcepto()"
                                ></v-autocomplete>
                            </v-col>

                                <v-col cols="2" class="text-left" v-if="showFarmBtn"
                                    style="display: flex; align-items: center;">
                                    <v-btn color="info" dark rounded small @click="$refs.BuscarMedicamento.open()"
                                    >
                                    <v-icon left>mdi-magnify</v-icon>
                                        Buscar
                                    </v-btn>
                                    <!-- hACE REFERENCIA ALR ARCHIVO -->
                                    <BuscarMedicamento ref="BuscarMedicamento" @click:select="handleBuscarMedicamento"
                                    :closeAfterSelect="false" />
                                </v-col>


                            <!-- de acuerdo al PuntoCarga elegido, se seleccione el prodcuto, ya sea BienInsumo o Servicio -->

                        </v-row>


                        <!-- Detalle despues de seleccionar el producto -->
                        <v-row>
                            <v-col cols="12" v-if="ocultoetiquetas">
                                <CSlimDataTable :items="form.Detalles" :respHeaders="respHeaders"
                                    :readonly="readonly || disable.DetallesCant" :perPage="-1">
                                    <template #Nombre="{ item, index }">
                                        <span>
                                            <strong class="primary--text">({{ item.Item ?? index + 1 }})
                                            </strong> {{ item.Nombre }}
                                        </span><br>
                                        <ErrorsMsg :errors="form.errors.get(`Detalles.${item.idx_xyz}.Cantidad`)" />

                                    </template>
                                    <template #RegistroSanitario="{ item }">
                                        <v-text-field dense hide-details="auto" class="rm-inputline"
                                            :background-color="detailsColor" v-model="item.RegistroSanitario"
                                            :readonly="disableDetails || readonly">
                                        </v-text-field>
                                    </template>


                                    <template #actions="{ item }">
                                        <v-btn icon @click="removeDetail(item)" x-small :disable="readonly">
                                            <v-icon color="error">mdi-delete</v-icon>
                                        </v-btn>
                                    </template>

                                    <template #EsPreVenta="{ item }">
                                        <v-btn icon @click="selectItem(item)" x-small :disable="readonly">
                                            <input type="checkbox" :checked="isSelected(item)">
                                            <!-- <v-icon>mdi-cursor-pointer</v-icon> -->
                                        </v-btn>
                                    </template>

                                </CSlimDataTable>
                            </v-col>
                        </v-row>


                        <v-row>
                            <v-col cols="12" v-if="ocultoetiquetas">
                                <v-row dense>
                                    <v-col cols="8" v-if="ocultoetiquetas">
                                        <b style="position: absolute;margin-top: 25px; margin-left: 30px;z-index: 999999;">{{form.cabecnom }}</b>
                                        <!-- <v-text-field label="Cantidad" hide-details="auto" dense outlined v-model="form.Cantidad"
                                            :disabled="disable.Cantidad" :error-messages="form.errors.get('Cantidad')">
                                        </v-text-field> -->
                                    </v-col>
                                    <v-col :style="{ flex: '0 0 12.5%' }">
                                        <v-text-field label="Cantidad" hide-details="auto" dense outlined v-model="form.Cantidad"
                                            :disabled="disable.Cantidad" :error-messages="form.errors.get('Cantidad')">
                                        </v-text-field>
                                    </v-col>
                                    <v-col cols="1">
                                        <v-text-field label="Precio" hide-details="auto" dense outlined v-model="form.Precio"
                                            :disabled="disable.Precio" :error-messages="form.errors.get('Precio')" disabled>
                                        </v-text-field>
                                    </v-col>

                                    <v-col :style="{ flex: '0 0 12.5%' }">
                                        <v-btn @click="addAll" color="primary">Agregar</v-btn>
                                    </v-col>


                                </v-row>
                            </v-col>
                        </v-row>

                    </v-col>

                    <v-col cols="12">
                        <DetalleProductos :form="form.DetallesProductos" :detallePr="meta.detallePr" :form_detalle="form.Detalles" :handleChange="selectItem" />
                    </v-col>

                </v-row>
            </v-card-text>

            <v-card-actions>
                <v-spacer />
                <v-btn text color="primary"
                    v-if="action=='create'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Agregar
                </v-btn>
                <v-btn text color="success"
                    v-if="action=='edit'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Modificar
                </v-btn>
                <v-btn text color="error"
                    v-if="action=='delete'"
                    @click="onSubmit()"
                    :loading="saving"
                >
                    Eliminar
                </v-btn>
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
    title: "FACTURA CATALOGO PAQUETE",
    dialog: false,
    saving: false,
    action: "create",
    apiUrl: "/common/factcatalogopaquete",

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
        respHeaders() {
            let headers = [
                { text: 'Seleccionar', value: 'EsPreVenta', sortable: false, "width": "5rem"  },
              //  { text: '', value: 'select', width: 40 },
                { text: "Código", value: "codigo", sortable: false, "width": "10rem" },
                { text: "Nombre Producto", value: "nombreProducto", sortable: false },
                { text: "Precio", value: "Precio Unitario", sortable: false, "width": "10rem" },
             //   { text: "Tipo Salida", value: "TipoSalida", sortable: false, "width": "10rem" },
              //  { text: "Precio", value: "PrecioDistribucion", sortable: false, "width": "5rem" },
                { text: "Eliminar", value: "actions", sortable: false, "width": "24px" }
            ];
            return headers;
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        isCreate() {
            return this.action === 'create';
        },
        icon() {
            return this.action === 'create' ? 'mdi-table' : 'mdi-table';
        },
        showFarmBtn() {
            return this.isCreate
        },


    },

    methods: {

        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
           // this.form.IdAlmacenDestino = this.idFarmNIFDefault;
           this.form.idAlmacen = this.idFarmNIFDefault;
        },

        async open({action, item=null}) {
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action

            if(!this.loadedMeta) await this.getMeta()

            if(this.action!=='create'){
                const itemTmp = JSON.parse(JSON.stringify(item))
                this.form.fill(itemTmp)
            }
        },

        // isCreate() {
        //     return this.action === 'create';
        // },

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
            await this.getAlmacenesByConcept();
            /**PRODUCTOS*/
            this.form.TipoPrecioNiNs = item.TipoPrecioParaNiNs;
        },
        openBuscarProducto() {
        if (this.form.idPuntoCarga) {
            this.$refs.BuscarProducto.open();
        }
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





        closeForm() {
            this.clearForm();
           // this.reset()
            this.dialog = false;
            this.tab = 'tab-1';
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFacturaCatalogoPaquetesForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.idFactPaquete}`
                const {data} = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Factura Catalogo Paquete registrado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Factura Catalogo Paquete actualizado!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.itemIndex })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Factura Catalogo Paquete eliminado!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.itemIndex })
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

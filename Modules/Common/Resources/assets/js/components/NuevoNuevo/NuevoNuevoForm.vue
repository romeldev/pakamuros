<template>
    <CDataForm dialogWidth="90rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="onSubmit">
        <!-- @click:submit="submit" -->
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

                            <!-- Nombre -->
                            <v-col >
                                <v-text-field dense outlined
                                    label="Nombre Fact Paquete"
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

                            <v-col cols="10">
                                <v-autocomplete dense outlined
                                    clearable
                                    :items="meta.PuntoCarga"
                                    label="Tipo de Tipo Punto Carga"
                                    v-model="form.IdPuntoCarga"
                                    hide-details="auto"
                                    :error="form.errors.has('IdPuntoCarga')"
                                    :error-messages="form.errors.get('IdPuntoCarga')"
                                    :loading="form.busy"
                                    :readonly="readonly"
                                ></v-autocomplete>
                            </v-col>

                            <!-- Botón para abrir BienInsumo
                            <v-col cols="2" class="text-left" v-if="showFarmBtnI && form.IdPuntoCarga === 5"
                                style="display: flex; align-items: center;">
                                <v-btn color="info" dark rounded small @click="openBuscarInsumo"
                                :disabled="!form.IdPuntoCarga">
                                    <v-icon left>mdi-magnify</v-icon>
                                    Buscar
                                </v-btn>

                                <BuscarInsumo ref="BuscarInsumo" @select="handleBuscarInsumo"
                                :closeAfterSelect="false" :insumospuntocarga="form.insumospuntocarga" />
                            </v-col>


                            <v-col cols="2" class="text-left" v-if="showFarmBtn && [2, 3, 11, 20, 21, 22, 23, 2040].includes(form.IdPuntoCarga)"
                                style="display: flex; align-items: center;">
                                <v-btn color="info" dark rounded small @click="openBuscarServicio"
                                :disabled="!form.IdPuntoCarga">
                                    <v-icon left>mdi-magnify</v-icon>
                                    Buscar
                                </v-btn>

                                <BuscarServicio ref="BuscarServicio" @select="handleBuscarServicio"
                                :closeAfterSelect="false" :serviciospuntocarga="form.serviciospuntocarga"
                                :IdPuntoCarga="form.IdPuntoCarga"/>
                            </v-col>-->
                        </v-row>
                    </v-col>
                </v-row>
                <v-row>
                        <!-- Detalles -->
                    <v-col cols="12">
                        <v-data-table dense
                            :items="form.Detalles"
                            :headers="headers"
                            disable-sort
                            disable-pagination
                            hide-default-footer
                        >
                            <template v-slot:[`item.Cantidad`]="{ item }">
                                <!-- Solo muestra el input si isCreate o isEdit es verdadero -->
                                <template v-if="isCreate || isEdit">
                                    <input type="number" min="1" dense outlined
                                        v-model="item.Cantidad"
                                        @input="updateImporte(item)" style="width: 50px;"
                                    >
                                </template>
                                <!-- Muestra un texto o un elemento de solo lectura si no está en modo creación o edición -->
                                <template v-else>
                                    {{ item.Cantidad }}
                                </template>
                            </template>
                            <template v-slot:[`item.Importe`]="{ item }">
                                <span>{{ (item.Cantidad * item.Precio).toFixed(2) }}</span>
                            </template>

                            <template v-slot:[`item.Acciones`]="{ item }" >
                                <v-btn class="error" small @click="removeDetalle(item)"><v-icon small>mdi-delete</v-icon></v-btn>
                            </template>
                        </v-data-table>
                    </v-col>
                </v-row>

                <v-row>
                    <!-- Firma Digital -->
                    <v-col cols="12" class="d-flex justify-center align-center">
                        <canvas
                            ref="signatureCanvas"
                            width="500"
                            height="250"
                            rounded
                            @mousedown="startDrawing"
                            @mousemove="draw"
                            @mouseup="stopDrawing"
                            @mouseout="stopDrawing"
                            style="border: 2px solid #000;"
                        ></canvas>

                    </v-col>
                    <v-col cols="12" class="d-flex justify-center align-center">
                        <v-btn color="red" @click="clearCanvas">Limpiar Firma</v-btn>
                    </v-col>

                </v-row>

            </v-card-text>
        </template>
    </CDataForm>
</template>
<script>

export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },

    data() {
    return{
        disabledForm: true,
        ocultoetiquetas: true,
        title: "Nuevo Nuevo",
        dialog: false,
        saving: false,
        loading: false,
        apiResource: "/common/nuevonuevo",


        action: null,

        meta: {
                PuntoCarga: [],
            },

        loadingMeta: false,
        loadedMeta: false,

        form: new Form({
            idFactPaquete: null,
            Codigo: null,
            Descripcion: null,


            IdPuntoCarga: null, //debe ser solo para tabla FactCatalogoPaquete como IdPunto's'Carga
            serviciospuntocarga: [],
            insumospuntocarga: [],

            Detalles: [],

            idTipoFinanciamiento: 1, //tabla 01
            FechaCreacion: null, //TABLA 01
            idUsuario: null,
            idEstado: -1,
            TipoPaquete: 2,

        }),

        isDrawing: false,

        headers: [

              //  { text: '', value: 'select', width: 40 },
                { text: "Pto Carga", value: "idPuntoCarga", sortable: false, "width": "6rem", align: 'center' }, //PARA DETALLES
                { text: "Código", value: "idProducto", sortable: false, "width": "6rem", align: 'center' },
                { text: "Nombre Producto", value: "nombreProducto", sortable: false },
                { text: "Cantidad", value: "Cantidad", sortable: false, "width": "4rem", align: 'center' },
                { text: "Precio", value: "Precio", sortable: false, "width": "6rem", align: 'center' },
                { text: "Importe", value: "Importe", sortable: false, "width": "6rem", align: 'center' },
                { text: "", value: "Acciones", sortable: false, "width": "30px" }
            ],
        }
    },
    computed: {

        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        isCreate() {
            return this.action === 'create';
        },
        isEdit() {
            return this.action === 'edit';
        },
        isDelete() {
            return this.action === 'delete';
        },
        icon() {
            return this.action === 'create' ? 'mdi-pokeball' : 'mdi-pokeball';
        },
    },

    methods: {

        getMousePos(event) {
      const canvas = this.$refs.signatureCanvas;
      const rect = canvas.getBoundingClientRect();
      return {
        x: Math.min(event.clientX - rect.left, canvas.width),
        y: Math.min(event.clientY - rect.top, canvas.height)
      };
    },
    startDrawing(event) {
      const canvas = this.$refs.signatureCanvas;
      const ctx = canvas.getContext('2d');
      ctx.lineWidth = 5; // Grosor de línea delgado
      ctx.lineCap = 'round';
      ctx.strokeStyle = '#000';

      this.isDrawing = true;
      const pos = this.getMousePos(event);
      ctx.beginPath();
      ctx.moveTo(pos.x, pos.y);
    },
    draw(event) {
      if (!this.isDrawing) return;
      const canvas = this.$refs.signatureCanvas;
      const ctx = canvas.getContext('2d');
      const pos = this.getMousePos(event);
      ctx.lineTo(pos.x, pos.y);
      ctx.stroke();
    },
    stopDrawing() {
      if (!this.isDrawing) return;
      this.isDrawing = false;
    },
    clearCanvas() {
      const canvas = this.$refs.signatureCanvas;
      const ctx = canvas.getContext('2d');
      ctx.clearRect(0, 0, canvas.width, canvas.height);
    },


        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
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

        //-------------------------
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getPuntoCargaForm',
                }
                const {data} = await this.form.get('/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                console.log(this.meta)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },


        closeForm() {
            this.clearForm();
           // this.reset()
            this.dialog = false;
            this.tab = 'tab-1';
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.idFactPaquete}`

                // console.log('alerta', method, url)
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
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
    },
}
</script>

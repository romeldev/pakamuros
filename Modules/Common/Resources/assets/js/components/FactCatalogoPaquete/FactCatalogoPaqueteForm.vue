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
                                    :clearable="isClearable"
                                    :items="meta.PuntoCarga"
                                    label="Tipo de Tipo Punto Carga"
                                    v-model="form.IdPuntoCarga"
                                    hide-details="auto"
                                    :error="form.errors.has('IdPuntoCarga')"
                                    :error-messages="form.errors.get('IdPuntoCarga')"
                                    :loading="form.busy"
                                    :readonly="readonly"
                                    @change="onPuntoCargaChange"
                                ></v-autocomplete>
                            </v-col>

                             <!-- Botón para abrir BienInsumo -->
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
                                <v-btn color="info" dark rounded small @click="openBuscarMedicamento"
                                :disabled="!form.IdPuntoCarga">
                                    <v-icon left>mdi-magnify</v-icon>
                                    Buscar
                                </v-btn>

                                <BuscarMedicamento ref="BuscarMedicamento" @select="handleBuscarMedicamento"
                                :closeAfterSelect="false" :medicamentospuntocarga="form.medicamentospuntocarga"
                                :IdPuntoCarga="form.IdPuntoCarga"/>  <!--  -->
                            </v-col>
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
            </v-card-text>
        </template>
    </CDataForm>
</template>

<script>

import BuscarMedicamento from './BuscarMedicamento.vue'
import BuscarInsumo from './BuscarInsumo.vue'
import Moment from 'moment'
export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },
    //ULTIMO CAMBIO
    components: {
        BuscarMedicamento,
        BuscarInsumo,
    },

    data() {
    return{
        disabledForm: true,
        ocultoetiquetas: true,
        title: "FACTURA CATALOGO PAQUETE",
        dialog: false,
        saving: false,
        loading: false,
        apiResource: "/common/factcatalogopaquete",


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
            medicamentospuntocarga: [],
            insumospuntocarga: [],

            Detalles: [],

            idTipoFinanciamiento: 1, //tabla 01
            FechaCreacion: null, //TABLA 01
            idUsuario: null,
            idEstado: -1,
            TipoPaquete: 2,

        }),

        headers: [

              //  { text: '', value: 'select', width: 40 },
                { text: "Pto Carga", value: "idPuntoCarga", sortable: false, "width": "6rem" }, //PARA DETALLES
                { text: "Código", value: "idProducto", sortable: false, "width": "6rem" },
                { text: "Nombre Producto", value: "nombreProducto", sortable: false },
                { text: "Cantidad", value: "Cantidad", sortable: false, "width": "4rem" },
                { text: "Precio", value: "Precio", sortable: false, "width": "6rem" },
                { text: "Importe", value: "Importe", sortable: false, "width": "6rem" },
                { text: "", value: "Acciones", sortable: false, "width": "30px" }
            ],
        }
    },
    computed: {

        isClearable() {
            // Deja de ser clearable si está en modo solo lectura
            return !this.readonly;
        },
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
            return this.action === 'create' ? 'mdi-table' : 'mdi-table';
        },
        showFarmBtn() {
            return this.isCreate || this.isEdit
        },
        showFarmBtnI() {
            return this.isCreate || this.isEdit
        },
    },

    methods: {

        openBuscarMedicamento() {
            this.$refs.BuscarMedicamento.open()
        },
        openBuscarInsumo() {
            this.$refs.BuscarInsumo.open()
        },
        removeDetalle(item) {
            // Verifica si se puede eliminar el ítem
            if (this.isCreate || this.isEdit) {
                // Encuentra el índice del item en el array Detalles
                const index = this.form.Detalles.indexOf(item);

                // Si el item existe en el array, elimínalo usando splice
                if (index > -1) {
                    this.form.Detalles.splice(index, 1);
                    this.$toast('error', 'Registro eliminado'); // Mensaje de confirmación
                }
            } else {
                // Mensaje de advertencia si no está en modo creación o edición
                this.$toast('warning', 'No tienes permiso para eliminar');
            }
        },
        updateImporte(item) {
            // Recalcula el importe multiplicando cantidad por precio unitario
            item.Importe = item.Cantidad * item.Precio;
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

        //--------------------------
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
        //--------------------------


        // onPuntoCargaChange(value) {
        //     this.clearDetalles();
        //     if (!value) {
        //         // Si el valor es null o vacío, vacía los detalles
        //         this.clearDetalles();
        //     }
        // },
        onPuntoCargaChange(value) {
            // Verifica si estamos en modo edición y si hay detalles
            if (this.isEdit && this.form.Detalles.length > 0) {
                // Captura el idPuntoCarga del primer detalle
                const currentPuntoCarga = this.form.Detalles[0].idPuntoCarga;

                // Asegúrate de que ambos valores sean números antes de comparar
                if (Number(currentPuntoCarga) === Number(value)) {
                    return; // Si son iguales, no hacemos nada
                }
            }
            // Si no estamos en modo edición o los valores son diferentes, limpia los detalles
            this.clearDetalles();
        },

        clearDetalles() {
            this.form.Detalles = [];
        },

        handleBuscarMedicamento(item) {

            const puntocargaigual = this.form.Detalles.some(detalle =>
                detalle.idPuntoCarga !== item.idPuntoCarga //PARA Detalles
            );
            // Verificar si el SERVICIO ya está en el array Detalles
            const existe = this.form.Detalles.some(detalle =>
                detalle.idProducto === item.idProducto
            );


            // Si el SERVICIO N1 elegido es de un PuntoCarga, mostrar un mensaje y no agregarv uno diferente
            if (puntocargaigual) {
                this.$toast('warning', 'El servicio debe ser del mismo Punto Carga');
                return; // Detener la ejecución para no agregar otro
            }
            else if (existe) {
                this.$toast('warning', 'El servicio ya está agregado');
                return; // Detener la ejecución para no agregar el duplicado
            }

                this.form.Detalles.push({
                idPuntoCarga: item.idPuntoCarga, //PARA DETALLES
                idProducto: item.idProducto,
                nombreProducto: item.nombreProducto,
                Precio: item.Precio,

                Cantidad: 0,
                Importe: item.Importe,
            });

            this.$toast('info', 'Servicio agregado')
        },
        handleBuscarInsumo(item) {
            // Verificar si el insumo ya está en el array Detalles
            const existe = this.form.Detalles.some(detalle =>
                detalle.idProducto === item.idProducto
            );

            // Si el insumo ya existe, mostrar un mensaje y no agregarlo
            if (existe) {
                this.$toast('warning', 'El insumo ya está agregado');
                return; // Detener la ejecución para no agregar el duplicado
            }

            // Si no existe, agregar el nuevo insumo
            this.form.Detalles.push({
                idPuntoCarga: item.idPuntoCarga,
                idProducto: item.idProducto,
                nombreProducto: item.nombreProducto,
                Precio: item.Precio,
                Cantidad: 0,
                Importe: item.Importe,
            });

            // Mostrar mensaje de éxito
            this.$toast('info', 'Insumo agregado');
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
    mounted() {
    // Inicializar Importe para cada item al cargar el componente
    this.form.Detalles.forEach(item => {
      this.updateImporte(item);
    });
  }
}
</script>

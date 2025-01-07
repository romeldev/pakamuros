<template>
    <CDataForm dialogWidth="70rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="onSubmit">
        <!-- @click:submit="submit" -->
        <template #title.prepend>
            <span >
                <v-icon left> {{ icon }} </v-icon> {{ title }}
            </span>
        </template>
        <template v-slot:body>
            <v-card-text class="mt-n4">

                        <v-row dense>
                            <!-- Codigo -->
                            <v-col cols="12" md="4" sm="4">
                                <v-text-field dense outlined
                                    label="Código del Paquete"
                                    v-model="form.Codigo"
                                    hide-details="auto"
                                    :clearable="showFarmBtn"
                                    :error="form.errors.has('Codigo')"
                                    :error-messages="form.errors.get('Codigo')"
                                    :loading="form.busy"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>

                            <!-- Nombre -->
                            <v-col cols="12" md="8" sm="8">
                                <v-text-field dense outlined
                                    label="Nombre del Paquete"
                                    v-model="form.Descripcion"
                                    hide-details="auto"
                                    :clearable="showFarmBtn"
                                    :error="form.errors.has('Descripcion')"
                                    :error-messages="form.errors.get('Descripcion')"
                                    :loading="form.busy"
                                    :readonly="readonly"
                                ></v-text-field>
                            </v-col>

                            <v-col cols="10" md="10" sm="9"><!--v-if="isCreate" -->
                                <v-autocomplete  dense outlined
                                    :clearable="showFarmBtn"
                                    :disabled="disabled"
                                    :items="meta.PuntoCarga"
                                    label="Tipo de Punto Carga"
                                    v-model="form.IdPuntoCarga"
                                    hide-details="auto" clearable
                                    :error="form.errors.has('IdPuntoCarga')"
                                    :error-messages="form.errors.get('IdPuntoCarga')"
                                    :loading="form.busy"
                                    :readonly="!isCreate"
                                    @change="onPuntoCargaChange"
                                ></v-autocomplete>

                                    <!-- Input con el IdPuntoCarga cuando isCreate es false -->
                                <!-- <v-text-field
                                    v-else
                                    label="ID Punto Carga"
                                    v-model.number="form.IdPuntoCarga"
                                    readonly
                                ></v-text-field> -->
                            </v-col>

                             <!-- Botón para abrir BienInsumo -->
                            <template v-if="showFarmBtnI && form.IdPuntoCarga === 5">
                                <v-col cols="2" md="2" sm="3" class="text-left" >
                                    <v-btn color="primary" @click="openBuscarInsumo" fab small hide-details
                                    :disabled="!form.IdPuntoCarga">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>

                                    <BuscarInsumo ref="BuscarInsumo" @select="handleBuscarInsumo" hide-details
                                    :closeAfterSelect="false" :insumospuntocarga="form.insumospuntocarga" />
                                </v-col>
                            </template>
                            <template v-if="showFarmBtn && [2, 3, 11, 20, 21, 22, 23, 2040].includes(form.IdPuntoCarga)">
                                <v-col cols="2" md="2" sm="2" class="text-left" >
                                    <v-btn color="primary" @click="openBuscarServicio" fab small hide-details
                                    :disabled="!form.IdPuntoCarga">
                                        <v-icon>mdi-magnify</v-icon>
                                    </v-btn>

                                    <BuscarServicio ref="BuscarServicio" @select="handleBuscarServicio" hide-details
                                    :closeAfterSelect="false" :serviciospuntocarga="form.serviciospuntocarga"
                                    :IdPuntoCarga="form.IdPuntoCarga"/>  <!--  -->
                                </v-col>
                            </template>

                            <template v-if="isShow">
                                <v-col cols="12" md="2" sm="2" class="text-right">
                                    <v-btn dark color="error" :block="$vuetify.breakpoint.xsOnly" :loading="form.busy"  @click="generatePDF()"><v-icon>mdi-file-pdf-box</v-icon> Exportar</v-btn>
                                </v-col>
                            </template>
                            <!-- Detalles -->
                            <v-col cols="12">
                                <v-data-table dense
                                    :items="form.Detalles"
                                    :headers="headers"
                                    disable-sort
                                    disable-pagination
                                    hide-default-footer
                                    class="elevation-2 mt-2 rounded"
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
                                        <v-btn text small @click="removeDetalle(item)"><v-icon small color="error">mdi-delete</v-icon></v-btn>
                                    </template>
                                </v-data-table>
                            </v-col>
                        </v-row>
            </v-card-text>
        </template>
    </CDataForm>
</template>

<script>

import BuscarServicio from './BuscarServicio.vue'
import BuscarInsumo from './BuscarInsumo.vue'

export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true,
        },
    },
    //ULTIMO CAMBIO
    components: {
        BuscarServicio,
        BuscarInsumo,
    },

    data() {
    return{
        disabledForm: true,
        ocultoetiquetas: true,
        title: "PAQUETES / KITS",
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
            serviciospuntocarga: [],
            insumospuntocarga: [],
            //CodigoDet: null, EL CODIGO DE CADA SERVICIO - BIEN O INSUMO
            Detalles: [],

            idTipoFinanciamiento: 1, //tabla 01
            // FechaCreacion: null, //TABLA 01
            idUsuario: null,
            idEstado: -1,
            TipoPaquete: 2,

        }),

        headers: [

                // { text: '', value: 'select', width: 40 },
                // { text: "Pto Carga", value: "idPuntoCarga", sortable: false, "width": "6rem", align: 'center' }, //PARA DETALLES
                { text: "Código", value: "CodigoDet", sortable: false, "width": "6rem", align: 'center' },
                { text: "Nombre Producto", value: "nombreProducto", sortable: false },
                { text: "Cantidad", value: "Cantidad", sortable: false, "width": "4rem", align: 'center' },
                { text: "Precio", value: "Precio", sortable: false, "width": "6rem", align: 'center' },
                { text: "Importe", value: "Importe", sortable: false, "width": "6rem", align: 'center' },
                { text: "Acciones", value: "Acciones", sortable: false, "width": "30px" }
            ],
        }
    },
    computed: {

        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
        disabled() {
            return ['delete', 'show', 'edit'].includes(this.action)
        },
        isCreate() {
            return this.action === 'create';
        },
        isEdit() {
            return this.action === 'edit';
        },
        isShow() {
            return this.action === 'show';
        },
        isDelete() {
            return this.action === 'delete';
        },
        icon() {
            return this.action === 'create' ? 'mdi-package' : 'mdi-package';
        },
        showFarmBtn() {
            return this.isCreate || this.isEdit
        },
        showFarmBtnI() {
            return this.isCreate || this.isEdit
        },
    },

    methods: {

        generatePDF() {
            window.open(`/common/factcatalogopaquete/${this.form.idFactPaquete}/paquete`, '_blank')
        },



        openBuscarServicio() {
            this.$refs.BuscarServicio.open()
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

        handleBuscarServicio(item) {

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
                CodigoDet: item.CodigoDet,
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
                detalle.nombreProducto === item.nombreProducto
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
                CodigoDet: item.CodigoDet,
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

                // Validar que el campo Codigo tenga un máximo de 10 caracteres
                if (this.form.Codigo && this.form.Codigo.length > 10) {
                    this.$toast('error', 'El Código no puede tener más de 10 caracteres.');
                    return; // Salir del método para evitar el envío del formulario
                }
                // Validar que el campo Codigo tenga un máximo de 10 caracteres
                if (this.form.Descripcion && this.form.Descripcion.length > 100) {
                    this.$toast('error', 'El Nombre del Paquete debe tener menos de 100 caracteres.');
                    return; // Salir del método para evitar el envío del formulario
                }
                if ((this.isEdit || this.isCreate) && this.form.Detalles.length < 1) {
                    this.$toast('error', 'Debes agregar Servicios o Insumos');
                    return;
                }
                // Validación: verificar que todas las cantidades sean mayores que cero o sean nulas
                for (const item of this.form.Detalles) {
                    if (item.Cantidad !== null && item.Cantidad <= 0) {
                        this.$toast('error', 'La cantidad debe ser mayor que cero');
                        return; // Si hay una cantidad inválida, no procede con la solicitud
                    }
                }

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
                if (error.response && error.response.data && error.response.data.error) {
                    // Mostrar mensaje específico del backend
                    this.$toast('error', error.response.data.error);
                } else {
                    // Mensaje de error genérico
                    this.$toast('error', 'Ocurrió un error al procesar la solicitud');
                }
                //this.$toast('error', 'Codigo o Nombre del Paquete ya existen') Falta solucionar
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

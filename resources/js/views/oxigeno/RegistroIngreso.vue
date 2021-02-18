<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Registro de ingreso de oxígeno</h4>
                <hr>
            </v-col>
        </v-row>

        <!--        Inicio: Busqueda    -->
        <v-row>
            <v-col cols="4" class="align-items-end">
                <v-select
                    hide-details
                    single-line
                    dense
                    filled
                    label="Filtrar por"
                    v-model="opcionBusquedaSelect"
                    :items="opcionesBusqueda"
                    item-value="id"
                    item-text="nombre"
                    persistent-hint
                ></v-select>
            </v-col>

            <v-col cols="4" class="py-0" v-if="mostrarBusquedaTipoMovimiento">
                <v-select
                    v-model="searchValue"
                    item-text="descripcion"
                    item-value="id"
                    :items="tiposMovimiento"
                    label="Seleccione tipo de ingreso:"
                >
                </v-select>
            </v-col>

            <v-col cols="4" class="py-0" v-if="mostrarBusquedaTipoContenedor">
                <v-select
                    v-model="searchValue"
                    item-text="descripcion"
                    item-value="id"
                    :items="tiposContenedor"
                    label="Seleccione tipo de contenedor:"
                >
                </v-select>
            </v-col>

            <v-col cols="4" class="py-0" v-if="mostrarBusquedaFecha">
                <v-text-field
                    type="date"
                    v-model="searchValue"
                    label="Ingrese fecha:"
                />
            </v-col>

            <v-col cols="4" class="py-0" v-if="mostrarBusquedaSerie">
                <v-text-field
                    type="text"
                    v-model="searchValue"
                    label="Ingrese serie:"
                />
            </v-col>

            <v-col cols="2" class="">
                <v-btn depressed color="primary" :loading="loading" @click="buscarMovimiento()" title="Buscar">
                    <i class="fa fa-search"></i>
                </v-btn>

                <v-btn color="primary" :loading="loading" @click="searchValue = null; buscarMovimiento()"
                       title="Limpiar">
                    <v-icon>mdi-refresh</v-icon>
                </v-btn>
            </v-col>

            <v-col cols="2">
                <v-btn depressed color="success" class="float-right text-xs" :loading="loading"
                       @click="registrarMovimientoForm()">
                    <i class="fa fa-plus"></i> &nbsp; Registrar
                </v-btn>
            </v-col>
        </v-row>
        <!--        Fin: Busqueda    -->

        <!--    Inicio: Tabla de resultados -->
        <v-card>
            <v-card-text class="pb-0">
                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    loading-text="Cargando..."
                    class="elevation-1"
                    disable-pagination
                    :hide-default-footer="true"
                >
                    <template v-slot:item.actions="{ item }">
                        <v-btn
                            :loading="loading"
                            title="Ver"
                            color="primary" fab x-small dark @click="verMovimientoForm(item)">
                            <v-icon>mdi-eye</v-icon>
                        </v-btn>

                        <v-btn v-if="item.estado==='ACTIVO' && item.id_tipo_movimiento!=4"
                               :loading="loading"
                               title="Dar de baja"
                               color="red lighten-2" fab dark x-small @click="darBaja(item)">
                            <v-icon>mdi-arrow-down</v-icon>
                        </v-btn>

                    </template>
                </v-data-table
                >
                <v-row>
                    <v-col cols="4" sm="3">
                        <v-select
                            v-model="pageSize"
                            :items="pageSizes"
                            label="Elementos por página"
                            @change="handlePageSizeChange"
                        ></v-select>
                    </v-col>

                    <v-col cols="12" sm="9">
                        <v-pagination
                            v-model="page"
                            :length="totalPages"
                            total-visible="7"
                            next-icon="mdi-menu-right"
                            prev-icon="mdi-menu-left"
                            @input="handlePageChange"
                            class="align-content-end"
                        ></v-pagination>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
        <!--    Fin: Tabla de resultados -->

        <!--        Inicio Modal: Movimiento-->
        <v-row justify="center" ref="dialogMovimiento">
            <v-dialog
                v-model="dialogMovimiento"
                fullscreen
                persistent
                hide-overlay
                transition="dialog-bottom-transition"
            >
                <v-card>
                    <v-toolbar
                        dark
                        color="primary"
                    >
                        <v-btn
                            icon
                            dark
                            @click="dialogMovimiento = false"
                        >
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                        <v-toolbar-title>{{
                                this.operacion.charAt(0).toUpperCase() + this.operacion.slice(1)
                            }}
                        </v-toolbar-title>
                        <v-spacer></v-spacer>
                        <v-toolbar-items>
                            <v-btn
                                v-if="operacion=='registrar'"
                                dark
                                text
                                @click="registrarMovimientoForm()"
                            >
                                <v-icon>mdi-refresh</v-icon>
                            </v-btn>

                            <v-btn
                                dark
                                text
                                :loading="loading"
                                @click="storeMovimiento()"
                            >
                                Guardar
                            </v-btn>
                        </v-toolbar-items>
                    </v-toolbar>

                    <div class="row ml-2 mr-2">
                        <div class="col-12">

                            <!--                        Formulario de movimiento-->
                            <v-form ref="movimientoform">
                                <div class="row">
                                    <div class="col-sm-12 col-md-12 my-0 pb-0">
                                        <v-select
                                            v-model="movimiento.id_tipo_movimiento"
                                            :error-messages="errors.id_tipo_movimiento"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="tiposMovimiento"
                                            label="Seleccione tipo de ingreso:"
                                            class="mt-0 pt-0"
                                        >
                                        </v-select>
                                    </div>

                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <v-text-field
                                            v-if="mostrarGuiaRemisionField"
                                            v-model="movimiento.guia_remision"
                                            :error-messages="errors.guia_remision"
                                            label="Guía de remisión"
                                            class="my-0 py-0"
                                        />

                                        <v-text-field
                                            v-if="mostrarComprobanteField"
                                            v-model="movimiento.comprobante"
                                            :error-messages="errors.comprobante"
                                            label="Comprobante"
                                            class="my-0 py-0"
                                        />

                                        <v-text-field
                                            v-if="mostrarOrdenCompraField"
                                            v-model="movimiento.orden_compra"
                                            :error-messages="errors.orden_compra"
                                            label="Orden de compra"
                                            class="my-0 py-0"
                                        />

                                        <v-text-field
                                            v-if="mostrarPpaField"
                                            v-model="movimiento.ppa"
                                            :error-messages="errors.ppa"
                                            label="PPA"
                                            class="my-0 py-0"
                                        />

                                        <v-text-field
                                            v-if="mostrarGuiaSigaField"
                                            v-model="movimiento.guia_siga"
                                            :error-messages="errors.guia_siga"
                                            label="Guía SIGA (PECOSA)"
                                            class="my-0 py-0"
                                        />

                                        <v-text-field
                                            v-if="mostrarGuiaProduccionField"
                                            v-model="movimiento.guia_produccion"
                                            :error-messages="errors.guia_produccion"
                                            label="Guía interna de producción"
                                            class="my-0 py-0"
                                        />
                                    </div>
                                </div>


                                <div class="row">
                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <v-select
                                            v-model="movimiento.id_contenedor"
                                            :error-messages="errors.id_contenedor"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="contenedores"
                                            label="Seleccione contenedor a re-abastecer:"
                                            class="mt-0 pt-0"
                                        >
                                        </v-select>
                                    </div>

                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <v-text-field
                                            type="number"
                                            v-model="movimiento.cantidad"
                                            :error-messages="errors.cantidad"
                                            label="Cantidad a re-abastecer (m3)"
                                            class="my-0 py-0"
                                        />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 my-0 py-0">
                                        <v-switch
                                            v-if="mostrarMoverOrigenField"
                                            :error-messages="errors.mover_origen"
                                            v-model="movimiento.mover_origen"
                                            :label="labelMoverOrigenField"
                                        ></v-switch>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <p><strong>Datos del proveedor de oxígeno:</strong></p>
                                        <hr>

                                        <v-select
                                            v-model="movimiento.id_tipo_propietario"
                                            :error-messages="errors.id_tipo_propietario"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="tiposPropietario"
                                            label="Seleccione tipo de proveedor de oxígeno: *"
                                            class="mt-0 pt-0"
                                        ></v-select>
                                    </div>

                                    <!--                                    :disabled="bloquearBotonBuscarRUC"-->
                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <p><strong>&nbsp;</strong></p>
                                        <v-btn block color="primary"
                                               @click="abrirDialogoPropietario()"
                                               :disabled="true"
                                        >Buscar RUC
                                        </v-btn>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <v-text-field
                                            v-model="movimiento.n_iden_propietario"
                                            :error-messages="errors.n_iden_propietario"
                                            :disabled="bloquearTipoPropietario"
                                            label="N° RUC: *"
                                            required
                                        />
                                    </div>

                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <v-text-field
                                            v-model="movimiento.nom_propietario"
                                            :error-messages="errors.nom_propietario"
                                            :disabled="bloquearTipoPropietario"
                                            label="Razón Social: *"
                                            required
                                        />
                                    </div>
                                </div>

                            </v-form>
                        </div>
                    </div>

                </v-card>
            </v-dialog>
        </v-row>
        <!--        Fin Modal: Movimiento-->


        <modal-ver-movimiento
            :showModal.sync="dialogVerMovimiento"
            :idMovimiento.sync="idMovimientoVer"
        ></modal-ver-movimiento>

    </div>
</template>

<script>
import ModalVerMovimiento from "./ModalVerMovimiento";

export default {
    components: {
        ModalVerMovimiento
    },
    data: () => ({
        operacion: '',
        tiposMovimiento: [],
        tiposContenedor: [],
        contenedores: [],
        tiposPropietario: [],
        movimiento: {
            id_tipo_movimiento: null,
            observacion: null,
            cantidad: null,
            mover_origen: null,
            id_tipo_propietario: null,
            n_iden_propietario: null,
            nom_propietario: null,
            guia_siga: null,
            guia_remision: null,
            guia_produccion: null,
            comprobante: null,
            orden_compra: null,
            ppa: null,

        },

        // Errores
        errors: [],

        // Modals
        dialogMovimiento: false,
        dialogVerMovimiento: false,
        idMovimientoVer: null,

        // Tabla & busqueda
        page: 1,
        totalPages: 0,
        pageSize: 9,
        pageSizes: [3, 6, 9],
        searchValue: '',
        opcionesBusqueda: [],
        opcionBusquedaSelect: null,
        headers: [],
        items: [],
        loading: false,
        primeraBusqueda: false,
    }),
    computed: {
        mostrarBusquedaTipoMovimiento() {
            return (this.opcionBusquedaSelect != null && this.opcionBusquedaSelect === 'tipo_movimiento');
        },

        mostrarBusquedaTipoContenedor() {
            return (this.opcionBusquedaSelect != null && this.opcionBusquedaSelect === 'tipo_contenedor');
        },

        mostrarBusquedaFecha() {
            return (this.opcionBusquedaSelect != null && this.opcionBusquedaSelect === 'fecha');
        },

        mostrarBusquedaSerie() {
            return (this.opcionBusquedaSelect != null && this.opcionBusquedaSelect === 'serie');
        },

        mostrarMoverOrigenField() {
            if (this.movimiento.id_contenedor != null)
            {
                let contenedor = this.contenedores.find(contenedor => contenedor.id === this.movimiento.id_contenedor);
                return contenedor.es_origen == 0;
            }
        },

        labelMoverOrigenField() {
            if (this.movimiento.id_contenedor != null)
            {
                let contenedor = this.contenedores.find(contenedor => contenedor.id === this.movimiento.id_contenedor);
                let texto = "Actualmente este bien contenedor se encuentra en '"+contenedor.ubicacion_actual+"', ¿Desea mover a origen?";
                return texto;
            }
        },

        mostrarGuiaRemisionField() {
            return (this.movimiento.id_tipo_movimiento == 1 || this.movimiento.id_tipo_movimiento == 2 || this.movimiento.id_tipo_movimiento == 3);
        },

        mostrarComprobanteField() {
            return (this.movimiento.id_tipo_movimiento == 1);
        },

        mostrarOrdenCompraField() {
            return (this.movimiento.id_tipo_movimiento == 1);
        },

        mostrarPpaField() {
            return (this.movimiento.id_tipo_movimiento == 1 || this.movimiento.id_tipo_movimiento == 2 || this.movimiento.id_tipo_movimiento == 3);
        },

        mostrarGuiaSigaField() {
            return (this.movimiento.id_tipo_movimiento == 2 || this.movimiento.id_tipo_movimiento == 3);
        },

        mostrarGuiaProduccionField() {
            return (this.movimiento.id_tipo_movimiento == 4);
        },

        bloquearTipoPropietario() {
            return (this.movimiento.id_tipo_propietario != 2);
        },

        bloquearBotonBuscarRUC() {
            return (this.movimiento.id_tipo_propietario != 2);
        }
    },
    mounted() {
        this.inicializar()
    },
    watch: {
        'movimiento.id_tipo_propietario': {
            handler: function (val, oldVal) {
                if (val == 1 && this.operacion === 'registrar') {
                    this.movimiento.n_iden_propietario = '20230089630';
                    this.movimiento.nom_propietario = 'HOSPITAL GENERAL DE JAÉN';
                } else {
                    this.movimiento.n_iden_propietario = '';
                    this.movimiento.nom_propietario = '';
                }
            }
        },

        'movimiento.id_contenedor': {
            handler: function (val, oldVal) {
                if (val != null) {

                    // Calcular monto maximo de disponibilidad
                    let contenedor = this.contenedores.find(contenedor => contenedor.id === val);
                    this.movimiento.cantidad = contenedor.capacidad - contenedor.disponibilidad;
                }
            }
        },
    },
    methods: {
        inicializar() {
            this.configurarVentanaBusqueda();
            this.getTiposMovimiento();
            this.getTiposContenedor();
            this.getTiposPropietario();
            this.buscarMovimiento();
        },

        resetValidation() {
            if (this.$refs.movimientoform != undefined) {
                this.$refs.movimientoform.resetValidation();
            }
        },

        handlePageChange(value) {
            this.page = value;
            this.buscarContenedor();
        },
        handlePageSizeChange(size) {
            this.pageSize = size;
            this.page = 1;
            this.buscarContenedor();
        },
        swalMessage(message, title = "Advertencia!", icon = "warning") {
            Swal.fire({
                title: title,
                text: message,
                icon: icon,
                confirmButtonText: "Ok",
            });
        },

        configurarVentanaBusqueda() {
            this.headers = [
                {
                    text: "ID#",
                    align: "start",
                    sortable: false,
                    value: "id",
                },
                {text: "Consumo", value: "tipo_movimiento.descripcion"},
                {text: "Cant. (m3)", value: "cantidad"},
                {text: "Fecha", value: "fecha_des"},
                {text: "Hora", value: "hora_des"},
                {text: "Contenedor (Tipo)", value: "contenedor.tipo_contenedor.descripcion"},
                {text: "Contenedor (Serie)", value: "contenedor.serie"},
                {text: "Estado", value: "estado"},
                {text: "", value: "actions", sortable: false},
            ];
            this.opcionesBusqueda = [
                {id: "tipo_movimiento", nombre: "Tipo de ingreso"},
                {id: "tipo_contenedor", nombre: "Tipo de contenedor"},
                {id: "fecha", nombre: "Fecha"},
                {id: "serie", nombre: "Serie"},
            ];

            this.opcionBusquedaSelect = "tipo_movimiento";

            this.page = 1;
            this.totalPages = 0;
            this.items = [];
        },
        buscarMovimiento() {
            this.loading = true;
            axios
                .post('/api/oxigeno/movimiento/search', {
                    tipo: this.opcionBusquedaSelect,
                    parametro: this.searchValue,
                    page: this.page,
                    pagesize: this.pageSize,
                    movimiento: 'E'
                })
                .then(({data}) => {
                    console.log(data);
                    if (data.message === "OK") {
                        this.items = data.respuesta.data;
                        this.totalPages = data.respuesta.last_page;
                    } else {
                        if (this.primeraBusqueda) {
                            this.items = [];
                            Toast.fire({icon: "error", title: data.message});
                        }
                    }
                    this.primeraBusqueda = true;
                    this.loading = false;
                })
                .catch((error) => {
                    Toast.fire({
                        icon: "error",
                        title: error.response.data.message,
                    });

                    if (error.response.status == 422) {
                        this.errors = error.response.data.errors;
                    }
                });
        },
        getTiposMovimiento() {
            axios.post('/api/oxigeno/tipo_movimiento/select', {tipo: 'E'}).then(({data}) => {
                this.tiposMovimiento = data;
            });
        },
        getTiposContenedor() {
            axios.post('/api/oxigeno/tipo_contenedor/select').then(({data}) => {
                this.tiposContenedor = data;
            });
        },
        getTiposPropietario() {
            axios.post('/api/oxigeno/tipo_propietario/select', {tipo: 'I'}).then(({data}) => {
                this.tiposPropietario = data;
            });
        },
        getContenedores() {
            axios.post('/api/oxigeno/contenedor/select', {consulta: 'I'}).then(({data}) => {
                this.contenedores = data;
            });
        },

        reiniciarForm() {
            if (this.$refs.movimientoform != undefined) {
                this.$refs.movimientoform.resetValidation();
            }

            for (var key in this.movimiento) {
                this.movimiento[key] = null;
            }

            this.movimiento.mover_origen = false;

            this.errors = [];

            // Cada vez que se registra, la lista de contenedores puede cambiar
            this.getContenedores();
        },

        registrarMovimientoForm() {
            this.operacion = 'registrar';
            this.reiniciarForm();
            this.dialogMovimiento = true;
        },

        verMovimientoForm(item) {
            this.operacion = "ver";
            this.idMovimientoVer = item.id;
            this.dialogVerMovimiento = true;
        },

        storeMovimiento() {
            this.loading = true;
            let url = "/api/oxigeno/movimiento/ingreso/store";
            axios.post(url, {
                movimiento: this.movimiento,
                IdEmpleado: this.$store.getters.GET_USER_ID
            })
                .then(({data}) => {
                    if (data.status === 200) {
                        this.toastSuccess(data.message);
                        this.dialogMovimiento = false;
                        this.buscarMovimiento();
                    } else {
                        this.swalMessage(data.message, "Error", "error");
                    }
                })
                .catch((error) => {
                    if (error.response.status == 422) {
                        this.errors = error.response.data.errors;
                    } else {
                        this.toastError(error.response.data.message);
                    }
                })
                .finally(() => {
                    this.loading = false;
                });
        },

        darBaja(item) {
            let mensaje = "";
            mensaje += "¿Está seguro de dar de baja este registro?\n";
            mensaje += "Se revertirán los ingreso y ubicaciones del contenedor de oxígeno. \n";
            mensaje += "Indique motivo: \n";
            let motivo = prompt(mensaje);
            if (motivo) {
                this.loading = true;
                axios.post('/api/oxigeno/movimiento/ingreso/baja', {
                    id: item.id,
                    IdEmpleado: this.$store.getters.GET_USER_ID,
                    observacion: motivo
                })
                    .then(({data}) => {
                        if (data.status === 200) {
                            Toast.fire({icon: "success", title: data.message});
                            this.buscarMovimiento();
                        } else {
                            this.swalMessage(data.message, "Error", "error");
                        }
                    })
                    .finally(() => {
                        this.loading = false;
                    });
            }
        },



        // *************************************************
        // TOAST
        toastError(message) {
            Toast.fire({
                icon: "error",
                title: message,
            });
        },
        toastSuccess(message) {
            Toast.fire({
                icon: "success",
                title: message,
            });
        }
    }
}
</script>

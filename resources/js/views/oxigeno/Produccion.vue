<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Producción</h4>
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

            <v-col cols="4" class="py-0" v-if="mostrarBusquedaFecha">
                <v-text-field
                    type="date"
                    v-model="searchValue"
                    label="Ingrese fecha:"
                />
            </v-col>

            <v-col cols="2" class="">
                <v-btn depressed color="primary" :loading="loading" @click="buscarProduccion()" title="Buscar">
                    <i class="fa fa-search"></i>
                </v-btn>

                <v-btn color="primary" :loading="loading" @click="searchValue = null; buscarProduccion()"
                       title="Limpiar">
                    <v-icon>mdi-refresh</v-icon>
                </v-btn>
            </v-col>

            <v-col cols="2">
                <v-btn depressed color="success" class="float-right text-xs" :loading="loading"
                       @click="registrarProduccionForm()">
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
                            color="primary" fab x-small dark @click="generarGuiaPdf(item)">
                            <v-icon>mdi-eye</v-icon>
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
        <v-row justify="center" ref="dialogProduccion">
            <v-dialog
                v-model="dialogProduccion"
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
                            @click="dialogProduccion = false"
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
                                @click="registrarProduccionForm()"
                            >
                                <v-icon>mdi-refresh</v-icon>
                            </v-btn>

                            <v-btn
                                dark
                                text
                                :loading="loading"
                                @click="storeProduccion()"
                            >
                                Guardar
                            </v-btn>
                        </v-toolbar-items>
                    </v-toolbar>

                    <div class="row ml-2 mr-2">
                        <div class="col-12">

                            <!--                        Formulario de movimiento-->
                            <v-form ref="produccionform">

                                <div class="row">
                                    <div class="col-sm-12 col-md-6 mb-0 pb-0">
                                        <v-select
                                            v-model="produccion.id_contenedor"
                                            :error-messages="errors.id_contenedor"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="plantas"
                                            label="Seleccione planta productora"
                                            class="mt-0 pt-0"
                                        >
                                        </v-select>
                                    </div>


                                    <div class="col-sm-12 col-md-6 mb-0 pb-0">
                                        <v-text-field
                                            v-model="produccion.registro_sanitario"
                                            :error-messages="errors.registro_sanitario"
                                            label="Registro sanitario (Opcional)"
                                            class="my-0 py-0"
                                        />
                                    </div>
                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <v-text-field
                                            v-model="produccion.responsable_planta"
                                            :error-messages="errors.responsable_planta"
                                            label="Responsable de planta"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                    <div class="col-sm-12 col-md-6 my-0 py-0">
                                        <v-text-field
                                            v-model="produccion.quimico_responsable"
                                            :error-messages="errors.quimico_responsable"
                                            label="Químico responsable"
                                            class="my-0 py-0"
                                        />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 col-md-6 mb-0 pb-0">
                                        <v-select
                                            v-model="id_contenedor"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="contenedores"
                                            label="Seleccione cilindro/red a re-abastecer:"
                                            class="mt-0 pt-0"
                                        >
                                        </v-select>
                                    </div>
                                    <div class="col-sm-12 col-md-6 mb-0 pb-0" v-if="!mostrarProduccionRed">
                                        <v-btn block color="primary"
                                               @click="agregarDetalle()"
                                        >
                                            <v-icon>mdi-plus</v-icon>
                                        </v-btn>
                                    </div>

                                    <div class="col-sm-12 col-md-6 mb-0 pb-0" v-if="mostrarProduccionRed">
                                        <v-text-field
                                            v-model="produccion.cantidad_llenado"
                                            :error-messages="errors.cantidad_llenado"
                                            label="Cantidad de m3 producidos:"
                                            class="my-0 py-0"
                                        />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 col-md-12 my-0 py-0">
                                        <v-data-table
                                            :headers="headers_detail"
                                            :items="items_detail"
                                            :items-per-page="5"
                                            class="elevation-1"
                                        >

                                            <template v-slot:item.actions="{ item }">
                                                <v-btn v-if="item.estado == 1"
                                                       title="Remover detalle"
                                                       color="primary" fab x-small dark @click="removerDetalle(item)">
                                                    <v-icon>mdi-close</v-icon>
                                                </v-btn>
                                            </template>

                                        </v-data-table>
                                    </div>
                                </div>

                            </v-form>
                        </div>
                    </div>

                </v-card>
            </v-dialog>
        </v-row>


    </div>
</template>

<script>

export default {
    components: {
    },
    data: () => ({
        operacion: '',
        contenedores: [],
        plantas: [],
        id_contenedor: null,
        produccion: {
            'id': null,
            'id_contenedor': null,
            'lote': null,
            'fecha': null,
            'hora': null,
            'responsable_planta': null,
            'quimico_responsable': null,
            'cantidad_llenado': null,
            'estado': null
        },


        // Errores
        errors: [],

        // Modals
        dialogProduccion: false,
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

        // Tabla detalle headers
        headers_detail: [],
        items_detail: [],
    }),
    computed: {

        mostrarBusquedaFecha() {
            return (this.opcionBusquedaSelect != null && this.opcionBusquedaSelect === 'fecha');
        },

        mostrarProduccionRed()
        {
            return this.id_contenedor == 1;
        }

    },
    mounted() {
        this.inicializar()
    },
    watch: {
    },
    methods: {
        inicializar() {
            this.configurarVentanaBusqueda();
            this.buscarProduccion();
        },

        resetValidation() {
            if (this.$refs.produccionform != undefined) {
                this.$refs.produccionform.resetValidation();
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
                {text: "Lote", value: "lote"},
                {text: "Fecha", value: "fecha_des"},
                {text: "Hora", value: "hora_des"},
                {text: "Resp. Planta", value: "responsable_planta"},
                {text: "Resp. Químico Farm.", value: "quimico_responsable"},
                {text: "Cant. m3", value: "cantidad_llenado"},
                {text: "Estado", value: "estado_des"},
                {text: "", value: "actions", sortable: false},
            ];

            this.headers_detail = [
                {
                    text: "ID#",
                    align: "start",
                    sortable: false,
                    value: "id",
                },
                {text: "Tipo", value: "tipo_contenedor.descripcion"},
                {text: "Material", value: "material"},
                {text: "Capacidad", value: "capacidad"},
                {text: "Serie", value: "serie"},
                {text: "Tipo Prop", value: "tipo_propietario.descripcion"},
                {text: "", value: "actions", sortable: false},
            ];

            this.opcionesBusqueda = [
                {id: "fecha", nombre: "Fecha"},
            ];

            this.opcionBusquedaSelect = "fecha";

            this.page = 1;
            this.totalPages = 0;
            this.items = [];
            this.items_detail = [];
        },
        buscarProduccion() {
            this.loading = true;
            axios
                .post('/api/oxigeno/produccion/search', {
                    tipo: this.opcionBusquedaSelect,
                    parametro: this.searchValue,
                    page: this.page,
                    pagesize: this.pageSize,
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

        getPlantas() {
            axios.post('/api/oxigeno/contenedor/select', {consulta: 'IP'}).then(({data}) => {
                this.plantas = data;
            });
        },


        getContenedores() {
            axios.post('/api/oxigeno/contenedor/select', {consulta: 'IPR'}).then(({data}) => {
                this.contenedores = data;
            });
        },

        reiniciarForm() {
            if (this.$refs.produccionform != undefined) {
                this.$refs.produccionform.resetValidation();
            }

            for (var key in this.produccion) {
                this.produccion[key] = null;
            }

            this.errors = [];
            this.id_contenedor = null;

            // Cada vez que se registra, la lista de contenedores puede cambiar
            this.getPlantas();
            this.getContenedores();
        },

        registrarProduccionForm() {
            this.operacion = 'registrar';
            this.reiniciarForm();
            this.dialogProduccion = true;
        },

        removerDetalle(item) {
            let verificarContenedor = this.items_detail.findIndex(contenedor => contenedor.id === item.id_contenedor);
            this.items_detail.splice(verificarContenedor, 1);
        },


        agregarDetalle() {
            if(this.id_contenedor != null)
            {
                let contenedor = this.contenedores.find(contenedor => contenedor.id === this.id_contenedor);
                // Buscar en contenedores agregados
                let verificarContenedor = this.items_detail.find(contenedor => contenedor.id === this.id_contenedor);
                if(verificarContenedor == null)
                {
                    this.items_detail.push(contenedor);
                } else
                {
                    this.swalMessage("El contenedor ya ha sido agregado a la lista", "Error", "error");
                }

            }
        },

        storeProduccion() {
            this.loading = true;

            // Validar que haya elementos
            if (this.mostrarProduccionRed == false && this.items_detail.length <=0)
            {
                this.swalMessage("Debe indicar que cilindros serán llenados  con oxígeno", "Error", "error");
                this.loading = false;
                return;
            }

            let url = "/api/oxigeno/produccion/store";
            axios.post(url, {
                produccion: this.produccion,
                contenedores: this.items_detail,
                id_contenedor_red: this.id_contenedor,
                IdEmpleado: this.$store.getters.GET_USER_ID
            })
                .then(({data}) => {
                    if (data.status === 200) {
                        this.toastSuccess(data.message);
                        this.dialogProduccion = false;
                        this.buscarProduccion();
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

        generarGuiaPdf(item) {
            window.open(
                `/oxigeno/produccion/guia/pdf/${item.id}`,
                "_blank"
            );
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

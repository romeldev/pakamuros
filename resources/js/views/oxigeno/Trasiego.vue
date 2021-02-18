<template>
    <div class="container">
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Trasiego</h4>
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
                <v-btn depressed color="primary" :loading="loading" @click="buscarTrasiego()" title="Buscar">
                    <i class="fa fa-search"></i>
                </v-btn>

                <v-btn color="primary" :loading="loading" @click="searchValue = null; buscarTrasiego()"
                       title="Limpiar">
                    <v-icon>mdi-refresh</v-icon>
                </v-btn>
            </v-col>

            <v-col cols="2">
                <v-btn depressed color="success" class="float-right text-xs" :loading="loading"
                       @click="registrarTrasiegoForm()">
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
                            title="Ver detalle"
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
        <v-row justify="center" ref="dialogTrasiego">
            <v-dialog
                v-model="dialogTrasiego"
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
                            @click="dialogTrasiego = false"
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
                                @click="registrarTrasiegoForm()"
                            >
                                <v-icon>mdi-refresh</v-icon>
                            </v-btn>

                            <v-btn
                                dark
                                text
                                :loading="loading"
                                @click="storeTrasiego()"
                            >
                                Guardar
                            </v-btn>
                        </v-toolbar-items>
                    </v-toolbar>

                    <div class="row ml-2 mr-2">
                        <div class="col-12">

                            <!--                        Formulario de movimiento-->
                            <v-form ref="trasiegoform">

                                <div class="row">
                                    <div class="col-sm-12 col-md-12 mt-2 mb-0 pb-0">
                                        <v-alert color="blue-grey lighten-5">Solo se muestran cilindros que se
                                            encuentren en almacén, con cantidad (m3) menor a su capacidad.
                                        </v-alert>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-sm-12 col-md-6 mb-0 pb-0">
                                        <v-autocomplete
                                            :error-messages="errors.id_contenedor"
                                            v-model="trasiego.id_contenedor"
                                            item-value="id"
                                            item-text="descripcion"
                                            :items="cilindros"
                                            label="Seleccione cilindro a llenar"
                                            class="mt-0 pt-0"
                                        >
                                        </v-autocomplete>
                                    </div>


                                    <div class="col-sm-12 col-md-3 mb-0 pb-0">
                                        <v-text-field
                                            v-model="cantidadMaximaLlenar"
                                            label="Máxima cantidad de litros a llenar: "
                                            :disabled="true"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                    <div class="col-sm-12 col-md-3 mb-0 pb-0">
                                        <v-text-field
                                            v-model="cantidadLlenada"
                                            label="Cantidad llenada (litros): "
                                            :disabled="true"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                </div>

                                <div class="row">
                                    <div class="col-sm-12 col-md-6 mb-0 pb-0">
                                        <v-autocomplete
                                            v-model="id_contenedor"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="contenedores"
                                            label="Cilindros abastecedores"
                                            class="mt-0 pt-0"
                                        >
                                        </v-autocomplete>
                                    </div>

                                    <div class="col-sm-12 col-md-6 mb-0 pb-0">
                                        <v-btn block color="primary" :loading="loadingAgregarDetalle"
                                               @click="agregarDetalle()"
                                        >
                                            <v-icon>mdi-plus</v-icon>
                                        </v-btn>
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
                                                       color="primary" fab x-small dark @click="removerDetalle(item)"
                                                       :loading="loadingRemoverDetalle">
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
    components: {},
    data: () => ({
        operacion: '',
        contenedores: [],
        id_contenedor: null,
        cantidadMaximaLlenar: 0,
        cantidadLlenada: 0,

        cilindros: [],

        trasiego: {
            "id": null,
            "id_contenedor": null,
            "fecha": null,
            "hora": null,
            "estado": null
        },


        // Errores
        errors: [],

        // Modals
        dialogTrasiego: false,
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

        // Botoenes
        loadingAgregarDetalle: false,
        loadingRemoverDetalle: false
    }),
    computed: {
        mostrarBusquedaFecha() {
            return (this.opcionBusquedaSelect != null && this.opcionBusquedaSelect === 'fecha');
        },
    },
    mounted() {
        this.inicializar()
    },
    watch: {
        'trasiego.id_contenedor': {
            handler: function (val, oldVal) {
                this.getCilindrosAbastecedores();
                this.calcularcantidadMaximaLlenar();
            }
        },
    },
    methods: {
        inicializar() {
            this.configurarVentanaBusqueda();
            this.buscarTrasiego();
        },

        calcularcantidadMaximaLlenar()
        {
            if (this.trasiego.id_contenedor != null)
            {
                let contenedor = this.cilindros.find(contenedor => contenedor.id === this.trasiego.id_contenedor);
                let capacidadLitros = this.convertirM3ALitros(contenedor.capacidad);
                let disponibilidadLitros = this.convertirM3ALitros(contenedor.disponibilidad);
                this.cantidadMaximaLlenar = capacidadLitros - disponibilidadLitros;
                this.cantidadLlenada = 0;
                return;
            }
            this.cantidadMaximaLlenar = 0;
            this.cantidadLlenada = 0;
        },


        convertirM3ALitros(valor)
        {
            return valor * 1000;
        },

        convertirLitrosAM3(valor)
        {
            return valor/1000.0;
        },

        resetValidation() {
            if (this.$refs.trasiegoform != undefined) {
                this.$refs.trasiegoform.resetValidation();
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
                html: message,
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
                {text: "Serie Cilindro", value: "contenedor.serie"},
                {text: "Fecha", value: "fecha_des"},
                {text: "Hora", value: "hora_des"},
                {text: "+ Trasiego (Litros)", value: "cantidad_litros"},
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
                {text: "Anterior (Litros)", value: "anterior_litros"},
                {text: "Transferencia (Litros)", value: "cantidad_litros"},
                {text: "Actual (Litros)", value: "actual_litros"},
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

        buscarTrasiego() {
            this.loading = true;
            axios
                .post('/api/oxigeno/trasiego/search', {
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

        getCilindrosAbastecidos() {
            axios.post('/api/oxigeno/contenedor/select', {consulta: 'TRASIEGO-ABASTECIDO'}).then(({data}) => {
                this.cilindros = data;
            });
        },


        getCilindrosAbastecedores() {
            axios.post('/api/oxigeno/contenedor/select', {
                consulta: 'TRASIEGO-ABASTECEDOR',
                id: this.trasiego.id_contenedor
            }).then(({data}) => {
                this.contenedores = data;
            });

            this.items_detail = [];
        },

        reiniciarForm() {
            if (this.$refs.trasiegoform != undefined) {
                this.$refs.trasiegoform.resetValidation();
            }

            for (var key in this.trasiego) {
                this.trasiego[key] = null;
            }

            this.errors = [];
            this.contenedores = [];
            this.id_contenedor = null;
            this.cantidadMaximaLlenar = 0;
            this.cantidadLlenada = 0;

            // Cada vez que se registra, la lista de contenedores puede cambiar
            this.getCilindrosAbastecidos();
        },

        registrarTrasiegoForm() {
            this.operacion = 'registrar';
            this.reiniciarForm();
            this.dialogTrasiego = true;
        },

        removerDetalle(item) {
            this.loadingRemoverDetalle = true;

            // Identificar item a contenedor
            let objContenedor = this.items_detail.find(contenedor => contenedor.id == item.id);

            // Reducir cantidad llenada
            this.cantidadLlenada = this.cantidadLlenada - objContenedor["cantidad_litros"];

            // Agregar a lista de contenedores
            delete objContenedor["anterior_litros"];
            delete objContenedor["actual_litros"];
            delete objContenedor["cantidad_litros"];
            this.contenedores.push(objContenedor);

            // Remover de detalle
            let verificarContenedor = this.items_detail.findIndex(contenedor => contenedor.id == item.id);
            this.items_detail.splice(verificarContenedor, 1);

            this.loadingRemoverDetalle = false;
        },


        agregarDetalle() {
            try {
                this.loadingAgregarDetalle = true;
                if (this.id_contenedor != null) {
                    // Obtener contenedor
                    let objContenedor = this.contenedores.find(contenedor => contenedor.id === this.id_contenedor);

                    // Si contenedor fue localizado satisfactoriamente
                    if (objContenedor != null) {

                        // Informacion para validar
                        let disponibilidadLitros = this.convertirM3ALitros(objContenedor.disponibilidad);
                        let mensaje = "";
                        mensaje    += "TRANSFERENCIA DE OXÍGENO ENTRE CILINDROS POR TRASIEGO" +"\n";
                        mensaje    += "-------------------------------------------------------------------------" +"\n";
                        mensaje    += "CILINDRO EMISOR (SERIE): "+ objContenedor.serie +"\n";
                        mensaje    += "Cantidad máxima a transferir (m3): "+objContenedor.disponibilidad +"\n";
                        mensaje    += "Cantidad máxima a transferir (litros): "+disponibilidadLitros +"\n";
                        mensaje    += "Ingrese cantidad en litros que queda en cilindro, "+"\n";
                        mensaje    += "(EL SISTEMA CALCULARÁ EL VOLUMEN TRANSFERIDO):" +"\n";
                        let litrosRestantes = prompt(mensaje);
                        if (!litrosRestantes) {
                            return;
                        }

                        // Validar que sea un numero
                        litrosRestantes = Number.parseFloat(litrosRestantes);
                        if (!Number.isInteger(litrosRestantes))
                        {
                            this.toastError("La cantidad en litros debe ser un número.");
                            return;
                        }

                        // Validar que valor sea mayor a cero
                        if(litrosRestantes<0)
                        {
                            this.toastError("La cantidad en litros restante no puede ser menor a cero.");
                            return;
                        }

                        // Cantidad sea menor a la disponibilidad del cilindro (en litros)
                        if (litrosRestantes > disponibilidadLitros)
                        {
                            this.toastError(
                                "La cantidad en litros restante no puede ser mayor " +
                                "<br> a la cantidad de oxígeno que tiene el cilindro: "+disponibilidadLitros+" litros");
                            return;
                        }

                        let litrosConsumidos = disponibilidadLitros - litrosRestantes;
                        objContenedor["anterior_litros"] = this.convertirM3ALitros(objContenedor.disponibilidad);
                        objContenedor["actual_litros"] = litrosRestantes;
                        objContenedor["cantidad_litros"] = litrosConsumidos;

                        // Verificar que litrosConsumidos en total no sea mayor a la maxima cantidad de litros a llenar
                        if(this.cantidadMaximaLlenar < (this.cantidadLlenada + litrosConsumidos))
                        {
                            let mensaje  = "";
                            mensaje     += "La capacidad máxima a llenar en litros es: "+this.cantidadMaximaLlenar+"<br>";
                            mensaje     += "Sin embargo, con este último registro ha indicado que se va a transferir por trasiego la cantidad de: "+(this.cantidadLlenada + litrosConsumidos)+" litros.";
                            this.swalMessage(mensaje, "Verifique", "error");
                            return;
                        }

                        // Incrementar contador de cantidad llenada
                        this.cantidadLlenada = this.cantidadLlenada + litrosConsumidos;

                        // Agregar a tabla detalle
                        this.items_detail.push(objContenedor);

                        // Retirar objeto de lista contenedores
                        let contenedorIndex = this.contenedores.findIndex(contenedor => contenedor.id === this.id_contenedor);
                        this.contenedores.splice(contenedorIndex, 1);
                    }
                }
            }
            catch (error)
            {
                console.error(error);
            }
            finally {
                this.loadingAgregarDetalle = false;
            }


        },

        nombreUsuario() {
            let apellidoPat = this.$store.getters.GET_USER.ApellidoPaterno;
            let apellidoMat = this.$store.getters.GET_USER.ApellidoMaterno;
            let nombres     = this.$store.getters.GET_USER.Nombres;
            return `${apellidoPat} ${apellidoMat} ${nombres}`;
        },

        storeTrasiego() {
            this.loading = true;

            let url = "/api/oxigeno/trasiego/store";
            axios.post(url, {
                trasiego: this.trasiego,
                cantidad_m3: this.convertirLitrosAM3(this.cantidadLlenada),
                cantidad_litros: this.cantidadLlenada,
                detalle: this.items_detail,
                IdEmpleado: this.$store.getters.GET_USER_ID,
                nom_usuario: this.nombreUsuario()
            })
                .then(({data}) => {
                    if (data.status === 200) {
                        this.toastSuccess(data.message);
                        this.dialogTrasiego = false;
                        this.buscarTrasiego();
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
                `/oxigeno/trasiego/guia/pdf/${item.id}`,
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

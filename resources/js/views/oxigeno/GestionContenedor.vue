<template>
    <div class="container">
        <!--        Titulo      -->
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Gestión de bienes contenedores de oxígeno</h4>
                <hr>
            </v-col>
        </v-row>

        <!--        Busqueda    -->
        <v-row>
            <v-col cols="4" class="align-items-end">
                <v-select
                    hide-details
                    single-line
                    dense
                    filled
                    label="Tip. Busq. Empleado"
                    v-model="contenedorBusquedaSelect"
                    :items="contenedorTiposBusqueda"
                    item-value="id"
                    item-text="nombre"
                    persistent-hint
                ></v-select>
            </v-col>
            <v-col cols="4" class="py-0">
                <v-text-field
                    hide-details
                    single-line
                    v-model="searchValue"
                    v-on:keyup.enter="buscarContenedor()"
                ></v-text-field>
            </v-col>

            <v-col cols="1" class="">
                <v-btn depressed color="primary" :loading="loading" @click="buscarContenedor()">
                    <i class="fa fa-search"></i>
                </v-btn>
            </v-col>

            <v-col cols="3">
                <v-btn depressed color="success" class="float-right text-xs" :loading="loading"
                       @click="registrarContenedorForm()">
                    <i class="fa fa-plus"></i> &nbsp; Registrar
                </v-btn>
            </v-col>
        </v-row>


        <!--    Tabla de resultados -->
        <v-card>
            <v-card-text class="pb-0">
                <v-data-table
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    loading-text="Consultando empleados..."
                    class="elevation-1"
                    disable-pagination
                    :item-class="itemFilaEstilo"
                    :hide-default-footer="true"
                >
                    <template v-slot:item.actions="{ item }">
                        <v-menu bottom offset-y>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn class="ma-2" v-bind="attrs" v-on="on" color="primary">
                                    Acciones
                                    <v-icon right dark> mdi-arrow-down-drop-circle-outline</v-icon>
                                </v-btn
                                >
                            </template>
                            <v-list>
                                <v-list-item @click="verContenedorForm(item)">
                                    <v-list-item-title class="blue-grey--text">
                                        <v-icon color="blue-grey" left dark> mdi-eye</v-icon>
                                        Ver
                                    </v-list-item-title
                                    >
                                </v-list-item>

                                <v-list-item @click="editarContenedorForm(item)"
                                             v-if="item.estado==1 && item.id_tipo_contenedor!=5">
                                    <v-list-item-title class="blue--text">
                                        <v-icon color="blue" left dark> mdi-pencil</v-icon>
                                        Editar
                                    </v-list-item-title>
                                </v-list-item>

                                <v-list-item @click="ajusteForm(item)"
                                             v-if="item.estado==1 && item.id_tipo_contenedor==1">
                                    <v-list-item-title class="orange--text">
                                        <v-icon color="orange" left dark>mdi-transfer</v-icon>
                                        Ajuste
                                    </v-list-item-title>
                                </v-list-item>

                                <v-list-item @click="darBajaForm(item)"
                                             v-if="item.estado==1 && item.id_tipo_contenedor!=5" color="red">
                                    <v-list-item-title class="red--text">
                                        <v-icon color="red" left dark>mdi-trash-can-outline</v-icon>
                                        Dar de baja
                                    </v-list-item-title>
                                </v-list-item>
                            </v-list>
                        </v-menu>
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


        <!--        Modal -->
        <v-row justify="center" ref="dialogoContenedor">
            <v-dialog
                v-model="dialogoContenedor"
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
                            @click="dialogoContenedor = false"
                        >
                            <v-icon>mdi-close</v-icon>
                        </v-btn>
                        <v-toolbar-title>{{ tituloDialogoContenedor }}</v-toolbar-title>
                        <v-spacer></v-spacer>
                        <v-toolbar-items>
                            <v-btn
                                dark
                                text
                                :loading="loading"
                                @click="storeContenedor()"
                            >
                                Guardar
                            </v-btn>
                        </v-toolbar-items>
                    </v-toolbar>
                    <v-list
                        three-line
                        subheader
                    >
                        <v-form ref="form">

                            <v-list-item>
                                <v-list-item-content>
                                    <v-list-item-title>Datos del contenedor de oxígeno</v-list-item-title>
                                    <v-row>
                                        <v-col cols="6" class="pt-0">
                                            <v-select
                                                v-model="objetoContenedor.id_tipo_contenedor"
                                                :error-messages="errors.id_tipo_contenedor"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="tiposContenedor"
                                                :rules="reglaNotNull"
                                                label="Seleccione tipo de contenedor *"
                                                :disabled="this.operacion == 'editar'"
                                                required
                                            ></v-select>

                                            <v-text-field
                                                v-if="!mostrarCapacidadProduccionField"
                                                type="number"
                                                v-model="objetoContenedor.capacidad"
                                                :error-messages="errors.capacidad"
                                                label="Introduzca capacidad (m^3) *"
                                                :rules="reglaNotNull"
                                                required
                                            />

                                            <v-text-field
                                                v-if="mostrarCapacidadProduccionField"
                                                type="number"
                                                v-model="objetoContenedor.capacidad_produccion"
                                                :error-messages="errors.capacidad_produccion"
                                                label="Introduzca capacidad de producción (m^3/h) *"
                                                :rules="reglaNotNull"
                                                required
                                            />

                                            <v-select
                                                v-model="objetoContenedor.material"
                                                :error-messages="errors.material"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="materiales"
                                                label="Seleccione material *"
                                                :rules="reglaNotNull"
                                                required
                                            ></v-select>

                                            <v-select
                                                v-model="objetoContenedor.id_marca"
                                                :error-messages="errors.id_marca"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="marcas"
                                                label="Seleccione marca *"
                                                :rules="reglaNotNull"
                                                required
                                            ></v-select>

                                            <v-text-field
                                                v-model="objetoContenedor.serie"
                                                :error-messages="errors.serie"
                                                label="Introduzca serie *"
                                                :rules="reglaNotNull"
                                                required
                                            />

                                            <v-text-field
                                                v-model="objetoContenedor.n_epatrimonial"
                                                :error-messages="errors.n_epatrimonial"
                                                label="Introduzca etiqueta patrimonial"
                                            />
                                        </v-col>

                                        <v-col cols="6" class="pt-0">
                                            <v-select
                                                v-model="objetoContenedor.id_tipo_propietario"
                                                :error-messages="errors.id_tipo_propietario"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="tiposPropietario"
                                                label="Seleccione tipo de propietario *"
                                                :rules="reglaNotNull"
                                                required
                                            ></v-select>

                                            <v-row>
                                                <v-col cols="6" class="my-0 py-0">
                                                    <v-text-field
                                                        v-model="objetoContenedor.n_iden_propietario"
                                                        :error-messages="errors.n_iden_propietario"
                                                        :disabled="btnContenedorBuscarDialogEstado"
                                                        label="N° RUC / N° HC / N° DNI del propietario *"
                                                        :rules="reglaNotNull"
                                                        required
                                                    />
                                                </v-col>

                                                <v-col cols="6" class="my-0 py-0">
                                                    <v-btn block color="primary"
                                                           :disabled="!btnContenedorBuscarDialogEstado"
                                                           @click="abrirDialogoPropietario()">BUSCAR
                                                    </v-btn>
                                                </v-col>
                                            </v-row>

                                            <v-text-field
                                                v-model="objetoContenedor.nom_propietario"
                                                :error-messages="errors.nom_propietario"
                                                :disabled="btnContenedorBuscarDialogEstado"
                                                label="Nombre del propietario *"
                                                :rules="reglaNotNull"
                                                required
                                            />

                                            <v-text-field
                                                type="date"
                                                v-model="objetoContenedor.f_prueba"
                                                :error-messages="errors.f_prueba"
                                                label="Fecha de prueba hidrostática"
                                            />

                                            <v-select
                                                v-model="objetoContenedor.est_conservacion"
                                                :error-messages="errors.est_conservacion"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="estadosConservacion"
                                                label="Estado de conservación *"
                                                :rules="reglaNotNull"
                                                required
                                            ></v-select>

                                            <v-text-field v-if="operacion=='registrar'"
                                                          type="number"
                                                          v-model="objetoContenedor.disponibilidad"
                                                          :error-messages="errors.disponibilidad"
                                                          label="Disponibilidad (en m3) *"
                                                          :disabled="bloquearDisponibilidadField"
                                            />
                                        </v-col>
                                    </v-row>

                                    <div v-if="operacion==='registrar'">
                                        <v-list-item-title>Ubicación del bien (Origen)</v-list-item-title>
                                        <v-row>
                                            <v-col cols="12" class="my-0 py-0">
                                                <v-autocomplete
                                                    :error-messages="errors.id_servicio_origen"
                                                    dense
                                                    filled
                                                    label="Servicio"
                                                    tabIndex="-2"
                                                    v-model="servicioOrigen"
                                                    :items="servicios_origen"
                                                    item-value="IdServicio"
                                                    item-text="DescripcionLarga"
                                                    return-object
                                                    class="px-0 py-0">
                                                </v-autocomplete>
                                            </v-col>

                                            <v-col cols="12" class="my-0 py-0">
                                                <v-list-item-title>Ubicación del bien (Actual)</v-list-item-title>
                                                <v-switch
                                                    v-model="objetoContenedor.es_origen"
                                                    :error-messages="errors.es_origen"
                                                    label="¿La ubicación actual es en su origen?"
                                                    :disabled="bloquearUbicacionBienField"
                                                ></v-switch>
                                            </v-col>
                                            <v-col cols="12" class="my-0 py-0">
                                                <v-autocomplete
                                                    :error-messages="errors.id_servicio_actual"
                                                    dense
                                                    filled
                                                    label="Servicio actual: "
                                                    tabIndex="-2"
                                                    v-model="servicio"
                                                    :items="servicios"
                                                    item-value="IdServicio"
                                                    item-text="DescripcionLarga"
                                                    return-object
                                                    class="px-0 py-0"
                                                    :disabled="bloquearServicioActualField"
                                                >
                                                </v-autocomplete>
                                            </v-col>
                                        </v-row>
                                    </div>


                                    <v-list-item-title>Accesorios</v-list-item-title>
                                    <v-row>
                                        <v-col cols="6" class="my-0 py-0">
                                            <v-select
                                                v-model="objetoContenedor.valvula"
                                                :error-messages="errors.valvula"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="accesoriosConservacion"
                                                label="Válvula del cilindro *"
                                                :rules="reglaNotNull"
                                                :disabled="!accesoriosEstado"
                                                required
                                            ></v-select>

                                            <v-select
                                                v-model="objetoContenedor.regulador"
                                                :error-messages="errors.regulador"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="accesoriosConservacion"
                                                label="Regulador de oxígeno *"
                                                :rules="reglaNotNull"
                                                :disabled="!accesoriosEstado"
                                                required
                                            ></v-select>

                                            <v-select
                                                v-model="objetoContenedor.manometro"
                                                :error-messages="errors.manometro"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="accesoriosConservacion"
                                                label="Manómetro *"
                                                :rules="reglaNotNull"
                                                :disabled="!accesoriosEstado"
                                                required
                                            ></v-select>
                                        </v-col>

                                        <v-col cols="6" class="my-0 py-0">
                                            <v-select
                                                v-model="objetoContenedor.flujometro"
                                                :error-messages="errors.flujometro"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="accesoriosConservacion"
                                                label="Flujómetro *"
                                                :rules="reglaNotNull"
                                                :disabled="!accesoriosEstado"
                                                required
                                            ></v-select>

                                            <v-select
                                                v-model="objetoContenedor.frasco_humidificador"
                                                :error-messages="errors.frasco_humidificador"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="accesoriosConservacion"
                                                label="Frasco humidificador *"
                                                :rules="reglaNotNull"
                                                :disabled="!accesoriosEstado"
                                                required
                                            ></v-select>

                                            <v-select
                                                v-model="objetoContenedor.carro_portable"
                                                :error-messages="errors.carro_portable"
                                                item-text="descripcion"
                                                item-value="id"
                                                :items="accesoriosConservacion"
                                                label="Carro portable *"
                                                :rules="reglaNotNull"
                                                :disabled="!accesoriosEstado"
                                                required
                                            ></v-select>
                                        </v-col>
                                    </v-row>
                                </v-list-item-content>
                            </v-list-item>
                        </v-form>
                    </v-list>

                </v-card>
            </v-dialog>
        </v-row>

        <!--        Modal: Dar de baja contenedor-->
        <v-row justify="center">
            <v-dialog
                v-model="dialogoBaja"
                persistent
                max-width="600px"
            >
                <v-card>
                    <v-card-text>
                        <v-container>
                            <v-row>
                                <v-col cols="12" class="my-0 py-0">
                                    <h6>Dar de baja al contenedor: </h6>
                                    <table class="table table-hover table-sm">
                                        <thead>
                                        <tr>
                                            <th>Clave</th>
                                            <th>Valor</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        <tr>
                                            <td>Serie</td>
                                            <td>{{ objetoContenedor.serie }}</td>
                                        </tr>

                                        <tr>
                                            <td>Propietario</td>
                                            <td>{{ objetoContenedor.nom_propietario }}</td>
                                        </tr>
                                        </tbody>
                                    </table>
                                </v-col>

                                <v-col cols="12" class="my-0 py-0">
                                    <v-text-field
                                        v-model="objetoContenedor.motivo_baja"
                                        :rules="reglaNotNull"
                                        label="Motivo de baja *"
                                    ></v-text-field>
                                </v-col>
                            </v-row>
                        </v-container>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="dialogoBaja = false"
                        >
                            Cerrar
                        </v-btn>
                        <v-btn
                            color="blue darken-1"
                            text
                            @click="darBajaStore()"
                        >
                            Dar de baja
                        </v-btn>
                    </v-card-actions>
                </v-card>
            </v-dialog>
        </v-row>

        <modal-paciente
            :showModal.sync="dialogPaciente"
            :return.sync="paciente"
        ></modal-paciente>

        <modal-ver-contenedor
            :showModal.sync="dialogVerContenedor"
            :idContenedor.sync="idContenedorVer"
        ></modal-ver-contenedor>

        <modal-ajuste-contenedor
            :showModal.sync="dialogoAjuste"
            :contenedor.sync="objetoContenedor"
        ></modal-ajuste-contenedor>


    </div>
</template>

<script>
import ModalPaciente from "./ModalPaciente";
import ModalVerContenedor from "./ModalVerContenedor";
import ModalAjusteContenedor from "./ModalAjusteContenedor";

export default {
    components: {
        ModalPaciente,
        ModalVerContenedor,
        ModalAjusteContenedor
    },
    data: () => ({
        dialogVerContenedor: false,
        idContenedorVer: false,
        operacion: "",
        flagSearchAxios: false,
        dialogPaciente: false,
        paciente: {
            id: null,
            nombres: null,
            nro_historia: null
        },
        reglaNotNull: [(value) => !!value || "Campo es obligatorio."],
        page: 1,
        totalPages: 0,
        loading: false,
        pageSize: 9,
        pageSizes: [3, 6, 9],
        items: [],
        headers: [],
        primeraBusqueda: false,

        servicios: [],
        servicio: {},

        servicios_origen: [],
        servicioOrigen: {},


        dialogoContenedor: false,
        dialogoBaja: false,
        dialogoAjuste: false,
        contenedorBusquedaSelect: "serie",
        contenedorTiposBusqueda: [],
        searchValue: '',
        tituloDialogoContenedor: "",
        btnContenedorBuscarDialogForm: "",
        btnContenedorBuscarDialogEstado: null,
        accesoriosEstado: true,
        errors: [],

        // Datos de contenedor
        objetoContenedor: {
            id: null,
            id_tipo_contenedor: null,
            id_marca: null,
            capacidad: null,
            capacidad_produccion: null,
            material: null,
            serie: null,
            n_epatrimonial: null,
            id_tipo_propietario: null,
            n_iden_propietario: null,
            nom_propietario: null,
            f_prueba: null,
            est_conservacion: null,
            disponibilidad: null,
            id_servicio_origen: null,
            es_origen: null,
            id_servicio_actual: null,
            ubicacion_actual: null,
            estado: null,
            motivo_baja: null,
            usuario_baja: null,
            fecha_baja: null,
            observacion: null,
            valvula: null,
            regulador: null,
            manometro: null,
            flujometro: null,
            frasco_humidificador: null,
            carro_portable: null,
            tipo_contenedor: {
                descripcion: ""
            }
        },

        // Datos de select API
        tiposContenedor: [],
        tiposPropietario: [],
        marcas: [],

        // Datos locales
        materiales: [
            {id: "ACERO", descripcion: "ACERO"},
            {id: "ALUMINIO", descripcion: "ALUMINIO"},
            {id: "OTRO", descripcion: "OTRO"},
        ],
        estadosConservacion: [
            {id: "BUENO", descripcion: "BUENO"},
            {id: "MALO", descripcion: "MALO"},
        ],
        accesoriosConservacion: [
            {id: "BUENO", descripcion: "BUENO"},
            {id: "MALO", descripcion: "MALO"},
            {id: "NO TIENE", descripcion: "NO TIENE"},
        ]

    }),
    computed: {
        bloquearDisponibilidadField() {
            return (this.objetoContenedor.id_tipo_contenedor == 4);
        },

        bloquearServicioActualField() {
            return (this.objetoContenedor.id_tipo_contenedor != 0);
        },

        bloquearUbicacionBienField() {
            return (this.objetoContenedor.id_tipo_contenedor != 0);
        },

        mostrarCapacidadProduccionField() {
            return (this.objetoContenedor.id_tipo_contenedor == 4);
        },

        mostrarCapacidadField() {
            return (this.objetoContenedor.id_tipo_contenedor != 4);
        }

    },
    watch: {
        servicio(val) {
            this.objetoContenedor.id_servicio_actual = val.IdServicio;
        },

        servicioOrigen(val) {
            this.objetoContenedor.id_servicio_origen = val.IdServicio;
            this.copiarDatosOrigen();
        },

        'objetoContenedor.capacidad': {
            handler: function (val, oldVal) {
                if (this.operacion == 'registrar') {

                    this.objetoContenedor.disponibilidad = val;
                }

            }
        },

        'objetoContenedor.capacidad_produccion': {
            handler: function (val, oldVal) {
                if (this.operacion == 'registrar') {
                    this.objetoContenedor.disponibilidad = 0;
                }
            }
        },

        'objetoContenedor.id_tipo_contenedor': {
            handler: function (val, oldVal) {
                if (val != undefined) {
                    let contenedor = this.tiposContenedor.find(contenedor => contenedor.id === val);
                    if (this.operacion === "registrar") {
                        this.objetoContenedor.valvula = "NO TIENE";
                        this.objetoContenedor.flujometro = "NO TIENE";
                        this.objetoContenedor.regulador = "NO TIENE";
                        this.objetoContenedor.frasco_humidificador = "NO TIENE";
                        this.objetoContenedor.manometro = "NO TIENE";
                        this.objetoContenedor.carro_portable = "NO TIENE";

                        // Ubicacion del bien (origen)
                        this.objetoContenedor.es_origen = true;

                    }

                    if (contenedor.produccion == 1) {
                        this.accesoriosEstado = false;
                    } else {
                        this.accesoriosEstado = true;
                    }
                }
            },
            deep: true
        },

        'objetoContenedor.id_tipo_propietario': {
            handler: function (val, oldVal) {

                if (this.flagSearchAxios === false) {
                    if (val == 1) {
                        this.objetoContenedor.n_iden_propietario = '20230089630';
                        this.objetoContenedor.nom_propietario = 'HOSPITAL GENERAL DE JAÉN';
                    } else {
                        this.objetoContenedor.n_iden_propietario = '';
                        this.objetoContenedor.nom_propietario = '';
                    }
                }

                if (val == 3) {
                    this.btnContenedorBuscarDialogForm = "paciente";
                    this.btnContenedorBuscarDialogEstado = true;
                } else {
                    this.btnContenedorBuscarDialogForm = "";
                    this.btnContenedorBuscarDialogEstado = false;
                }
            },
            deep: true
        },


        'objetoContenedor.es_origen': {
            handler: function (val, oldVal) {
                if (val) {
                    this.copiarDatosOrigen();
                }
            },
            deep: true
        },

        paciente(val) {
            this.objetoContenedor.n_iden_propietario = val.NroHistoriaClinica;
            this.objetoContenedor.nom_propietario = val.ApellidosNombres;
        },
    },
    mounted() {
        this.headers = [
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
            {text: "Disponibilidad", value: "disponibilidad"},
            {text: "¿En origen?", value: "esorigen_descripcion"},
            {text: "Ubicación", value: "ubicacion_actual"},
            {text: "", value: "actions", sortable: false},
        ];
        this.contenedorTiposBusqueda = [
            {id: "serie", nombre: "Serie"},
        ];
        this.buscarContenedor();
        this.getMarcas();
        this.getTiposContenedor();
        this.getTiposPropietario();
        this.getServicios();
    },
    methods: {

        verContenedorForm(item) {
            this.operacion = "ver";
            this.idContenedorVer = item.id;
            this.dialogVerContenedor = true;
        },

        trasiegoForm(item) {
            this.operacion = "ver";
            this.idContenedorVer = item.id;
            this.dialogVerContenedor = true;
        },

        copiarDatosOrigen() {
            if (this.objetoContenedor.es_origen) {
                this.servicios = this.servicios_origen;
                this.servicio = this.servicioOrigen;
            }
        },
        resetValidation() {
            if (this.$refs.form != undefined) {
                this.$refs.form.resetValidation();
            }
        },
        initialForm() {
            this.page = 1;
            this.totalPages = 0;
            this.items = [];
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

        itemFilaEstilo(item) {
            return item.estado == "0" ? "red lighten-5" : "";
        },

        getServicios() {
            axios
                .post(`/api/oxigeno/servicio/select`)
                .then(({data}) => {
                    if (data.message == "OK") {
                        this.servicios_origen = data.resultados;
                        this.servicios = data.resultados;
                    }
                })
        },

        getMarcas() {
            axios.post('/api/oxigeno/marca/select').then(({data}) => {
                this.marcas = data;
            });
        },
        getTiposContenedor() {
            axios.post('/api/oxigeno/tipo_contenedor/select').then(({data}) => {
                this.tiposContenedor = data;
            });
        },
        getTiposPropietario() {
            axios.post('/api/oxigeno/tipo_propietario/select').then(({data}) => {
                this.tiposPropietario = data;
            });
        },

        abrirDialogoPropietario() {
            if (this.objetoContenedor.id_tipo_propietario == 3) {
                this.dialogPaciente = true;
            }
        },
        storeContenedor() {
            this.loading = true;
            let url = (this.operacion === "registrar") ? '/api/oxigeno/contenedor/store' : '/api/oxigeno/contenedor/update';
            axios.post(url, {
                contenedor: this.objetoContenedor,
                IdEmpleado: this.$store.getters.GET_USER_ID
            })
                .then(({data}) => {
                    if (data.status === 200) {
                        Toast.fire({
                            icon: "success",
                            title: data.message,
                        });

                        this.dialogoContenedor = false;
                        this.buscarContenedor();
                    } else {
                        this.swalMessage(data.message, "Error", "error");
                    }
                })
                .catch((error) => {
                    if (error.response.status == 422) {
                        this.errors = error.response.data.errors;
                    } else {
                        Toast.fire({
                            icon: "error",
                            title: error.response.data.message,
                        });
                    }
                })
                .finally(() => {
                    this.loading = false;
                });
        },
        registrarContenedorForm() {
            this.operacion = "registrar";
            this.errors = [];
            this.servicio = {};
            this.servicioOrigen = {};
            this.tituloDialogoContenedor = "Registrar"

            for (var key in this.objetoContenedor) {
                if (key == 'tipo_contenedor') {
                    this.objetoContenedor[key] = {
                        descripcion: ''
                    };
                } else {
                    this.objetoContenedor[key] = null;
                }
            }

            // Setear valores
            this.objetoContenedor.es_origen = false;

            this.getServicios();

            if (this.servicios.length > 0) {
                this.servicio = this.servicios[0];
            }

            if (this.servicios_origen.length > 0) {
                this.servicioOrigen = this.servicios_origen[0];
            }
            this.objetoContenedor.f_prueba = new Date().toISOString().substr(0, 10);
            this.dialogoContenedor = true;
            this.resetValidation();
        },
        editarContenedorForm(item) {
            this.errors = [];
            this.operacion = "editar";
            this.tituloDialogoContenedor = "Editar"
            for (var key in this.objetoContenedor) {
                if (key == 'tipo_contenedor') {
                    this.objetoContenedor[key] = {
                        descripcion: ''
                    };
                } else {
                    this.objetoContenedor[key] = null;
                }
            }
            this.buscarContenedorPorId(item.id);
            this.dialogoContenedor = true;

        },
        darBajaForm(item) {
            for (var key in this.objetoContenedor) {
                if (key == 'tipo_contenedor') {
                    this.objetoContenedor[key] = {
                        descripcion: ''
                    };
                } else {
                    this.objetoContenedor[key] = null;
                }
            }
            this.buscarContenedorPorId(item.id);
            this.dialogoBaja = true;
        },

        ajusteForm(item) {
            this.objetoContenedor = item;
            this.dialogoAjuste = true;
        },
        darBajaStore() {
            if (this.objetoContenedor.motivo_baja <= 0) {
                this.swalMessage("Debe indicar el motivo de baja", "Error", "error");
                return;
            }

            this.loading = true;
            axios.post('/api/oxigeno/contenedor/baja', {
                id: this.objetoContenedor.id,
                motivo_baja: this.objetoContenedor.motivo_baja,
                IdEmpleado: this.$store.getters.GET_USER_ID
            })
                .then(({data}) => {
                    if (data.status === 200) {
                        Toast.fire({icon: "success", title: data.message});
                        this.dialogoBaja = false;
                        this.buscarContenedor();
                    } else {
                        this.swalMessage(data.message, "Error", "error");
                    }
                })
                .finally(() => {
                    this.loading = false;
                    this.flagSearchAxios = false;
                });
        },
        buscarContenedorPorId(idContenedor) {
            this.loading = true;
            this.flagSearchAxios = true;
            axios.post('/api/oxigeno/contenedor/show', {
                id: idContenedor,
            })
                .then(({data}) => {
                    if (data.status === 200) {
                        this.objetoContenedor = data.respuesta;
                        if (this.objetoContenedor.f_prueba !== null) {
                            this.objetoContenedor.f_prueba = this.objetoContenedor.f_prueba.substring(0, 10);
                        }
                    } else {
                        this.swalMessage(data.message, "Error", "error");
                    }
                })
                .finally(() => {
                    this.loading = false;
                    this.flagSearchAxios = false;
                });
        },
        buscarContenedor() {
            this.loading = true;
            axios
                .post(`/api/oxigeno/contenedor/search`, {
                    tipo: this.contenedorBusquedaSelect,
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
                            Toast.fire({icon: "error", title: data.message});
                        }
                        this.primeraBusqueda = true;
                    }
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
        }
    },
};
</script>

<style></style>

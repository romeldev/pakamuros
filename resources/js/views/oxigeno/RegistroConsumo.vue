<template>
    <div class="container">
        <!--        Titulo      -->
        <v-row>
            <v-col cols="12" class="pb-0">
                <h4>Registro de consumo de oxígeno</h4>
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
                    label="Seleccione tipo de consumo:"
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
                       @click="registrarConsumoForm()">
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
                    loading-text="Cargando..."
                    class="elevation-1"
                    disable-pagination
                    :hide-default-footer="true"
                >
                    <template v-slot:item.actions="{ item }">
                        <v-menu bottom offset-y>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn class="ma-2" v-bind="attrs" v-on="on" color="primary">
                                    Acciones
                                    <v-icon right dark> mdi-arrow-down-drop-circle-outline </v-icon></v-btn
                                >
                            </template>
                            <v-list>
                                <v-list-item @click="verConsumoForm(item)">
                                    <v-list-item-title class="blue-grey--text">
                                        <v-icon color="blue-grey" left dark> mdi-eye </v-icon>
                                        Ver</v-list-item-title
                                    >
                                </v-list-item>
                                <v-list-item @click="devolver(item)" v-if="item.estado==='ACTIVO'">
                                    <v-list-item-title class="blue--text">
                                        <v-icon color="blue" left dark> mdi-refresh </v-icon>
                                        Devolución</v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="darBaja(item)" v-if="item.estado==='ACTIVO'" color="red">
                                    <v-list-item-title class="red--text">
                                        <v-icon color="red" left dark>mdi-trash-can-outline</v-icon>
                                        Dar de baja</v-list-item-title>
                                </v-list-item>

                                <v-list-item @click="retornarAlmacen(item)" v-if="item.estado==='ACTIVO'">
                                    <v-list-item-title class="green--text">
                                        <v-icon color="green" left dark> mdi-arrow-left </v-icon>
                                        Retornar a almacén</v-list-item-title>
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


        <!--        Modal: Gestión de movimiento-->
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
                                @click="registrarConsumoForm()"
                            >
                                <v-icon>mdi-refresh</v-icon>
                            </v-btn>

                            <v-btn
                                dark
                                text
                                :loading="loading"
                                @click="storeConsumo()"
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
                                    <v-col cols="12" v-if="seccionTipoMostrar" class="mb-0 pb-0">
                                        <p><strong>Datos generales del consumo:</strong></p>
                                        <hr>
                                    </v-col>
                                    <v-col cols="6" class="my-0 py-0">
                                        <v-select
                                            v-if="seccionTipoMostrar"
                                            v-model="movimiento.id_tipo_movimiento"
                                            :error-messages="errors.id_tipo_movimiento"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="tiposMovimiento"
                                            :rules="reglaNotNull"
                                            label="Seleccione tipo de consumo:"
                                            :disabled="seccionTipoBloquear"
                                            class="mt-0 pt-0"
                                        >
                                        </v-select>

                                        <!--Comprobante -->
                                        <v-text-field v-if="mostrarComprobanteField"
                                                      v-model="movimiento.comprobante"
                                                      :error-messages="errors.comprobante"
                                                      label="Comprobante: "
                                        />

                                        <!-- Guía SISMED  -->
                                        <v-text-field v-if="mostrarGuiaSismedField"
                                                      v-model="movimiento.guia_sismed"
                                                      :error-messages="errors.guia_sismed"
                                                      label="Guía SISMED: "
                                        />

                                        <!-- Guía SIGA  -->
                                        <v-text-field v-if="mostrarGuiaSigaField"
                                                      v-model="movimiento.guia_siga"
                                                      :error-messages="errors.guia_siga"
                                                      label="Guía SIGA (PECOSA): "
                                        />

                                        <!-- Tipo de receta -->
                                        <v-select
                                            v-if="mostrarTipoRecetaField"
                                            v-model="movimiento.id_tipo_receta"
                                            :error-messages="errors.id_tipo_receta"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="tiposReceta"
                                            :rules="reglaNotNull"
                                            label="Seleccione tipo de receta:"
                                            :disabled="seccionAdicionalTipoRecetaBloquear">
                                        </v-select>

                                        <!-- Receta -->
                                        <v-text-field v-if="mostrarRecetaField"
                                                      v-model="movimiento.receta"
                                                      :error-messages="errors.receta"
                                                      label="N° Receta: "
                                        />

                                        <v-autocomplete
                                            v-if="seccionContenedorMostrar"
                                            :disabled="seccionContenedorBloquear"
                                            :error-messages="errors.id_contenedor"
                                            tabIndex="-4"
                                            dense
                                            filled
                                            label="Seleccione contenedor:"
                                            v-model="contenedor"
                                            :items="contenedores"
                                            item-value="id"
                                            item-text="descripcion"
                                            clearable
                                            return-object
                                            class="px-0 py-0"
                                            :rules="reglaNotNull"
                                        >
                                        </v-autocomplete>

                                        <v-text-field
                                            v-if="seccionContenedorMostrar"
                                            v-model="movimiento.cantidad"
                                            :error-messages="errors.cantidad"
                                            label="Consumo de oxígeno (en m3)"
                                            class="my-0 py-0"
                                            :rules="reglaNotNull"
                                        />
                                    </v-col>

                                    <v-col cols="6" class="my-0 py-0">
                                        <p class="py-0 my-0">¿El bien contenedor ha
                                            sido movido físicamente?</p>
                                        <v-radio-group
                                            :error-messages="errors.tipo_destino"
                                            v-model="movimiento.tipo_destino"
                                            :disabled="!rbDestino"
                                            row
                                        >
                                            <v-radio
                                                label="INTERIOR DEL HOSPITAL"
                                                value="INTERNO"
                                            ></v-radio>
                                            <v-radio
                                                label="FUERA DEL HOSPITAL"
                                                value="EXTERNO"
                                            ></v-radio>
                                            <v-radio
                                                label="SIN MOVIMIENTO"
                                                value="SIN MOVIMIENTO"
                                            ></v-radio>
                                        </v-radio-group>

                                        <v-autocomplete
                                            v-if="movimiento.tipo_destino === 'INTERNO'"
                                            :error-messages="errors.id_servicio_actual"
                                            dense
                                            filled
                                            label="Servicio"
                                            tabIndex="-2"
                                            v-model="servicio"
                                            :items="servicios"
                                            item-value="IdServicio"
                                            item-text="DescripcionLarga"
                                            return-object>
                                        </v-autocomplete>

                                        <v-text-field
                                            v-if="movimiento.tipo_destino === 'EXTERNO'"
                                            v-model="movimiento.ubicacion_actual"
                                            :error-messages="errors.ubicacion_actual"
                                            label="Dirección de destino"
                                            class="my-0 py-0"
                                        />

                                        <p class="my-0 py-0"
                                           v-if="movimiento.tipo_destino === 'SIN MOVIMIENTO'"
                                        >No se registrará movimiento físico del bien contenedor de oxígeno.</p>
                                    </v-col>

                                    <!--                                        Beneficiario -->
                                    <v-col cols="12" class="mb-0 pb-0">
                                        <p><strong>Datos del beneficiario:</strong></p>
                                        <hr>
                                    </v-col>

                                    <v-col cols="6">
                                        <v-select
                                            v-model="movimiento.id_tipo_propietario"
                                            :error-messages="errors.id_tipo_propietario"
                                            item-text="descripcion"
                                            item-value="id"
                                            :items="tiposPropietario"
                                            label="Seleccione tipo de beneficiario *"
                                            :rules="reglaNotNull"
                                            class="mt-0 pt-0"
                                            required
                                        ></v-select>
                                    </v-col>

                                    <v-col cols="6">
                                        <v-btn block color="primary"
                                               :disabled="!btnBuscarPropietario"
                                               class="mt-0 pt-0"
                                               @click="abrirDialogoPropietario()">BUSCAR
                                        </v-btn>
                                    </v-col>

                                    <v-col cols="6">
                                        <v-text-field
                                            v-model="movimiento.n_iden_propietario"
                                            :error-messages="errors.n_iden_propietario"
                                            :disabled="btnBuscarPropietario"
                                            label="N° RUC / N° HC / N° DNI del beneficiario *"
                                            :rules="reglaNotNull"
                                            required
                                        />
                                    </v-col>

                                    <v-col cols="6">
                                        <v-text-field
                                            v-model="movimiento.nom_propietario"
                                            :error-messages="errors.nom_propietario"
                                            :disabled="btnBuscarPropietario"
                                            label="Nombre del beneficiario *"
                                            :rules="reglaNotNull"
                                            required
                                        />
                                    </v-col>

                                    <!--                                        Datos adicionales -->
                                    <v-col cols="12" v-if="seccionAdicionalMostrar" class="mb-0 pb-0">
                                        <p><strong>Datos adicionales del consumo:</strong></p>
                                        <hr>
                                    </v-col>
                                </div>

                                <!--                                    Diagnósticos -->
                                <div class="row" v-if="seccionAdicionalMostrar">
                                    <div class="col">
                                        <v-text-field
                                            v-model="movimiento.cod_cie10"
                                            :error-messages="errors.cod_cie10"
                                            :rules="reglaNotNull"
                                            :disabled="true"
                                            label="Código CIE10"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                    <div class="col">
                                        <v-text-field
                                            v-model="movimiento.des_cie10"
                                            :error-messages="errors.des_cie10"
                                            :rules="reglaNotNull"
                                            :disabled="true"
                                            label="Descripción CIE10"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                    <div class="col">
                                        <v-btn
                                            color="primary"
                                            block
                                            dark
                                            @click="dialogCIE10 = true"
                                        >
                                            <v-icon>mdi-virus</v-icon> &nbsp; Buscar diagnóstico
                                        </v-btn>
                                    </div>
                                </div>

                                <!--                                    Medico -->
                                <div class="row" v-if="seccionAdicionalMostrar">
                                    <div class="col">
                                        <v-text-field
                                            v-model="movimiento.cmp_medico"
                                            :error-messages="errors.cmp_medico"
                                            :rules="reglaNotNull"
                                            :disabled="btnMedico"
                                            label="CMP"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                    <div class="col">
                                        <v-text-field
                                            v-model="movimiento.nom_medico"
                                            :error-messages="errors.nom_medico"
                                            :rules="reglaNotNull"
                                            :disabled="btnMedico"
                                            label="Médico"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                    <div class="col">
                                        <v-btn color="primary"
                                               block
                                               :disabled="!btnMedico"
                                               @click="dialogMedico = true"
                                        >
                                            <v-icon>mdi-account-search</v-icon> &nbsp; Buscar médico
                                        </v-btn>
                                    </div>
                                </div>

                                <!--                                Carta de garantía -->
                                <div class="row" v-if="seccionAdicionalMostrar">
                                    <div class="col">
                                        <v-switch
                                            :error-messages="errors.registra_carta"
                                            v-model="movimiento.registra_carta"
                                            label="Registrar carta de garantía"
                                        ></v-switch>
                                    </div>

                                    <div class="col">
                                        <v-text-field
                                            v-model="movimiento.id_carta_garantia"
                                            :error-messages="errors.id_carta_garantia"
                                            :disabled="true"
                                            label="N° interno carta garantía"
                                            class="my-0 py-0"
                                        />
                                    </div>

                                    <div class="col">

                                        <v-btn block color="primary"
                                               :disabled="!movimiento.registra_carta"
                                               @click="dialogCarta = true">
                                            <v-icon>mdi-currency-usd-off</v-icon> &nbsp; Registrar carta de garantía
                                        </v-btn>
                                    </div>
                                </div>

                            </v-form>
                        </div>
                    </div>

                </v-card>
            </v-dialog>
        </v-row>

        <modal-paciente
            :showModal.sync="dialogPaciente"
            :return.sync="paciente"
        ></modal-paciente>

        <modal-cie10
            :showModal.sync="dialogCIE10"
            :return.sync="cie10"
        ></modal-cie10>

        <modal-medico
            :showModal.sync="dialogMedico"
            :return.sync="medico"
        ></modal-medico>

        <modal-carta
            :showModal.sync="dialogCarta"
            :return.sync="carta"
        ></modal-carta>

        <modal-ver-movimiento
            :showModal.sync="dialogVerMovimiento"
            :idMovimiento.sync="idMovimientoVer"
        ></modal-ver-movimiento>


    </div>
</template>

<script>
import ModalPaciente from "./ModalPaciente";
import ModalCie10 from "./ModalCIE10";
import ModalMedico from "./ModalMedico";
import ModalCarta from "./ModalCarta";
import ModalVerMovimiento from "./ModalVerMovimiento";

export default {

    components: {
        ModalPaciente,
        ModalCie10,
        ModalMedico,
        ModalCarta,
        ModalVerMovimiento
    },
    data: () => ({
        operacion: '',
        tiposMovimiento: [],
        tiposContenedores: [],
        tiposReceta: [],
        contenedores: [],
        contenedor: null,
        servicios: [],
        servicio: null,
        tiposPropietario: [],

        diagnostico: {
            IdDiagnostico: "",
            Descripcion: "",
            CodigoCIE10: "",
        },

        movimiento: {
            id_tipo_movimiento: null,
            id_tipo_receta: null,
            comprobante: null,
            receta: null,
            guia_sismed: null,
            guia_siga: null,
            id_contenedor: null,
            cantidad: null,
            tipo_destino: null,
            id_servicio_actual: null,
            fecha: null,
            hora: null,
            observacion: null,

            id_tipo_propietario: null,
            id_carta_garantia: null,


            ubicacion_actual: null,
            n_iden_propietario: null,
            nom_propietario: null,
            cod_cie10: null,
            des_cie10: null,
            cmp_medico: null,
            nom_medico: null,
            registra_carta: null
        },

        // Dialogos
        dialogMovimiento: false,
        dialogVerMovimiento: false,
        idMovimientoVer: null,
        dialogPaciente: false,
        dialogCIE10: false,
        dialogMedico: false,
        dialogCarta: false,

        // Objetos
        paciente: null,
        cie10: null,
        carta: null,
        medico: null,

        // Reglas
        reglaNotNull: [(value) => !!value || "Campo es obligatorio."],

        // Errores
        errors: [],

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

        // Secciones a mostrar
        seccionTipoMostrar: false,
        seccionContenedorMostrar: false,
        seccionAdicionalTipoRecetaMostrar: false,
        seccionAdicionalMostrar: false,


        // Secciones a bloquear
        seccionTipoBloquear: false,
        seccionContenedorBloquear: false,
        seccionDestinoBloquear: false,
        seccionAdicionalTipoRecetaBloquear: false,
        seccionBeneficiarioBloquear: false,
        seccionAdicionalBloquear: false,

        // Botones a activar o desactivar
        btnMedico: false,


    }),
    computed: {

        rbDestino() {
            switch (this.movimiento.id_tipo_movimiento) {
                case "5":
                    return false;
                default:
                    return true;
            }
        },

        btnBuscarPropietario() {
            switch (this.movimiento.id_tipo_propietario) {
                case "3":
                    return true;
                default:
                    return false;
            }
        },

        // Búsqueda principal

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

        // Formulario
        mostrarComprobanteField() {
            return (this.movimiento.id_tipo_movimiento == 5 || this.movimiento.id_tipo_movimiento == 7);
        },

        mostrarTipoRecetaField() {
            return (this.movimiento.id_tipo_movimiento == 5 || this.movimiento.id_tipo_movimiento == 7);
        },

        mostrarRecetaField() {
            return (this.movimiento.id_tipo_movimiento == 5 || this.movimiento.id_tipo_movimiento == 7);
        },

        mostrarGuiaSismedField() {
            return (this.movimiento.id_tipo_movimiento == 6 || this.movimiento.id_tipo_movimiento == 8);
        },

        mostrarGuiaSigaField() {
            return (this.movimiento.id_tipo_movimiento == 6 || this.movimiento.id_tipo_movimiento == 8);
        },

    },
    watch: {
        // Limpiar searchValue cuando se cambie de opcion de busqueda seleccionada
        opcionBusquedaSelect(val) {
            this.searchValue = null;
        },

        // Mostrar secciones
        'movimiento.id_tipo_movimiento': {
            handler: function (val, oldVal) {

                this.movimiento.registra_carta = false;
                this.movimiento.id_carta_garantia = null;

                if (val != null && this.operacion === 'registrar') {
                    this.seccionContenedorMostrar = true;

                    if (val == "5") {
                        this.movimiento.tipo_destino = "INTERNO";
                    }

                    if (val == "5" || val == "7") {
                        this.seccionAdicionalTipoRecetaMostrar = true;
                        this.seccionAdicionalTipoRecetaBloquear = (val == "5");
                        this.movimiento.id_tipo_receta = (val == "5") ? "1" : this.movimiento.id_tipo_receta;
                        this.seccionAdicionalMostrar = true;

                    } else {
                        this.seccionAdicionalTipoRecetaMostrar = false;
                        this.seccionAdicionalMostrar = false;
                    }
                }
            }
        },
        contenedor(val) {
            if (val != null && this.operacion === 'registrar') {
                this.movimiento.cantidad = this.contenedor.disponibilidad;
                this.movimiento.id_contenedor = this.contenedor.id;
            }
        },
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
        paciente(val) {
            this.movimiento.n_iden_propietario = val.NroHistoriaClinica;
            this.movimiento.nom_propietario = val.ApellidosNombres;
        },
        'movimiento.tipo_destino': {
            handler: function (val, oldVal) {
                if (val !== 'INGRESO') {
                    this.servicio = null;
                }
            },
            deep: true
        },
        cie10(val) {
            if (val != null) {
                this.movimiento.cod_cie10 = val.CodigoCIE10;
                this.movimiento.des_cie10 = val.Descripcion;
            }
        },
        medico(val) {
            if (val != null) {
                this.movimiento.cmp_medico = val.colegiatura;
                this.movimiento.nom_medico = val.nombres;
            }
        },
        carta(val) {
            if (val != null) {
                this.movimiento.id_carta_garantia = val.id;
            }
        },

        'movimiento.id_tipo_receta': {
            handler: function (val, oldVal) {
                if (val != null) {
                    this.btnMedico = (val == 1) ? true : false;
                }
            }
        },
        servicio(val) {
            if (val != null) {
                this.movimiento.id_servicio_actual = val.IdServicio;
            }
        }
    },
    mounted() {
        this.inicializar();
    },
    created() {
    },
    methods: {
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

        inicializar() {
            this.configurarVentanaBusqueda();
            this.buscarMovimiento();
            this.getTiposMovimiento();
            this.getTiposContenedor();
            this.getContenedores();
            this.getServicios();
            this.getTiposReceta();
            this.getTiposPropietario();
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
                {id: "tipo_movimiento", nombre: "Tipo de consumo"},
                {id: "tipo_contenedor", nombre: "Tipo de contenedor"},
                {id: "fecha", nombre: "Fecha"},
                {id: "serie", nombre: "Serie"},
            ];

            this.opcionBusquedaSelect = "tipo_movimiento";
        },
        buscarMovimiento() {
            this.loading = true;
            axios
                .post('/api/oxigeno/movimiento/search', {
                    tipo: this.opcionBusquedaSelect,
                    parametro: this.searchValue,
                    page: this.page,
                    pagesize: this.pageSize,
                    movimiento: 'S'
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
        reiniciarForm() {
            if (this.$refs.movimientoform != undefined) {
                this.$refs.movimientoform.resetValidation();
            }

            this.seccionTipoMostrar = false;
            this.seccionContenedorMostrar = false;
            this.seccionAdicionalTipoRecetaMostrar = false;
            this.seccionAdicionalMostrar = false;

            this.seccionTipoBloquear = false;
            this.seccionContenedorBloquear = false;
            this.seccionDestinoBloquear = false;
            this.seccionAdicionalTipoRecetaBloquear = false;
            this.seccionBeneficiarioBloquear = false;
            this.seccionAdicionalBloquear = false;

            this.contenedor = null;

            for (var key in this.movimiento) {
                this.movimiento[key] = null;
            }

            this.errors = [];

            // Cada vez que se registra, la lista de contenedores puede cambiar
            this.getContenedores();
        },
        registrarConsumoForm() {
            this.reiniciarForm();
            this.movimiento.registra_carta = false;
            this.dialogMovimiento = true;
            this.operacion = "registrar";
            this.seccionTipoMostrar = true;
        },

        verConsumoForm(item) {
            this.operacion = "ver";
            this.idMovimientoVer = item.id;
            this.dialogVerMovimiento = true;
        },

        getTiposMovimiento() {
            axios.post('/api/oxigeno/tipo_movimiento/select', {tipo: 'S'}).then(({data}) => {
                this.tiposMovimiento = data;
            });
        },
        getTiposContenedor() {
            axios.post('/api/oxigeno/tipo_contenedor/select').then(({data}) => {
                this.tiposContenedor = data;
            });
        },
        getContenedores() {
            axios.post('/api/oxigeno/contenedor/select', {consulta: 'S'}).then(({data}) => {
                this.contenedores = data;
            });
        },
        getTiposReceta() {
            axios.post('/api/oxigeno/tipo_receta/select').then(({data}) => {
                this.tiposReceta = data;
            });
        },
        getServicios() {
            axios
                .post(`/api/oxigeno/servicio/select`)
                .then(({data}) => {
                    if (data.message == "OK") {
                        this.servicios = data.resultados;
                    }
                })
        },

        getTiposPropietario() {
            axios.post('/api/oxigeno/tipo_propietario/select').then(({data}) => {
                this.tiposPropietario = data;
            });
        },

        abrirDialogoPropietario() {
            if (this.movimiento.id_tipo_propietario == 3) {
                this.dialogPaciente = true;
            }
        },

        validacionStoreConsumo() {
            switch (parseInt(this.movimiento.id_tipo_movimiento)) {
                // Consumo interno
                case 5:
                    if (this.movimiento.registra_carta === true && this.movimiento.id_carta_garantia === null) {
                        this.swalMessage("Ha indicado que registra carta de garantía, sin embargo la carta no ha sido registrada.", "Error", "error");
                        this.loading = false;
                        return;
                    }
                    break;
                // Donacion
                case 6:
                    break;
                // Venta
                case 7:
                    break;
                // Transferencia
                case 8:
                    break;

            }
        },
        storeConsumo() {
            this.loading = true;
            this.validacionStoreConsumo();
            let url = (this.operacion === "registrar") ? '/api/oxigeno/movimiento/consumo/store' : '/api/oxigeno/movimiento/consumo/update';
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
            mensaje += "Ingrese motivo para dar de baja al registro: \n";
            mensaje += "Se revertirán los consumos y ubicaciones del contenedor de oxígeno. \n";
            let motivo = prompt(mensaje);
            if (motivo) {
                this.loading = true;
                axios.post('/api/oxigeno/movimiento/consumo/baja', {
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
            } else
            {
                this.toastError("Error: Debe indicar un motivo para dar de baja.");
            }
        },

        devolver(item) {
            let mensaje = "";
            mensaje += "Por favor ingrese el motivo de realizar la devolución:\n";
            let motivo = prompt(mensaje);
            if (motivo) {
                this.loading = true;
                axios.post('/api/oxigeno/movimiento/consumo/devolucion', {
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
            } else
            {
                this.toastError("Error: Debe indicar un motivo para registrar devolución.");
            }
        },

        retornarAlmacen(item) {
            let mensaje = "";
            mensaje += "Esta opción moverá la ubicación física del contenedor, a su almacén origen.\n";
            mensaje += "¿Desea continuar?"
            let confirmar = confirm(mensaje);
            if (confirmar) {
                this.loading = true;
                axios.post('/api/oxigeno/movimiento/consumo/retornar', {
                    id: item.id,
                    IdEmpleado: this.$store.getters.GET_USER_ID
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

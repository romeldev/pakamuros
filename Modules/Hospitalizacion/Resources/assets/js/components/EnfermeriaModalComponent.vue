<template>
    <v-row justify="center">
        <v-dialog v-model="modalShowComputed" persistent max-width="800px">
            <v-card>
                <v-card-title>
                    <h6>{{ accionDescripcion }} HOSPITALIZACIÓN</h6>
                </v-card-title>

                <v-tabs v-model="tab">
                    <v-tab href="#tab-ingreso">Ingresos</v-tab>
                </v-tabs>

                <v-form ref="form_hospitalizacion">
                    <v-tabs-items v-model="tab">
                        <v-tab-item value="tab-ingreso">
                            <v-card flat>
                                <v-card-text>
                                    <v-row>
                                        <v-col cols="3" class="pb-0">
                                            <input type="hidden" name="IdPaciente">
                                            <v-text-field
                                                dense
                                                label="N° HC"
                                                v-model="formulario.NroHistoriaClinica"
                                                :disabled="accionDisabledComputed.NroHistoriaClinica"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="9" class="pb-0">
                                            <v-text-field
                                                dense
                                                v-model="formulario.DescripcionPaciente"
                                                label="Apellidos y nombres del paciente"
                                                append-icon="mdi-account-search-outline"
                                                clearable
                                                clear-icon="mdi-close-circle"
                                                :disabled="accionDisabledComputed.DescripcionPaciente"
                                                @click:append="modalPaciente"
                                                @click:clear="limpiarPaciente"
                                                v-on:keyup.enter="modalPaciente"
                                                :error-messages="errores.IdPaciente"
                                            ></v-text-field>
                                        </v-col>
                                    </v-row>
                                    <v-row>
                                        <v-col cols="3" class="pb-0">
                                            <v-text-field
                                                dense
                                                type="date"
                                                v-model="formulario.FechaIngreso"
                                                label="Fecha de ingreso"
                                                clearable
                                                clear-icon="mdi-close-circle"
                                                :disabled="accionDisabledComputed.FechaIngreso"
                                                :error-messages="errores.FechaIngreso"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col cols="3" class="pb-0">
                                            <v-text-field
                                                dense
                                                type="time"
                                                v-model="formulario.HoraIngreso"
                                                label="Hora de ingreso"
                                                clearable
                                                clear-icon="mdi-close-circle"
                                                :disabled="accionDisabledComputed.HoraIngreso"
                                                :error-messages="errores.HoraIngreso"
                                            ></v-text-field>
                                        </v-col>

                                        <v-col class="pt-0 pb-0">
                                            <v-select
                                                dense
                                                outlined
                                                v-model="formulario.IdServicioIngreso"
                                                :items="listas.servicio"
                                                label="Servicio de ingreso"
                                                item-value="IdServicio"
                                                item-text="Nombre"
                                                @change="changeServicioIngreso()"
                                                :disabled="accionDisabledComputed.IdServicioIngreso"
                                                :error-messages="errores.IdServicioIngreso"
                                            ></v-select>
                                        </v-col>
                                    </v-row>

                                    <v-row>
                                        <v-col cols="6" class="pb-0">
                                            <v-col class="pt-0 pb-0">
                                                <v-select
                                                    dense
                                                    outlined
                                                    v-model="formulario.IdCamaIngreso"
                                                    :items="listas.camas"
                                                    label="Cama de ingreso"
                                                    item-value="IdCama"
                                                    item-text="Codigo"
                                                    :disabled="accionDisabledComputed.IdCamaIngreso"
                                                    :error-messages="errores.IdCamaIngreso"
                                                ></v-select>
                                            </v-col>
                                        </v-col>

                                        <v-col class="pt-0 pb-0">
                                            <v-select
                                                dense
                                                outlined
                                                v-model="formulario.IdServicioEgreso"
                                                :items="listas.servicio"
                                                label="Servicio actual / egreso"
                                                item-value="IdServicio"
                                                item-text="Nombre"
                                                :disabled="accionDisabledComputed.IdServicioEgreso"
                                                :error-messages="errores.IdServicioEgreso"
                                            ></v-select>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-tab-item>
                    </v-tabs-items>
                </v-form>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="blue darken-1" text @click="aceptar()"> Aceptar</v-btn>
                    <v-btn color="blue darken-1" text @click="cerrarModal()"> Cerrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
        <EnfermeriaModalPaciente
            :showModal.sync=modalShowPaciente
            :return.sync=returnPaciente
        ></EnfermeriaModalPaciente>

    </v-row>
</template>

<script>
import EnfermeriaModalPaciente from "./EnfermeriaModalPaciente";

export default {
    components: {EnfermeriaModalPaciente},
    props: {
        idCuenta: {type: Number, default: null},
        accion: {type: String, default: ''},
        modalShow: {type: Boolean, default: false},
        //paciente: {type: Object, default: {}},
    },
    data: () => ({

        // Base URI
        baseURI: "/api/hospitalizacion/enfermeria",

        // Interface
        tab: "tab-ingreso",

        // Propiedades compartidas (Paciente)
        modalShowPaciente: false,
        returnPaciente: {},

        // Propiedades compartidas (Cama)
        modalShowCama: false,
        returnCama: {},

        // Listas
        listas: {
            tipoServicio: [],
            servicio: [],
            origen: [],
            fuente: [],
            tipoedad: [],
            plan: [],
            codigoPrestacion: [],
            camas: []
        },

        // Formulario
        formulario: {
            IdPaciente: null,
            FechaIngreso: null,
            FechaEgreso: null,
            HoraIngreso: null,
            HoraEgreso: null,
            IdServicioIngreso: null,
            IdServicioEgreso: null,
            IdCamaIngreso: null,
            IdCamaEgreso: null,
            NroHistoriaClinica: null,
            DescripcionPaciente: null,
            DescripcionCamaIngreso: null,
            DescripcionCamaEgreso: null
        },

        errores: [],

    }),
    computed: {

        accionDescripcion() {
            return this.accion.toUpperCase();
        },

        IdTipoServicioComputed: {
            get() {
                return this.IdTipoServicio;
            },
            set() {

            }
        },


        modalShowComputed:
            {
                get() {
                    return this.modalShow;
                },
                set(value) {
                    this.$emit('update:modalShow', value);
                }
            },

        accionDisabledComputed: {
            get() {
                switch (this.accion) {
                    case 'registrar':
                    default: {
                        return {
                            IdPaciente: false,
                            FechaIngreso: false,
                            FechaEgreso: false,
                            HoraIngreso: false,
                            HoraEgreso: false,
                            IdServicioIngreso: false,
                            IdServicioEgreso: false,
                            IdCamaIngreso: false,
                            IdCamaEgreso: false,
                            NroHistoriaClinica: true,
                            DescripcionPaciente: false,
                            DescripcionCamaIngreso: false,
                            DescripcionCamaEgreso: false
                        }
                    }
                }
            }
        }
    },
    watch: {
        modalShowComputed(value) {
            if (value) {
                // Variables a limpiar cuando se abre la ventana

            }
        },

        returnPaciente(value) {
            if (value) {
                this.formulario.NroHistoriaClinica = value.NroHistoriaClinica;
                this.formulario.DescripcionPaciente = value.ApellidosNombres;
                this.formulario.IdPaciente = value.IdPaciente;
            }
        }

    },
    created() {
        this.getInitialData();
    },

    mounted() {
    },

    methods: {
        cerrarModal() {
            this.setFormularioDatos();
            this.$emit('update:accion', '');
            this.modalShowComputed = false;
            this.$refs.form_hospitalizacion.reset();
            this.errores = [];
        },

        setFormularioDatos() {
            this.formularioDatos = {
                IdCama: null,
                Codigo: null,
                IdServicioPropietario: null,
                IdServicioUbicacionActual: null,
                IdTiposCama: null,
                IdCondicionOcupacion: null,
                IdEstadoCama: null,
                CodigoFisico: null,
                EsVirtual: false,
                IdServicioNuevo: null
            }
        },

        getInitialData() {
            axios.get(`${this.baseURI}/index`)
                .then(({data}) => {
                    this.listas.servicio = data.servicios
                })
        },

        changeServicioIngreso()
        {
            if(this.formulario.IdServicioIngreso) {

                this.formulario.IdServicioEgreso = this.formulario.IdServicioIngreso;

                axios.get(`${this.baseURI}/camas/`+this.formulario.IdServicioIngreso)
                    .then(({data}) => {
                        this.listas.camas = data.camas
                    })
            }
        },


        getTipoAmbiente(codigo) {
            switch (codigo.slice(0, 1)) {
                case 'T':
                    return 'Temporal';
                    break;
                case 'N':
                    return 'Nueva infraestructura';
                    break;
                case 'A':
                    return 'Infraestructura antigua';
                    break;
            }
        },

        // Opciones para paciente
        modalPaciente() {
            this.modalShowPaciente = true;
        },

        limpiarPaciente() {

        },

        aceptar()
        {
            axios.post(`${this.baseURI}/store`, this.formulario)
                .then(({data}) => {
                    if (data.status === 500) {
                        this.$store.dispatch("TOASTR_MESSAGE", {message: data.message, icon: "error"});
                    } else {
                        this.$store.dispatch("TOASTR_MESSAGE", {message: data.message, icon: "success"});
                        this.cerrarModal();
                    }
                })
                .catch((error) => {
                    this.errores = error.response.data.errors;
                });
        }
    }
}
</script>

<template>
    <v-row justify="center">
        <v-dialog v-model="modalShowComputed" persistent max-width="800px">
            <v-card>
                <v-card-title>
                    <h6>{{ accionDescripcion }} CAMA</h6>
                </v-card-title>

                <v-form ref="form_cama">
                    <v-card-text class="pb-0">
                        <v-row>
                            <v-col cols="4" col-md="12">
                                <!--                                <v-select-->
                                <!--                                    dense-->
                                <!--                                    outlined-->
                                <!--                                    v-model="IdTipoServicioComputed"-->
                                <!--                                    :items="tipoServicioLista"-->
                                <!--                                    label="Tipo de servicio"-->
                                <!--                                    item-value="IdTipoServicio"-->
                                <!--                                    item-text="Descripcion"-->
                                <!--                                    :disabled="accionDisabledComputed.IdTipoServicio"-->
                                <!--                                ></v-select>-->

                                <v-text-field
                                    dense
                                    type="text"
                                    v-model="formularioDatos.Codigo"
                                    label="Código de cama (sistema)"
                                    :rules="[reglas.requerido]"
                                    counter
                                    maxlength="5"
                                    autocomplete="false"
                                    :disabled="accionDisabledComputed.Codigo"
                                    :error-messages="errores.Codigo"
                                ></v-text-field>
                                <br>
                                <v-select
                                    :rules="[reglas.requerido]"
                                    dense
                                    outlined
                                    v-model="formularioDatos.IdTiposCama"
                                    :items="tipoCamaLista"
                                    label="Tipo de cama"
                                    item-value="IdTipoCama"
                                    item-text="Descripcion"
                                    :disabled="accionDisabledComputed.IdTipoCama"
                                    :error-messages="errores.IdTiposCama"
                                ></v-select>

                                <v-select
                                    :rules="[reglas.requerido]"
                                    dense
                                    outlined
                                    v-model="formularioDatos.IdEstadoCama"
                                    :items="estadoCamaLista"
                                    label="Estado de cama"
                                    item-value="IdEstadoCama"
                                    item-text="Descripcion"
                                    :disabled="accionDisabledComputed.IdEstadoCama"
                                    :error-messages="errores.IdEstadoCama"
                                ></v-select>

                                <v-select
                                    :rules="[reglas.requerido]"
                                    dense
                                    outlined
                                    v-model="formularioDatos.IdCondicionOcupacion"
                                    :items="condicionOcupacionLista"
                                    label="Condición ocupación"
                                    item-value="IdCondicionOcupacion"
                                    item-text="Descripcion"
                                    :disabled="accionDisabledComputed.IdCondicionOcupacion"
                                    :error-messages="errores.IdCondicionOcupacion"
                                ></v-select>

                                <v-checkbox
                                    label="Cama es virtual"
                                    v-model="formularioDatos.EsVirtual"
                                    :readonly="accionDisabledComputed.EsVirtual"
                                    :disabled="accionDisabledComputed.EsVirtual"
                                    :error-messages="errores.EsVirtual"
                                ></v-checkbox>

                            </v-col>

                            <v-col cols="8" col-md="12">
                                <v-autocomplete
                                    :rules="[reglas.requerido]"
                                    dense
                                    outlined
                                    v-model="formularioDatos.IdServicioPropietario"
                                    :items="servicioPropietarioLista"
                                    label="Servicio Propietario"
                                    item-value="IdServicio"
                                    item-text="Nombre"
                                    :disabled="accionDisabledComputed.IdServicioPropietario"
                                    :error-messages="errores.IdServicioPropietario"
                                >
                                    <template v-slot:item="{ active, item, attrs, on }">
                                        <v-list-item v-on="on" v-bind="attrs" #default="{ active }">
                                            <v-list-item-content>
                                                <v-list-item-title>
                                                    <v-row no-gutters align="center">
                                                        <v-chip class="mr-1" text-color="black" color="grey lighten-3"
                                                                small
                                                                :title="getTipoAmbiente(item.Codigo)"
                                                        >{{ item.Codigo }}
                                                        </v-chip>
                                                        <v-chip class="mr-1" text-color="black" color="blue lighten-4"
                                                                small
                                                        >{{ item.NombreEspecialidad }}
                                                        </v-chip>
                                                        <v-spacer></v-spacer>
                                                        {{ item.Nombre }}
                                                    </v-row>
                                                </v-list-item-title>
                                            </v-list-item-content>
                                        </v-list-item>
                                    </template>

                                </v-autocomplete>
                                  <!--:rules="[reglas.requerido]" -->
                                <v-text-field
                                    dense
                                    type="text"
                                    v-model="formularioDatos.CodigoFisico"
                                    label="Código de cama (físico)"
                                    counter
                                    maxlength="20"
                                    autocomplete="false"
                                    :disabled="accionDisabledComputed.CodigoFisico"
                                    :error-messages="errores.CodigoFisico"
                                ></v-text-field>
                                <br>
                                <v-autocomplete
                                    :rules="[reglas.requerido]"
                                    dense
                                    outlined
                                    v-model="formularioDatos.IdServicioUbicacionActual"
                                    :items="servicioActualLista"
                                    label="Ubicación actual"
                                    item-value="IdServicio"
                                    item-text="Nombre"
                                    :disabled="accionDisabledComputed.IdServicioUbicacionActual"
                                    :error-messages="errores.IdServicioUbicacionActual"
                                >
                                    <template v-slot:item="{ active, item, attrs, on }">
                                        <v-list-item v-on="on" v-bind="attrs" #default="{ active }">
                                            <v-list-item-content>
                                                <v-list-item-title>
                                                    <v-row no-gutters align="center">
                                                        <v-chip class="mr-1" text-color="black" color="grey lighten-3"
                                                                small
                                                                :title="getTipoAmbiente(item.Codigo)"
                                                        >{{ item.Codigo }}
                                                        </v-chip>
                                                        <v-chip class="mr-1" text-color="black" color="blue lighten-4"
                                                                small
                                                        >{{ item.NombreEspecialidad }}
                                                        </v-chip>
                                                        <v-spacer></v-spacer>
                                                        {{ item.Nombre }}
                                                    </v-row>
                                                </v-list-item-title>
                                            </v-list-item-content>
                                        </v-list-item>
                                    </template>

                                </v-autocomplete>
                             
                                <v-autocomplete
                                    dense
                                    outlined
                                    v-model="formularioDatos.IdServicioNuevo"
                                    :items="servicioNuevoLista"
                                    label="Nueva ubicación"
                                    item-value="IdServicio"
                                    item-text="Nombre"
                                    :disabled="accionDisabledComputed.IdServicioNuevo"
                                    :error-messages="errores.IdServicioNuevo"
                                >

                                    <template v-slot:item="{ active, item, attrs, on }">
                                        <v-list-item v-on="on" v-bind="attrs" #default="{ active }">
                                            <v-list-item-content>
                                                <v-list-item-title>
                                                    <v-row no-gutters align="center">
                                                        <v-chip class="mr-1" text-color="black" color="grey lighten-3"
                                                                small
                                                                :title="getTipoAmbiente(item.Codigo)"
                                                        >{{ item.Codigo }}
                                                        </v-chip>
                                                        <v-chip class="mr-1" text-color="black" color="blue lighten-4"
                                                                small
                                                        >{{ item.NombreEspecialidad }}
                                                        </v-chip>
                                                        <v-spacer></v-spacer>
                                                        {{ item.Nombre }}
                                                    </v-row>
                                                </v-list-item-title>
                                            </v-list-item-content>
                                        </v-list-item>
                                    </template>
                                </v-autocomplete>

                                <span>Indique un valor en nuevo servicio cuando la cama sea movilizada físicamente a otro servicio/ambiente</span>

                            </v-col>
                        </v-row>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn color="blue darken-1" text @click="aceptar()"> Aceptar</v-btn>
                        <v-btn color="blue darken-1" text @click="cerrarModal()"> Cerrar</v-btn>
                    </v-card-actions>
                </v-form>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: {
        IdServicioPropietario: {type: Number, default: null},
        IdCama: {type: Number, default: null},
        accion: {type: String, default: ''},
        modalShow: {type: Boolean, default: false}
    },

    created() {
        this.getInitialData();
    },

    data: () => ({
        // Base URI
        // baseURI: "/api/hospitalizacion/camas",
        // apiResource: `/enfermeria/camas-enfermeria`,
        baseURI: "/enfermeria",


        // Listas
        tipoServicioLista: [],
        servicioPropietarioLista: [],
        servicioActualLista: [],
        servicioNuevoLista: [],
        tipoCamaLista: [],
        estadoCamaLista: [],
        condicionOcupacionLista: [],

        // Propiedades del formulario
        formularioDatos: {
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
        },

        // Reglas del formulario
        reglas: {
            requerido: value => !!value || 'Requerido.',
        },
        errores: [],

        // Datos del formulario
        codigoCama: null,

    }),

    watch: {
        modalShowComputed(value) {
            if (value) {
                this.getCama();
                this.formularioDatos.IdServicioNuevo = null;
            }
        },
    },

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
                    case 'registrar': {
                        this.formularioDatos.IdEstadoCama = 1;
                        this.formularioDatos.EsVirtual = false;

                        return {
                            IdTipoServicio: true,
                            Codigo: false,
                            CodigoFisico: false,
                            IdTipoCama: false,
                            IdEstadoCama: true,
                            IdCondicionOcupacion: true,
                            IdServicioPropietario: false,
                            IdServicioUbicacionActual: false,
                            IdServicioNuevo: true,
                            EsVirtual: false
                        }
                    }
                    case 'consultar':
                    case 'eliminar': {
                        return {
                            IdTipoServicio: true,
                            Codigo: true,
                            CodigoFisico: true,
                            IdTipoCama: true,
                            IdEstadoCama: true,
                            IdCondicionOcupacion: true,
                            IdServicioPropietario: true,
                            IdServicioUbicacionActual: true,
                            IdServicioNuevo: true,
                            EsVirtual: true
                        }
                    }
                    case 'modificar': {
                        return {
                            IdTipoServicio: false,
                            Codigo: false,
                            CodigoFisico: false,
                            IdTipoCama: false,
                            IdEstadoCama: false,
                            IdCondicionOcupacion: true,
                            IdServicioPropietario: true,
                            IdServicioUbicacionActual: true,
                            IdServicioNuevo: false,
                            EsVirtual: false
                        }
                    }
                    default: {
                        return {
                            IdTipoServicio: false,
                            Codigo: false,
                            CodigoFisico: false,
                            IdTipoCama: false,
                            IdEstadoCama: false,
                            IdCondicionOcupacion: false,
                            IdServicioPropietario: false,
                            IdServicioUbicacionActual: false,
                            IdServicioNuevo: false,
                            EsVirtual: false
                        }
                    }
                }
            }
        }
    },

    methods: {
        cerrarModal() {
            this.setFormularioDatos();
            this.$emit('update:IdCama', null);
            this.$emit('update:accion', '');
            this.modalShowComputed = false;
            this.$refs.form_cama.reset();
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
            axios.get(`${this.baseURI}/modal_data`)
                .then(({data}) => {
                    this.tipoServicioLista = data.tipoServicioLista
                    this.servicioPropietarioLista = data.servicioPropietarioLista
                    this.servicioActualLista = data.servicioActualLista
                    this.servicioNuevoLista = data.servicioNuevoLista
                    this.tipoCamaLista = data.tipoCamaLista
                    this.estadoCamaLista = data.estadoCamaLista
                    this.condicionOcupacionLista = data.condicionOcupacionLista
                })
        },

    
        getCama() {
            if (this.IdCama) {
                axios.get(`${this.baseURI}/show/${this.IdCama}`)
                    .then(({data}) => {
                        this.formularioDatos = data;
                        this.formularioDatos.IdServicioNuevo = null;
                    });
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

        aceptar() {
            let rpta = confirm("¿Está seguro de continuar?");
            if(!rpta) { return; }

            switch (this.accion) {
                case 'consultar': {
                    this.cerrarModal();
                }
                    break;
                case 'registrar': {
                    axios.post(`${this.baseURI}/store`, this.formularioDatos)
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
                    break;
                case 'modificar': {
                    axios.post(`${this.baseURI}/update/${this.IdCama}`, this.formularioDatos)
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
                    break;

                case 'eliminar': {
                    axios.post(`${this.baseURI}/destroy/${this.IdCama}`, this.formularioDatos)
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
    }
}
</script>

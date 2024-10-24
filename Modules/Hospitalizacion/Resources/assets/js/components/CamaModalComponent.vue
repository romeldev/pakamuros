<template>

        <v-dialog v-model="modalShowComputed" scrollable
                :fullscreen="$vuetify.breakpoint.smAndDown"
                persistent width="800">
            <v-card>
                <v-card-title>
                    <v-icon left v-if="icon">{{ icon }}</v-icon>
                    {{ title }}
                    <v-spacer></v-spacer>
                    <v-btn dark fab x-small color="error" @click="cerrarModal()">
                        <v-icon >mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-divider class="ma-0 mb-2"></v-divider>

                <v-form ref="form_cama">
                    <v-card-text class="pt-3">
                        <v-row>
                            <v-col cols="6" sm="6" md="6">

                                <v-text-field
                                    dense outlined clearable
                                    type="text"
                                    v-model="formularioDatos.Codigo"
                                    label="Código de cama (sistema)"

                                    autocomplete="false"
                                    :disabled="accionDisabledComputed.Codigo"
                                    :error-messages="errores.Codigo"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="6" sm="6" md="6">
                                <v-select
                                    dense clearable
                                    outlined
                                    v-model="formularioDatos.IdTiposCama"
                                    :items="tipoCamaLista"
                                    label="Tipo de cama"
                                    item-value="IdTipoCama"
                                    item-text="Descripcion"
                                    :disabled="accionDisabledComputed.IdTipoCama"
                                    :error-messages="errores.IdTiposCama"
                                ></v-select>
                            </v-col>
                            <v-col cols="6" sm="6" md="6" class="mt-n4">
                                <v-select
                                    dense clearable
                                    outlined
                                    v-model="formularioDatos.IdEstadoCama"
                                    :items="estadoCamaLista"
                                    label="Estado de cama"
                                    item-value="IdEstadoCama"
                                    item-text="Descripcion"
                                    :disabled="accionDisabledComputed.IdEstadoCama"
                                    :error-messages="errores.IdEstadoCama"
                                ></v-select>
                            </v-col>
                            <v-col cols="6" sm="6" md="6" class="mt-n4">
                                <v-select
                                    :rules="[reglas.requerido]"
                                    dense clearable
                                    outlined
                                    v-model="formularioDatos.IdCondicionOcupacion"
                                    :items="condicionOcupacionLista"
                                    label="Condición ocupación"
                                    item-value="IdCondicionOcupacion"
                                    item-text="Descripcion"
                                    :disabled="accionDisabledComputed.IdCondicionOcupacion"
                                    :error-messages="errores.IdCondicionOcupacion"
                                ></v-select>
                            </v-col>
                            <v-col  cols="3" sm="4" md="3" class="mt-n4">
                                <v-checkbox class="custom-checkbox"
                                    label="Cama es virtual"
                                    v-model="formularioDatos.EsVirtual"
                                    :readonly="accionDisabledComputed.EsVirtual"
                                    :disabled="accionDisabledComputed.EsVirtual"
                                    :error-messages="errores.EsVirtual"
                                ></v-checkbox>

                            </v-col>

                            <v-col cols="9" sm="8" md="9" class="mt-n4">
                                <v-autocomplete
                                    dense clearable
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
                            </v-col>
                            <v-col cols="3" sm="4" md="3" class="mt-n4">
                                <v-text-field
                                    dense outlined clearable
                                    type="text"
                                    v-model="formularioDatos.CodigoFisico"
                                    label="Código de cama (físico)"

                                    autocomplete="false"
                                    :disabled="accionDisabledComputed.CodigoFisico"
                                    :error-messages="errores.CodigoFisico"
                                ></v-text-field>
                            </v-col>
                            <v-col cols="9" sm="8" md="9" class="mt-n4">
                                <v-autocomplete
                                    dense clearable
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
                            </v-col>
                            <v-col cols="12" sm="6" md="6" class="mt-n4">
                                <v-autocomplete
                                    dense clearable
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
                            </v-col>

                            <v-col cols="12" sm="6" md="6" class="mt-n4">
                                <span>Indique un valor en nuevo servicio cuando
                                    la cama sea movilizada físicamente a otro servicio/ambiente
                                </span>
                            </v-col>

                        </v-row>
                    </v-card-text>
                    <v-card-actions>
                        <v-spacer></v-spacer>
                        <v-btn class="ma-1" color="primary" @click="aceptar()"> Aceptar</v-btn>
                    </v-card-actions>
                </v-form>
            </v-card>
        </v-dialog>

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
        baseURI: "/api/hospitalizacion/camas",
        icon: 'mdi-bed',
        title: 'Administración de Camas',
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
<style scoped>


    .custom-checkbox >>> label {
        margin-bottom: 0 !important;
        align-items: center;
        justify-content: center;
        justify-items: center;
    }

</style>

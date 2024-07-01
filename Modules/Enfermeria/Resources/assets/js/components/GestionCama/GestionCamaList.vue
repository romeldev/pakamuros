<template>
    <div>
        <v-row class="mt-0 pt-0">
            <v-col cols="6">
                <v-select
                    dense
                    outlined
                    v-model="IdTipoServicio"
                    :items="tipoServicioLista"
                    label="Tipo de servicio"
                    item-value="IdTipoServicio"
                    item-text="Descripcion"
                    disabled
                ></v-select>
            </v-col>
            <v-col cols="6">
                <v-autocomplete
                    dense
                    outlined
                    v-model="IdServicioPropietarioComputed"
                    :items="serviciosLista"
                    label="Servicio / Ambiente"
                    item-value="IdServicio"
                    item-text="Nombre"
                >
                    <template v-slot:item="{ active, item, attrs, on }">
                        <v-list-item v-on="on" v-bind="attrs" #default="{ active }">
                            <v-list-item-content>
                                <v-list-item-title>
                                    <v-row no-gutters align="center">
                                        <v-chip class="mr-1" text-color="black" color="grey lighten-3" small
                                                :title="getTipoAmbiente(item.Codigo)"
                                        >{{ item.Codigo }}
                                        </v-chip>
                                        <v-chip class="mr-1" text-color="black" color="blue lighten-4" small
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
        </v-row>
        <v-row>
            <v-col cols="12">
                <v-data-table
                    dense
                    :headers="cabeceraTabla"
                    :items="listadoTabla"
                    :item-class="setColorRow"
                    :items-per-page="15"
                >
                    <template v-slot:item.estado_cama.Descripcion="{ item }">
                        <v-chip class="mr-1" text-color="black" :color="setColorEstado(item)" small>
                            {{ (item.Estado)?item.estado_cama.Descripcion:'-' }}
                        </v-chip>
                    </template>

                    <template v-slot:item.actions="{ item }">
                            <v-btn v-i color="primary" icon tile x-small @click="consultar(item)">
                                <v-icon>mdi-eye {{ item.IdCama }}</v-icon>
                            </v-btn>
                            <v-btn color="warning" icon tile x-small @click="modificar(item)" v-if="item.Estado">
                                <v-icon>mdi-pencil</v-icon>
                            </v-btn>
                            <v-btn color="error" icon tile x-small @click="eliminar(item)" v-if="item.Estado">
                                <v-icon>mdi-close</v-icon>
                            </v-btn>
                    </template>

                </v-data-table>
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    props: {
        IdTipoServicio: {type: Number, default: null},
        IdServicioPropietario: {type: Number, default: null},
        tipoComportamiento: {type: String, default: 'static'},
        IdCama: {type: Number, default: null},
        accion: {type: String, default: ''},
        modalShow: {type: Boolean, default: false}
    },

    data: () => ({
        // Base URI
        baseURI: "/enfermeria",
        // apiResource: `/enfermeria/camas-enfermeria`,

        // Listas
        tipoServicioLista: [],
        serviciosLista: [],

        // Tabla
        cabeceraTabla: [],
        listadoTabla: []
    }),

    mounted() {
        this.inicializar();
    },

    watch: {
        modalShow(value) {
            if (!value) { this.getListadoCamas(this.IdServicioPropietario) }
        }
    },

    computed: {

        IdServicioPropietarioComputed: {
            get() {
                return this.IdServicioPropietario;
            },
            set(value) {
                if (value != null) {
                    this.getListadoCamas(value);
                    this.$emit('update:IdServicioPropietario', value);
                }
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
    },

    methods: {
        inicializar() {
            this.setConfiguracionTabla();
            this.getInitialData();
        },

        setColorRow(item) {
            return (item.Estado)?'':'text-danger';
        },

        setConfiguracionTabla() {
            this.cabeceraTabla = [
                {text: "Código", value: "Codigo"},
                {text: "N° Físico", value: "CodigoFisico"},
                {text: "Estado", value: "estado_cama.Descripcion"},
                {text: "Apellido Paterno", value: "paciente.ApellidoPaterno"},
                {text: "Apellido Materno", value: "paciente.ApellidoMaterno"},
                {text: "Primer Nombre", value: "paciente.PrimerNombre"},
                {text: "Segundo Nombre", value: "paciente.SegundoNombre"},
                {text: "N° Historia Clínica", value: "paciente.NroHistoriaClinica"},
                {text: "Servicio Actual", value: "servicio_paciente_actual"},
                {text: "", value: "actions", sortable: false},
            ];
        },

        getInitialData() {
            axios.get(`${this.baseURI}/index`)
                .then(({data}) => {
                    this.tipoServicioLista = data.tipoServicioLista
                    this.serviciosLista = data.serviciosLista
                })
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

        getListadoCamas(IdServicioPropietario) {
            axios.get(`${this.baseURI}/list/${IdServicioPropietario}`)
                .then(({data}) => {
                    this.listadoTabla = data;
                })
        },

        consultar(item) {
            this.$emit('update:IdCama', item.IdCama);
            this.$emit('update:accion', 'consultar');
            this.modalShowComputed = true;
        },

        modificar(item) {
            this.$emit('update:IdCama', item.IdCama);
            this.$emit('update:accion', 'modificar');
            this.modalShowComputed = true;
        },

        eliminar(item) {
            this.$emit('update:IdCama', item.IdCama);
            this.$emit('update:accion', 'eliminar');
            this.modalShowComputed = true;
        },

        setColorEstado(item)
        {
            if(item.Estado) {
                switch (item.IdEstadoCama)
                {
                    case 1: return 'light-green lighten-5';
                    case 2: return 'light-blue lighten-5';
                    case 3: return 'red lighten-5';
                    case 4: return 'grey lighten-1';
                    case 5: return 'grey lighten-1';
                }
            }
            return '';
        }
    },
}
</script>

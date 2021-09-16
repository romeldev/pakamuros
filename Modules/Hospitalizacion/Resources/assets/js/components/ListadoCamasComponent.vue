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
                    v-model="IdServicioPropietario"
                    :items="serviciosLista"
                    label="Tipo de servicio"
                    item-value="IdServicio"
                    item-text="Nombre"
                >
                    <template v-slot:item="{ active, item, attrs, on }">
                        <v-list-item v-on="on" v-bind="attrs" #default="{ active }">
                            <v-list-item-content>
                                <v-list-item-title>
                                    <v-row no-gutters align="center">
                                        <v-chip class="mr-1" text-color="black" color="grey lighten-3" small :title="getTipoAmbiente(item.Codigo)"
                                        >{{ item.Codigo }}</v-chip>
                                        <v-chip class="mr-1" text-color="black" color="blue lighten-4" small
                                        >{{ item.NombreEspecialidad }}</v-chip>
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
                    :items-per-page="5"
                ></v-data-table>
            </v-col>
        </v-row>
    </div>
</template>

<script>
export default {
    props: {
        IdTipoServicio: {type: Number, default: null},
        IdServicioPropietario: {type: Number, default: null},
        tipoComportamento: {type: String, default: 'static'},
        cama: {type: Object},
        accion: {type: String, default: ''},
        modalShow: {type: Boolean, default: false}
    },

    data: () => ({
        // Base URI
        baseURI : "/api/hospitalizacion/camas",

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

    methods: {
        inicializar() {
            this.setConfiguracionTabla();
            this.getInitialData();
        },

        setConfiguracionTabla()
        {
            this.cabeceraTabla = [
                {text: "Código", value: "CodCama"},
                {text: "N° Físico", value: "CodigoFisico"},
                {text: "Estado", value: "Estado"},
                {text: "Ape. Paterno", value: "ApellidoPaterno"},
                {text: "Ape. Materno", value: "ApellidoMaterno"},
                {text: "1° Nombre", value: "PrimerNombre"},
                {text: "2° Nombre", value: "SegundoNombre"},
                {text: "Servicio Actual", value: "ServicioActual"},
                { text: "", value: "actions", sortable: false },

            ];
        },

        getInitialData()
        {
            axios.get(`${this.baseURI}/index`)
                .then(({ data }) => {
                    this.tipoServicioLista = data.tipoServicioLista
                    this.serviciosLista    = data.serviciosLista
                })
        },

        getTipoAmbiente(codigo) {
            switch (codigo.slice(0, 1))
            {
                case 'T': return 'Temporal'; break;
                case 'N': return 'Nueva infraestructura'; break;
                case 'A': return 'Infraestructura antigua'; break;
            }
        }
    },
}
</script>

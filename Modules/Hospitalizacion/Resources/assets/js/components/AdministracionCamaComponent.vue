<template>
    <v-container fluid>
        <v-row>
            <v-col cols="12">
                <h4>Administración de camas</h4>
                <hr>
            </v-col>
        </v-row>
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
                <v-select
                    dense
                    outlined
                    v-model="IdServicio"
                    :items="serviciosLista"
                    label="Tipo de servicio"
                    item-value="IdServicio"
                    item-text="Nombre"
                ></v-select>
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

    </v-container>
</template>

<script>
export default {
    props: {
        IdTipoServicio: {type: Number, default: false}
    },

    data: () => ({
        // Listas
        tipoServicioLista: [],
        serviciosLista: [],

        // Seleccion de lista
        IdServicio: null,

        // Tabla
        cabeceraTabla: {},
        listadoTabla: []
    }),

    mounted() {
        this.inicializar();
    },

    methods: {
        inicializar() {
            this.setConfiguracionTabla();
        },

        setConfiguracionTabla()
        {
            this.cabeceraTabla = [
                {text: "", value: "IdCama"},
                {text: "Código", value: "Codigo"},
            ];
        }
    },
}
</script>

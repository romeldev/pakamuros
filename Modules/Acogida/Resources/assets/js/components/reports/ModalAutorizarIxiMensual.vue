<template>
    <v-row justify="center">
        <v-dialog v-model="showModal" persistent max-width="70vw">
            <v-card>
                <v-card-title>
                    Otorgar visto bueno al reporte
                </v-card-title
                >
                <v-card-text class="pb-0">

                    <v-alert type="info">
                        El jefe de farmacia es el encargado de otorgar visto bueno al reporte, previa
                        coordinación con los QF asociados a cada farmacia / almacén. En ese sentido, a continuación
                        se muestra un serie de indicadores asociados al reporte en cuestión, para conocimiento y fines.
                        <br>
                        Una vez se otorgue el visto bueno al reporte, la Unidad de Estadística e Informática migrará
                        la información al sistema SISMED para generar los empaquetados digitales respectivos.
                    </v-alert>

                    <v-data-table
                        dense
                        :headers="cabecera"
                        :items="listado"
                        :items-per-page="10"
                    >
                    </v-data-table>
                </v-card-text>
                <v-card-actions>
                    <v-spacer></v-spacer>
                    <v-btn color="orange darken-1" text @click="autorizar()"> Autorizar</v-btn>
                    <v-btn color="blue darken-1" text @click="close()"> Cerrar</v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </v-row>
</template>

<script>
export default {
    props: ["showModal", "periodo", "codigo", "tipsum"],
    data: () => ({
        loading: false,
        cabecera: [],
        listado: [],
    }),
    watch: {
        showModal(val) {
            if (val == true) {
                this.search();
            }
        },
    },
    mounted() {
        this.cabecera = [
            {
                text: "Clave",
                align: "start",
                value: "clave",
            },
            {text: "Valor", value: "valor"},
        ];
    },
    methods: {
        initialForm() {
            this.listado = [];
        },

        search()
        {
            this.loading = true;
            axios.get(`/api/farmacia/reportes/ixi_mensual/indicadores/${this.periodo}/${this.codigo}/${this.tipsum}`)
            .then(({data}) => {
                this.listado = data;
            });
        },
        close() {
            this.$emit("update:showModal", false);
            this.initialForm();
        },

        autorizar()
        {
            if(confirm(`¿Está seguro de dar visto bueno al reporte de almacén/farmacia de código ${this.codigo}, periodo ${this.periodo} y tipo de suministro: ${this.tipsum}?`))
            {
                axios.post(`/farmacia/reportes/ixi_mensual/autorizar/${this.periodo}/${this.codigo}/${this.tipsum}`)
                .then(({data}) => {
                    if(data.status === 200) {
                        this.$store.dispatch("TOASTR_MESSAGE", {message:data.mensaje, icon:"success"});
                        this.$emit("update:showModal", false);
                        this.initialForm();
                    } else {
                        this.$store.dispatch("TOASTR_MESSAGE", {message:data.mensaje, icon:"error"});
                    }
                });

            }
        },
    },
};
</script>

<style>
</style>

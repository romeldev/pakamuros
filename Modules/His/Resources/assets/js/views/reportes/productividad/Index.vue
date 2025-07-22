<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
            <fieldset>
                <legend class="full-width">
                <v-row dense no-gutters>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                            {{ title }}
                        </v-chip>
                    </v-col>
                    <v-spacer></v-spacer>
                    <!--v-col class="text-right">
                        <v-btn color="#107D42" small dark @click="exportExcel()">
                            <v-icon left> mdi-microsoft-excel </v-icon>Exportar
                        </v-btn>
                    </v-col-->
                </v-row>
            </legend>

        <v-row v-if="isVisible" dense>
            <v-col cols="5" sm="5" md="3">
                <v-text-field v-model="form.FechaDesde"
                    type="date" clearable
                    value-format="yyyy-MM-dd"
                    format="dd/MM/yyyy"
                    label="Fecha Inicio"
                    hide-details dense
                    @keyup.enter="getData()"
                    outlined></v-text-field>
            </v-col>
            <v-col cols="5" sm="5" md="3">
                <v-text-field v-model="form.FechaHasta"
                    type="date" clearable
                    value-format="yyyy-MM-dd"
                    format="dd/MM/yyyy"
                    label="Fecha Fin"
                    hide-details dense
                    @keyup.enter="getData()"
                    outlined></v-text-field>
            </v-col>
            <v-col cols="2" sm="2" md="2">
                <v-btn color="primary" small fab @click="getData()">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
            </v-col>
        </v-row>
            </fieldset>
    </v-card-subtitle>
    <v-card-text>
        <v-row class="ma-0">
            <v-col cols="12" md="6">
                <Productividad ref="Productividad" :loading="loading" />
            </v-col>
            <v-col cols="12" md="6"> </v-col>
        </v-row>
        <!--v-row>
            <v-col cols="12" sm="12" md="12">
                <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                   :items-per-page="10" class="elevation-2 rounded" >
                </v-data-table>
            </v-col>
        </v-row-->
    </v-card-text>
    </v-card>

  </template>

  <script>
import Productividad from "./Productividad.vue";
  export default {
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "PRODUCTIVIDAD",
        loading: false,
        apiReport: "/his/reporte/productividad",
        headers: [],
        medicos: [],
        isVisible: true,  //Controla la visibilidad
        form : new Form({
            IdServicio: null,
            FechaDesde : Moment().subtract(1, 'months').format("YYYY-MM-DD"),
            FechaHasta: Moment().format("YYYY-MM-DD"),
        }),
        meta: {
            departamentos : [],
            especialidades: [],
            servicios: [],
        },
        loadingMeta: false,
        servicios: [],
        items: [],

        headers: [
            { text: "Auditor", value: "Auditor" },
            { text: "Total", value: "Total" },
        ]

    }),
    mounted() {
        //this.getMeta();
        this.getData();
    },
    methods: {
        toggleVisibility() {
            this.isVisible = !this.isVisible; // Cambia la visibilidad
        },

        selected(medicoId){
            this.form.medicoId = medicoId
            this.getData()
        },

        exportExcel(){

            let query = QueryString.stringify({
                ...this.form.data(),
            });
            window.open(`/programacion/prog-medica/excel?${query}`, '_blank')
        },

        async getMeta(){
            try {
                this.loadingMeta = true;
                const params = {service:"getMetaReporteProg"}
                const {data} = await this.form.get('/programacion/common',{params})
                this.meta = data;

            } catch (error) {
                this.$toast("error", error.message);
            }finally {
                this.loadingMeta = false;
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const {data} = await this.form.get(this.apiReport, {
                    params: {
                        ...this.form.data(),
                    }
                })              
                this.items = data.data
                /*let dataset = [];
                let labels = [];

                Object.keys(data).forEach((key) => {
                    const item = data[key];
                    labels.push(key);
                    dataset.push(item.atenciones);
                });*/

                this.$refs.Productividad.setData(labels, dataset);
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

    },
  };
  </script>

  <style>
  </style>

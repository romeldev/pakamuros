<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <fieldset>
                <legend>
                <v-row dense>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                                {{ title }}
                        </v-chip>
                        <!-- <v-btn text small class="font-weight-bold font-custom control-label"
                            :color="isVisible ? 'error' : 'primary'"
                            @click="toggleVisibility"
                            dark>

                            <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                        </v-btn> -->
                    </v-col>
                    <v-spacer></v-spacer>
                        <v-col cols="auto" class="d-flex flex-column flex-sm-row">
                            <v-spacer></v-spacer>
                            <v-btn :block="$vuetify.breakpoint.smAndDown" dark color="#107D42" small @click="exportExcel()">
                                <v-icon left> mdi-microsoft-excel </v-icon>Exportar
                            </v-btn>
                        </v-col>
                </v-row>
            </legend>
            <v-row dense v-if="isVisible">

                <v-col cols="12" sm="6" md="4" class="mb-n2">
                    <v-text-field dense outlined clearable
                        type="search" label="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()">

                        <template #prepend>
                            <v-select dense outlined
                                style="min-width: 140px; transform: translateY(-8px);"
                                :items="filtros"
                                label="Filtro"
                                v-model="form.BuscarPor"
                                hide-details="auto"
                                :error="form.errors.has('BuscarPor')"
                                :error-messages="form.errors.get('BuscarPor')"
                                @search="getData()">
                            </v-select>

                        </template>
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <v-select
                        v-model="form.IdTipoAtencion"
                        :items="meta.tiposAtencion"
                        hide-details="auto"
                        label="Tipo Atención"
                        outlined dense clearable
                        @change="getData()"
                    >
                    </v-select>
                </v-col>
                <v-col cols="5" sm="3" md="2">
                    <v-text-field
                        v-model="form.Sistolica"
                        hide-details="auto"
                        label="Sistólica"
                        outlined dense
                        @keyup.enter="getData()"
                        >
                    </v-text-field>
                </v-col>
                <v-col cols="2" sm="1" md="1" class="d-flex align-center justify-center">
                    <span style="font-size: 1.6rem; font-weight: bold;">/</span>
                </v-col>
                <v-col cols="5" sm="3" md="2">
                    <v-text-field
                        v-model="form.Diasistolica"
                        hide-details="auto"
                        label="Diastólica"
                        outlined dense
                        @keyup.enter="getData()"
                    >
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="5" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="meta.serviciosTriaje"
                        label="Servicio Ingreso"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        class="input-prepend"
                        @change="getData()"
                        >
                    </v-autocomplete>
                </v-col>
                <v-col cols="6" sm="5" md="3">
                    <v-text-field clearable
                        v-model="form.FechaDesde"
                        type="date"
                        value-format="yyyy-MM-dd"
                        format="dd/MM/yyyy"
                        label="Fecha Inicio"
                        hide-details dense
                        outlined
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="5" md="3">
                    <v-text-field clearable
                        v-model="form.FechaHasta"
                        type="date"
                        value-format="yyyy-MM-dd"
                        format="dd/MM/yyyy"
                        label="Fecha Fin"
                        hide-details dense
                        @keyup.enter="getData()"
                        outlined>
                    </v-text-field>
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
            <v-row>
                <v-col cols="12">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" density="compact" class="elevation-2 rounded">

                        <template v-slot:[`item.ApellidosNombre`]="{ item }">
                            {{ item.ApellidosNombre | capitalize }}
                        </template>

                        <!--template v-slot:[`item.Fecha`]="{ item }">
                            {{ $moment(item.FechaIngreso, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }}
                        </template-->
                    </v-data-table>
                </v-col>

                <v-col cols="12" sm="2" md="2">
                        <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="ítems por pagina"
                        hide-details="auto" @change="getData()">
                        </v-select>
                    </v-col>
                    <v-col cols="12" sm="10" md="10">
                        <v-pagination v-model="page" :length="pageCount" total-visible="6"
                            @input="getData(false)">
                        </v-pagination>
                    </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex'
export default {
    props: {
        tipo: String,
    },
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "INGRESOS DIAGNÓSTICOS NO TRASMISIBLES",
        loading: false,
        isVisible: true,  //Controla la visibilidad
        apiReport: "/emergencia/reporte/ingreso-diagnostico-no-trasmisible",
        form : new Form({
            BuscarPor: 'NroCuenta',
            BuscarTexto: null,
            IdServicio: null,
            Diasistolica: null,
            Sitolica: null,
            FechaDesde : Moment().format("YYYY-MM-DD"),
            FechaHasta: Moment().format("YYYY-MM-DD"),
        }),

        items: [],
        page: 1,
        pageCount: 0,
        itemsPerPage: 10,
        pageOptions: [10, 25, 50, 100],

        headers: [
            { text: "N° Cuenta", value: "Cuenta" },
            { text: "Fecha", value: "Fecha" },
            { text: "Paciente", value: "Paciente" },
            { text: "N° Historia Clínica", value: "NroDocumento" },
            { text: "Tipo Atención", value: "TipoAtencionTriaje" },
            { text: "Servicio", value: "ServicioIngreso" },
            { text: "Servicio Atención", value: "ServicioTriaje" },
            { text: "Presión Arterial", value: "Presion" },
            { text: "Motivo Coonsulta", value: "MotivoConsulta" },
            { text: "Diagnósticos", value: "Diagnosticos" },

        ],

        filtros: [
            { text: 'N° Cuenta', value: 'NroCuenta' },
            { text: 'N° Historia Clínica', value: 'NumeroHistoria' },
            //{ text: 'N° Archivo', value: 'NumeroArchivo' },
            { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },

        ],

        meta: {
            serviciosTriaje: [],
            tiposAtencion: []
        }

    }),
    mounted() {
        this.getMeta()
        this.getData()
    },

    computed:{
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),
    },

    methods: {
        selected(pacienteId){
            this.form.pacienteId = pacienteId
            this.getData();
        },

        departamentoChange(){
            this.getData()
            this.servicios = []
            this.form.especialidadId = null
            this.form.servicioId = null
            this.especialidades = this.meta.especialidades.filter(x => x.IdDepartamento == this.form.departamentoId)

        },
        especialidadChange(){
            this.getData()
            this.form.servicioId = null
            this.servicios = this.meta.servicios.filter(x => x.IdEspecialidad == this.form.especialidadId)
        },
        exportPdf(item) {
            window.open(`/emergencia/reportes/${item.IdAtencion}/formato`, '_blank')
        },
        exportExcel(){

            let query = QueryString.stringify({
                ...this.form.data(),
            });
            window.open(`/emergencia/reporte/excel/diagnostico-no-trasmisible?${query}`, '_blank')
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const {data} = await this.form.get(this.apiReport, {
                    params: {...this.form.data(),
                        page: this.page,
                        itemsPerPage: this.itemsPerPage,
                     }
                })
                this.items = data.data
                this.totalItems = data.meta.total;
                this.pageCount = data.meta.last_page;
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getMeta(){
            try {
                this.loadingMeta = true;
                const params = {service:"getMetaDxNoTrasmisibles"}
                const {data} = await this.form.get('/emergencia/common',{params})
                this.meta = data;

            } catch (error) {
                this.$toast("error", error.message);
            }finally {
                this.loadingMeta = false;
            }
        }

    },
  };
  </script>

  <style scoped>
  </style>

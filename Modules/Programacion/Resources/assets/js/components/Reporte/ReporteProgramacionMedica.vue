<template>
    <v-card>
        <v-card-subtitle>
            <fieldset>
                <legend class="full-width">
                <v-row dense no-gutters>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left>{{ icon }}</v-icon>
                            {{ title }}
                        </v-chip>
                        <v-btn text class="font-weight-bold font-custom control-label"
                            :color="isVisible ? 'error' : 'primary'"
                            @click="toggleVisibility"
                            dark>
                            <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                        </v-btn>

                    </v-col>
                    <v-spacer></v-spacer>
                    <v-col class="text-right">
                        <v-btn color="orange lighten-2" class="" small :block="$vuetify.breakpoint.xsOnly" :href="urlPowerBi" target="_blank" style="text-decoration: none;">
                            <img src="./img/powerbi_icon.svg" alt="Power BI" style="width: 24px; height: 24px;"/>
                            Power BI
                        </v-btn>
                        <v-btn color="#107D42" small dark :block="$vuetify.breakpoint.xsOnly" @click="exportExcel()">
                            <v-icon left> mdi-microsoft-excel </v-icon>Exportar
                        </v-btn>
                    </v-col>
                </v-row>
            </legend>

        <v-row v-if="isVisible" dense>
            <v-col cols="6" sm="6" md="4">
                <CBuscadorMedico  @selected="selected" />
            </v-col>
            <v-col cols="6" sm="6" md="4">
                <v-autocomplete dense outlined clearable
                    :items="meta.departamentos"
                    :loading="loadingMeta"
                    label="Departamento Ingreso"
                    v-model="form.departamentoId"
                    hide-details="auto"
                    class="input-prepend"
                    @change="departamentoChange()"
                >
                </v-autocomplete>
            </v-col>
            <v-col cols="6" sm="6" md="4">
                <v-autocomplete dense outlined clearable
                    :items="especialidades"
                    label="Servicio Ingreso"
                    v-model="form.especialidadId"
                    hide-details="auto"
                    class="input-prepend"
                    @change="especialidadChange()"
                >
                </v-autocomplete>
            </v-col>
            <v-col cols="6" sm="6" md="4">
                <v-autocomplete dense outlined clearable
                    :items="servicios"
                    label="Consultorio Ingreso"
                    v-model="form.servicioId"
                    hide-details="auto"
                    @change="getData()"
                    class="input-prepend"
                    >
                </v-autocomplete>
            </v-col>
            <v-col cols="5" sm="5" md="3">
                <v-text-field v-model="form.fecha_desde"
                    type="date" clearable
                    value-format="yyyy-MM-dd"
                    format="dd/MM/yyyy"
                    label="Fecha Inicio"
                    hide-details dense
                    @keyup.enter="getData()"
                    outlined></v-text-field>
            </v-col>
            <v-col cols="5" sm="5" md="3">
                <v-text-field v-model="form.fecha_hasta"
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
        <v-row>
            <v-col cols="12" sm="12" md="12">
                <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering dense
                    hide-default-footer :items-per-page="itemsPerPage" class="elevation-2 rounded" >
                    <template v-slot:[`item.NOMBRE_MEDICO`]="{ item }">
                        {{ item.NOMBRE_MEDICO | capitalize }}
                    </template>
                    <template v-slot:[`item.FECHA_PROGR`]="{ item }">
                        {{ $moment(item.FECHA_PROGR).format('DD/MM/YYYY') }}
                    </template>
                </v-data-table>
            </v-col>
            <v-col cols="12" sm="2" md="2">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Ítems por página"
                hide-details="auto" @change="getData()">
                </v-select>
            </v-col>
            <v-col cols="12" sm="10" md="10">
                <v-pagination v-model="page" :length="pageCount" total-visible="7"
                @input="getData(false)">
            </v-pagination>
            </v-col>
        </v-row>
    </v-card-text>
        <!-- <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                hide-details="auto" @change="getData()">
                </v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)">
            </v-pagination>
        </v-card-actions> -->
    </v-card>

  </template>

  <script>
import { capitalize } from 'lodash';
import CBuscadorMedico from '../../../../../../../resources/js/components/common/CBuscadorMedico.vue';

  export default {
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "Disponibilidad de Citas",
        loading: false,
        apiReport: "/programacion/prog-medica",
        urlPowerBi: "https://app.powerbi.com/view?r=eyJrIjoiMzhmODA4N2EtMmJlOS00N2ViLTgyOTctYzNmZjg4NTcxOTkyIiwidCI6ImQ1NjU3MDA4LTBlYzItNDA3MS04YjZmLTNjYjg0MDUzYjAwMiJ9&pageName=ReportSectionf6d8bfd6b565e694e799",
        headers: [],
        medicos: [],
        isVisible: true,  //Controla la visibilidad
        form : new Form({
            medicoId: null,
            departamentoId: null,
            especialidadId: null,
            servicioId: null,
            fecha_desde : Moment().subtract(1, 'months').format("YYYY-MM-DD"),//Moment().format("YYYY-MM-DD"),
            fecha_hasta: Moment().format("YYYY-MM-DD"),
        }),
        meta: {

            departamentos : [],
            especialidades: [],
            servicios: [],
        },
        loadingMeta: false,
        especialidades: [],
        servicios: [],
        items: [],
        page: 1,
        pageCount: 0,
        itemsPerPage: 10,
        pageOptions: [10, 25, 50, 100],

        headers: [
            { text: "Profesional de la Salud", value: "PROFESION_MEDICO", align: 'center' },
            { text: "Nombre", value: "NOMBRE_MEDICO" },
            { text: "Departamento", value: "Nombre", align: 'center' },
            { text: "Especialidad", value: "ESPECIALIDAD", align: 'center' },
            { text: "Consultorio", value: "CONSULTORIO" },
            { text: "Fecha Prog.", value: "FECHA_PROGR", align: 'center' },
            { text: "Turno", value: "TURNO", align: 'center' },
            { text: "Total Cupos", value: "CUPOS_TOTAL", align: 'center' },
            { text: "Cupos Asignados", value: "CUPOS_ASIGNADOS", align: 'center' },
            { text: "Cupos Libres", value: "CUPOS_LIBRES", align: 'center' },
            { text: "Cupos Adicionales", value: "CUPOS_ADICIONALES", align: 'center' },

        ]

    }),
    mounted() {
        this.getMeta();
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

        departamentoChange(){
            this.servicios = []
            this.form.especialidadId = null
            this.form.servicioId = null
            this.especialidades = this.meta.especialidades.filter(x => x.IdDepartamento == this.form.departamentoId)
            this.getData()

        },
        especialidadChange(){
            this.form.servicioId = null
            this.servicios = this.meta.servicios.filter(x => x.IdEspecialidad == this.form.especialidadId)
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
                    params: {...this.form.data(),
                        page: this.page,
                        itemsPerPage: this.itemsPerPage,
                     }
                })
                this.items = data.data
                this.totalItems = data.total;
                this.pageCount = data.last_page;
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

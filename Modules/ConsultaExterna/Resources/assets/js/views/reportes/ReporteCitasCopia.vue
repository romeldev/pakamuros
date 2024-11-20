<template>
    <v-card outlined elevation="0" class="m-2">
        <v-card-title class="pb-1">
            <v-row>
                <v-col cols="12" class="d-flex">

                    <v-icon left>{{ icon }}</v-icon>{{ title }}
                    <v-spacer></v-spacer>
                    <!-- <v-btn color="orange lighten-2 mr-2" small rounded :href="urlPowerBi" target="_blank" style="text-decoration: none;"> 
                    <img src="./img/powerbi_icon.svg" alt="Power BI" style="width: 24px; height: 24px;"/> 
                    Power BI
                </v-btn> -->
                    <!-- <v-btn color="success" class="mr-2" small rounded @click="exportExcel()">
                    <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
                </v-btn> -->
                    <!-- <v-btn color="primary" small rounded @click="getData()">
                        <v-icon left>mdi-magnify</v-icon>
                        Buscar
                    </v-btn> -->
                    <v-btn color="error" @click.prevent="clickDownload('pdf')" :loading="loading_submit"><v-icon left>
                        mdi-file-document </v-icon>Exportar PDF</v-btn>
                </v-col>
            </v-row>
        </v-card-title>
        <v-card-text class="py-1 px-0">
            <v-row class="m-1">
                <v-col class="col-md-2 col-lg-2">
                    <CBuscadorPaciente @selected="selected" />
                </v-col>
                <v-col class="col-md-2 col-lg-2">
                    <CBuscadorMedico @selected="selectedMedico" />
                </v-col>
                <!-- <v-col class="col-md-3 col-lg-3">
                <v-autocomplete dense outlined clearable
                    :items="meta.departamentos"
                    :loading="loadingMeta"
                    label="Departamento Ingreso"
                    placeholder="Departamento Ingreso"
                    v-model="form.departamentoId"
                    hide-details="auto"
                    class="input-prepend"
                    @change="departamentoChange()"
                >
                </v-autocomplete>
            </v-col> -->
                <!-- <v-col class="col-md-2 col-lg-2">
                <v-autocomplete dense outlined clearable
                    :items="especialidades"
                    item-text="NombreEspecialidad" 
                    item-value="IdEspecialidad" 
                    label="Especialidad Ingreso"
                    placeholder="Especialidad Ingreso"
                    v-model="form.especialidadId"
                    hide-details="auto"
                    class="input-prepend"
                    @change="especialidadChange()"
                >
                </v-autocomplete>
            </v-col> -->
            <v-col cols="12" md="2">
                <v-autocomplete dense hide-details v-model="form.especialidadId" label="Servicios" outlined
                    :items="especialidades" clearable @change="getData()" @keydown.enter="getData()" prepend-inner-icon="mdi-hospital-box">
                </v-autocomplete>
            </v-col>
            <!-- <v-col class="col-md-2 col-lg-2">
                <v-autocomplete dense outlined clearable label="Especialidades" :items="especialidades" placeholder="Especialidades"
                    v-model="form.especialidadId" hide-details="auto" class="input-prepend" @keyup="buscarServicio($event)"
                    @change="especialidadChange()" prepend-inner-icon="mdi-stethoscope">
                </v-autocomplete>
            </v-col> -->
            <v-col cols="12" md="2">
                <v-autocomplete dense hide-details v-model="form.serviciosId" label="Consultorios" outlined
                    :items="servicios" clearable @change="getData()" @keydown.enter="getData()" prepend-inner-icon="mdi-hospital-building">
                </v-autocomplete>
            </v-col>
                <!-- <v-col class="col-md-2 col-lg-2">
                    <v-autocomplete dense outlined clearable :items="servicios" label="Consultorios"
                        placeholder="Servicio Ingreso" v-model="form.servicioId" hide-details="auto" @change="getData()"
                        class="input-prepend" prepend-inner-icon="mdi-hospital-building">
                    </v-autocomplete>
                </v-col> -->
                <v-col class="col-md-2 col-lg-2">
                    <v-text-field v-model="form.fecha_desde" type="date" clearable value-format="yyyy-MM-dd"
                        format="dd/MM/yyyy" label="Fecha Inicio" hide-details dense @keyup.enter="getData()"
                        outlined></v-text-field>
                </v-col>
                <v-col class="col-md-2 col-lg-2">
                    <v-text-field v-model="form.fecha_hasta" type="date" clearable value-format="yyyy-MM-dd"
                        format="dd/MM/yyyy" label="Fecha Fin" hide-details dense @keyup.enter="getData()"
                        outlined></v-text-field>
                </v-col>
            </v-row>
            <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact" class="mt-3">
                <template v-slot:[`item.NOMBRE_MEDICO`]="{ item }">
                    {{ item.NOMBRE_MEDICO | capitalize }}
                </template>
                <template v-slot:[`item.FECHA_PROGR`]="{ item }">
                    {{ $moment(item.FECHA_PROGR).format('DD/MM/YYYY') }}
                </template>
            </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                    hide-details="auto" @change="getData()">
                </v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10" @input="getData(false)">
            </v-pagination>
        </v-card-actions>
    </v-card>

</template>
  
  <script>
import { mapState } from "vuex";
import { capitalize } from 'lodash';
// import CBuscadorMedico from '../../../../../../../resources/js/components/common/CBuscadorMedico.vue';

  export default {
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "Reporte de Citas",
        loading: false,
        // apiReport: "/programacion/prog-medica",
        apiReport: "/externa/report-citas",
        // urlPowerBi: "https://app.powerbi.com/view?r=eyJrIjoiMzhmODA4N2EtMmJlOS00N2ViLTgyOTctYzNmZjg4NTcxOTkyIiwidCI6ImQ1NjU3MDA4LTBlYzItNDA3MS04YjZmLTNjYjg0MDUzYjAwMiJ9&pageName=ReportSectionf6d8bfd6b565e694e799",
        headers: [],
        medicos: [],
        // especialidades: [],
        especialidadId: null,
        form : new Form({
            medicoId: null,
            pacienteId: null,
            departamentoId: null,
            especialidadId: null,
            servicioId: null,
            serviciosId: null,
            fecha_desde : Moment().subtract(1, 'months').format("YYYY-MM-DD"),//Moment().format("YYYY-MM-DD"),
            fecha_hasta: Moment().format("YYYY-MM-DD"),
        }),
        meta: {

            departamentos : [],
            // especialidades: [],
            // servicios: [],
        },
        loadingMeta: false,
        // especialidades: [],
        // servicios: [],
        items: [],
        page: 1,
        pageCount: 0,
        itemsPerPage: 10,
        pageOptions: [10, 25, 50, 100],

        headers: [
            { text: "Nº Historia Clínica", value: "Nº_HC" },
            { text: "Nº Archivo", value: "Nº_Archivo_Cli" },
            { text: "Paciente", value: "Paciente" },
            { text: "Fecha Cita", value: "Fecha_Cita" },
            { text: "Profesión Médico", value: "PROFESION_MEDICO" },
            { text: "Nombre Médico", value: "NOMBRE_MEDICO" },
            { text: "Fecha Atención", value: "Fecha_Cita" },
            { text: "Servicio", value: "ESPECIALIDAD" },
            { text: "Consultorio", value: "CONSULTORIO" },
            
        ]

    }),

    mounted() {
        this.getMeta();
        this.getData();
    },
    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            especialidades: state => state.repo.maestras.especialidades,
            servicios: state => state.repo.maestras.servicios,
        }),
        // serviciosSelected: {
        //     get() {
        //         return JSON.parse(this.form.serviciosId);
        //     },
        //     set(val) {
        //         if (val.length > 0) {
        //             this.form.serviciosId = JSON.stringify(val);
        //         } else {
        //             this.form.serviciosId = null;
        //         }
        //     },
        // },

        // _servicios(){
        //     return this.form.especialidadId ? this.servicios.filter(item => item.IdEspecialidad == this.form.especialidadId) : this.servicios
        // }
    },
    methods: {

        // selected(pacienteId, medicoId) {
        //     this.form.pacienteId = pacienteId;
        //     this.form.medicoId = medicoId;  // Asegúrate de que `medicoId` esté disponible o lo pases como argumento
        //     this.getData();
        // },
        clickDownload(type) {
            let query = QueryString.stringify({
                ...this.form.data(),
            });
            // window.open(`/externa/atenciones/reporte/his?${params}`, "_blank");

            // window.open(`/${this.apiResource}/${type}/?${query}`, "_blank");
            // window.open(`/externa/reporte-citas?${query}`, '_blank')
            window.open(`/externa/reporte-citas/${type}/?${query}`, "_blank");


        },
        selected(pacienteId) {
            this.form.pacienteId = pacienteId;
            this.getData();  // Llama a la función de búsqueda con el nuevo pacienteId
        },

        selectedMedico(medicoId) {
            this.form.medicoId = medicoId;
            this.getData();  // Llama a la función de búsqueda con el nuevo medicoId
        },


        departamentoChange(){
            this.servicios = []
            this.form.especialidadId = null
            this.form.servicioId = null
            this.especialidades = this.meta.especialidades.filter(x => x.IdDepartamento == this.form.departamentoId)
            this.getData()
            
        },
        // especialidadChange(){
        //     this.form.servicioId = null
        //     this.servicios = this.meta.servicios.filter(x => x.IdEspecialidad == this.form.especialidadId)
        //     this.getData()
        // },
        especialidadChange(){
            if (!this.especialidadId) {
                this.especialidades = []
            }
            this.$emit('selected',this.especialidadId)
            
        },
        async buscarServicio(event){
            const dato = event.target.value
            if (dato.length >= 3) {
                this.loading = true
                try {
                const {data} = await axios.post('/externa/buscar-servicio',{
                    data : event.target.value
                });
                this.especialidades = data
                } catch (error) {
                    this.$toast("error", error.message);
                } finally {
                    this.loading = false
                }
            }
            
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
                const params = {service:"getMetaReporteCitas"}
                const {data} = await this.form.get('/externa/common',{params})
                this.meta = data;
                console.log('Datos meta:', this.meta); // Verifica la estructura de los datos meta

                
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
  
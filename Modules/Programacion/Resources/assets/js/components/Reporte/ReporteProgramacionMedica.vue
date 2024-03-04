<template>
    <v-card outlined elevation="0" class="m-2">
      <v-card-title class="pb-1">
        <v-row>
            <v-col cols="12" class="d-flex">
                
                <v-icon left>{{ icon }}</v-icon>{{ title }}
                <v-spacer></v-spacer>
                <v-btn color="orange lighten-2 mr-2" small rounded :href="urlPowerBi" target="_blank" style="text-decoration: none;"> 
                    <img src="./img/powerbi_icon.svg" alt="Power BI" style="width: 24px; height: 24px;"/> 
                    Power BI
                </v-btn>
                <v-btn color="success" class="mr-2" small rounded @click="exportExcel()">
                    <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
                </v-btn>
                <v-btn color="primary" small rounded @click="getData()">
                    <v-icon left>mdi-magnify</v-icon>
                    Buscar
                </v-btn>
            </v-col>
        </v-row>
        </v-card-title>
        <v-card-text class="py-1 px-0">
        <v-row class="m-1">
            <v-col class="col-md-3 col-lg-3">
                <v-autocomplete dense outlined clearable
                    label="Médico"
                    :items="medicos"
                    placeholder="Médico"
                    v-model="form.medicoId"
                    hide-details="auto"
                    class="input-prepend"
                    @keyup="buscarMedico($event)"
                    prepend-inner-icon="mdi-account-search"
                >
                </v-autocomplete>
            </v-col>
            <v-col class="col-md-3 col-lg-3">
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
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-autocomplete dense outlined clearable
                    :items="especialidades"
                    label="Especialidad Ingreso"
                    placeholder="Especialidad Ingreso"
                    v-model="form.especialidadId"
                    hide-details="auto"
                    class="input-prepend"
                    @change="especialidadChange()"
                >
                </v-autocomplete>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-autocomplete dense outlined clearable
                    :items="servicios"
                    label="Servicio Ingreso"
                    placeholder="Servicio Ingreso"
                    v-model="form.servicioId"
                    hide-details="auto"
                    class="input-prepend"
                    >
                </v-autocomplete>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field v-model="form.fecha_desde" type="date" clearable
                    value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Inicio" hide-details dense
                    outlined></v-text-field>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field v-model="form.fecha_hasta" type="date" clearable
                    value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Fin" hide-details dense
                    outlined></v-text-field>
            </v-col>
        </v-row>
        <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
            hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact" class="mt-3">
        </v-data-table>
        </v-card-text>
        <v-card-actions>
            <div style="width: 180px">
                <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="Registros por pagina"
                hide-details="auto" @change="getData()">
                </v-select>
            </div>
            <v-pagination class="mx-auto" v-model="page" :length="pageCount" total-visible="10"
                @input="getData(false)">
            </v-pagination>
        </v-card-actions>
    </v-card>
    <!--v-row class="fill-height justify-center align-center">
        <v-col class="col-md-6 col-mg-6 text-center">
            <v-card outlined class="m-4 elevation-1">
                <v-card-title>
                    {{title}}
                </v-card-title>
                <v-card-text>
                    <v-row>
                        <v-col class="col-md-12">
                            <v-autocomplete dense outlined clearable
                            :items="meta.departamentos"
                            :loading="loadingMeta"
                            label="Departamento"
                            placeholder="Departamento"
                            v-model="form.departamentoId"
                            hide-details="auto"
                            class="input-prepend"
                            @change="departamentoChange()"
                            >
                            </v-autocomplete>
                        </v-col>
                        <v-col class="col-md-12">
                            <v-autocomplete dense outlined clearable
                            :items="especialidades"
                            label="Especialidad"
                            placeholder="Especialidad"
                            v-model="form.especialidadId"
                            hide-details="auto"
                            class="input-prepend"
                            @change="especialidadChange()"
                            >
                            </v-autocomplete>
                        </v-col>
                        <v-col class="col-md-12">
                            <v-autocomplete dense outlined clearable
                            :items="servicios"
                            label="Servicio"
                            placeholder="Servicio"
                            v-model="form.servicioId"
                            hide-details="auto"
                            :error="form.errors.has('departamentoId')"
                            :error-messages="form.errors.get('departamentoId')"
                            class="input-prepend"
                            >
                            </v-autocomplete>
                        </v-col>
                        <v-col class="col-md-6 col-lg-6">
                            <v-text-field v-model="form.fecha_desde" type="date" clearable
                                value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Inicio" hide-details dense
                                outlined></v-text-field>
                        </v-col>
                        <v-col class="col-md-6 col-lg-6">
                            <v-text-field v-model="form.fecha_hasta" type="date" clearable
                                value-format="yyyy-MM-dd" format="dd/MM/yyyy" label="Fecha Fin" hide-details dense
                                outlined></v-text-field>
                        </v-col>
                        <v-col class="col-md-12">
                            <v-btn color="success" @click="exportExcel()">
                                <v-icon left> mdi-microsoft-excel </v-icon>Exportar Excel
                            </v-btn>
                            <v-btn color="orange lighten-2" :href="urlPowerBi" target="_blank"> 
                                <img src="./img/powerbi_icon.svg" alt="Power BI" style="width: 24px; height: 24px;"/> 
                                Power BI
                            </v-btn>
                        </v-col>
                        
                        
                    </v-row>
                    
                    
                </v-card-text>
            </v-card>
        </v-col>
    </v-row-->
    
  </template>
  
  <script>
  export default {
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "Disponibilidad de Citas",
        loading: false,
        apiReport: "/programacion/prog-medica",
        urlPowerBi: "https://app.powerbi.com/view?r=eyJrIjoiMzhmODA4N2EtMmJlOS00N2ViLTgyOTctYzNmZjg4NTcxOTkyIiwidCI6ImQ1NjU3MDA4LTBlYzItNDA3MS04YjZmLTNjYjg0MDUzYjAwMiJ9&pageName=ReportSectionf6d8bfd6b565e694e799",
        headers: [],
        medicos: [],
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
            { text: "Profesión Médico", value: "PROFESION_MEDICO" },
            { text: "Nombre Médico", value: "NOMBRE_MEDICO" },
            { text: "Departamento", value: "Nombre" },
            { text: "Especialidad", value: "ESPECIALIDAD" },
            { text: "Consultorio", value: "CONSULTORIO" },
            { text: "Fecha Prog.", value: "FECHA_PROGR" },
            { text: "Turno", value: "TURNO" },
            { text: "Total Cupos", value: "CUPOS_TOTAL" },
            { text: "Cupos Asignados", value: "CUPOS_ASIGNADOS" },
            { text: "Cupos Libres", value: "CUPOS_LIBRES" },
            { text: "Cupos Adicionales", value: "CUPOS_ADICIONALES" },
            
        ]

    }),
    mounted() {
        this.getMeta();
        this.getData();
    },
    methods: {
        departamentoChange(){
            this.servicios = []
            this.form.especialidadId = null
            this.form.servicioId = null
            this.especialidades = this.meta.especialidades.filter(x => x.IdDepartamento == this.form.departamentoId)
            
        },
        especialidadChange(){
            this.form.servicioId = null
            this.servicios = this.meta.servicios.filter(x => x.IdEspecialidad == this.form.especialidadId)
        },
        exportExcel(){

            let query = QueryString.stringify({
                ...this.form.data(),
            });
            window.open(`/programacion/prog-medica/excel?${query}`, '_blank')
        },
        async buscarMedico(event){
            const dato = event.target.value
            if (dato.length >= 4) {
                try {
                const {data} = await axios.post('/programacion/buscar-medico',{
                    data : event.target.value
                });
                this.medicos = data
                //console.log('data::'+JSON.stringify(data));
            } catch (error) {
                this.$toast("error", error.message);
            }
            }
            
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
  
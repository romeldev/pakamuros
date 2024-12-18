<template>
    <v-card outlined elevation="0" class="m-2">
      <v-card-title class="pb-1">
        <v-row>
            <v-col cols="12" class="d-flex">
                
                <v-icon left>{{ icon }}</v-icon>{{ title }}
                <v-spacer></v-spacer>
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
        <v-row class="px-3">

            <v-col cols="12" md="4">
                <v-text-field dense outlined clearable 
                    type="search" placeholder="Buscar filtro"
                    v-model="form.BuscarTexto" 
                    hide-details="auto" 
                    :error="form.errors.has('BuscarTexto')"
                    :error-messages="form.errors.get('BuscarTexto')" 
                    @keyup.enter="getData()">

                    <template #prepend>
                        <v-select dense outlined
                            style="min-width: 200px; transform: translateY(-6px);"
                            :items="filtros" 
                            placeholder="Filtro" 
                            v-model="form.BuscarPor" 
                            hide-details="auto"
                            :error="form.errors.has('BuscarPor')" 
                            :error-messages="form.errors.get('BuscarPor')"
                            @search="getData()">
                        </v-select>

                    </template>
                </v-text-field>
            </v-col>

            <v-col class="col-md-4 col-lg-3">
                <v-autocomplete dense outlined clearable
                    :items="meta.serviciosTriaje"
                    label="Servicio Ingreso"
                    placeholder="Servicio Ingreso"
                    v-model="form.IdServicio"
                    hide-details="auto"
                    class="input-prepend"
                    @change="getData()"
                    >
                </v-autocomplete>
            </v-col>
            <v-col md="1">
                <v-text-field
                    v-model="form.Sistolica"
                    hide-details="auto"
                    label="Sistólica"
                    placeholder="Sistólica"
                    outlined
                    dense
                    @keyup.enter="getData()"
                    >
                </v-text-field>
            </v-col>
            <v-col cols="1" class="d-flex align-center justify-center p-0" style="max-width: 30px;">
                <span style="font-size: 1.2rem; font-weight: bold;">/</span>
            </v-col>
            <v-col md="1">
                <v-text-field
                    v-model="form.Diasistolica"
                    hide-details="auto"
                    label="Diastólica"
                    placeholder="Diastólica"
                    outlined
                    dense
                    @keyup.enter="getData()"
                >
                </v-text-field>
            </v-col>
            <v-col md="2">
                <v-select
                    v-model="form.IdTipoAtencion"
                    :items="meta.tiposAtencion"
                    hide-details="auto"
                    label="Tipo Atención"
                    outlined
                    dense
                    clearable
                    @change="getData()"
                >
                </v-select>
            </v-col>

            <v-col class="col-md-6 col-lg-2">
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
            <v-col class="col-md-2 col-lg-2">
                <v-text-field clearable 
                    v-model="form.FechaHasta" 
                    type="date" 
                    value-format="yyyy-MM-dd" 
                    format="dd/MM/yyyy" 
                    label="Fecha Fin" 
                    hide-details 
                    dense
                    @keyup.enter="getData()"
                    outlined></v-text-field>
            </v-col>
        </v-row>
        <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
            hide-default-footer :items-per-page="itemsPerPage" mobile-breakpoint="0" density="compact" class="mt-3">

            <template v-slot:[`item.ApellidosNombre`]="{ item }">
                {{ item.ApellidosNombre | capitalize }}
            </template>

            <!--template v-slot:[`item.Fecha`]="{ item }">
                {{ $moment(item.FechaIngreso, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }}
            </template-->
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
  </template>
  
  <script>
import { mapState } from 'vuex'
export default {
    props: {
        tipo: String,
    },
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "Ingresos Diagnósticos no Trasmisibles",
        loading: false,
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
  
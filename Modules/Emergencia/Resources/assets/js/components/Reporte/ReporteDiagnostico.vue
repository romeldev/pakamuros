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
        <v-row class="m-1">
            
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
                    @change="getData()"
                    >
                </v-autocomplete>
            </v-col>
            <v-col class="col-md-3 col-lg-3">
                <v-autocomplete dense outlined clearable
                    label="Paciente"
                    :items="pacientes"
                    placeholder="Paciente [Apellidos y Nombres]"
                    v-model="form.pacienteId"
                    hide-details="auto"
                    class="input-prepend"
                    @change="pacienteChange()"
                    @keyup="buscarPaciente($event)"
                    prepend-inner-icon="mdi-account-search"
                >
                </v-autocomplete>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field dense outlined clearable
                    label="Nro Cuenta"
                    placeholder="Nro Cuenta"
                    v-model="form.cuentaAtencion"
                    hide-details="auto"
                    class="input-prepend"
                    @keyup.enter="getData()"
                >
                </v-text-field>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field dense outlined clearable
                    label="Nro Archivo"
                    placeholder="Nro Archivo"
                    v-model="form.archivo"
                    hide-details="auto"
                    class="input-prepend"
                    @keyup.enter="getData()"
                >
                </v-text-field>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field dense outlined clearable
                    label="Nro Historia"
                    placeholder="Nro Historia"
                    v-model="form.historia"
                    hide-details="auto"
                    class="input-prepend"
                    @keyup.enter="getData()"
                >
                </v-text-field>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-select hide-details dense
                    :items="tipoFiltro"
                    v-model="form.filtroFecha"
                    outlined
                    label="Tipo"
                    @change="getData()"
                ></v-select>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field v-model="form.fecha_desde" type="date" clearable
                    value-format="yyyy-MM-dd" 
                    format="dd/MM/yyyy" 
                    label="Fecha Inicio" 
                    hide-details dense
                    outlined
                    @keyup.enter="getData()"
                    ></v-text-field>
            </v-col>
            <v-col class="col-md-2 col-lg-2">
                <v-text-field v-model="form.fecha_hasta" type="date" clearable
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
            <!--template v-slot:[`item.ServicioIngreso.Nombre`]="{ item }">
                {{ item.ServicioIngreso.Nombre | capitalize }}
            </template-->
            <template v-slot:[`item.FechaIngreso`]="{ item }">
                {{ $moment(item.FechaIngreso, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }}
            </template>
            <template v-slot:[`item.FechaEgreso`]="{ item }">
                {{ $moment(item.FechaEgreso, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }}
            </template>
            <template v-slot:[`item.CuentaDescripcion`]="{ item }" >
                <v-chip x-small dark
                    :color="item.CuentaColor"
                >{{item.CuentaDescripcion}}</v-chip>
            </template>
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

export default {
    props: {
        tipo: String,
    },
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "Emergencia Diagnóstico",
        loading: false,
        apiReport: "/emergencia/reporte/atencion-diagnostico",
        headers: [],
        pacientes: [],
        form : new Form({
            filtroFecha: 'I',
            archivo: null,
            departamentoId: null,
            especialidadId: null,
            servicioId: null,
            tipoServicio: null,
            fecha_desde : Moment().format("YYYY-MM-DD"),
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

        tipoFiltro : [
            { text: "Ingreso", value: "I" },
            { text: "Egreso", value: "E" },
        ],

        headers: [
            { text: "Nro Cuenta", value: "IdCuentaAtencion" },
            { text: "Nro Archivo", value: "paciente.NroHistoriaClinica" },
            { text: "Nro Historia", value: "paciente.NroDocumento" },
            { text: "Paciente", value: "ApellidosNombre" },
            { text: "Fuente Financiamiento", value: "fuenteFinanciamiento.Descripcion" },
            { text: "Estado", value: "CuentaDescripcion", align: 'center' },
            { text: "Fecha Ingreso", value: "FechaIngreso" },
            { text: "Servicio Ingreso", value: "ServicioIngreso.Nombre" },
            { text: "DX Ingreso", value: "DXIngreso" },
            { text: "Gravedad", value: "Gravedad.Descripcion" },
            { text: "Fecha Egreso", value: "FechaEgreso" },
            { text: "Servicio Egreso", value: "ServicioEgreso.Nombre" },
            { text: "DX Egreso", value: "DXEgreso" },
            { text: "Tipo Alta", value: "TipoAlta.Descripcion" },
            { text: "Condición Alta", value: "CondicionAlta.Descripcion" },
        ],
    }),
    mounted() {
        this.title = this.tipo == 'H' ? "Hospitalización Diagnóstico" :  "Emergencia Diagnóstico" 
        this.form.tipoServicio = this.tipo ? this.tipo : 'E'
        this.getMeta()
        this.getData()
       
    },
    methods: {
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
        pacienteChange(){
            this.getData()
            if (!this.form.pacienteId) {
                this.pacientes = []
            }
            
        },
        async buscarPaciente(event){
            const dato = event.target.value
            if (dato.length >= 3) {
                try {
                    const {data} = await axios.post('/emergencia/buscar-paciente',{
                        data : event.target.value
                    });
                    this.pacientes = data
                } catch (error) {
                    this.$toast("error", error.message);
                }
            }
  
        },
        exportExcel(){

            let query = QueryString.stringify({
                ...this.form.data(),
            });
            window.open(`/emergencia/excel?${query}`, '_blank')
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
                const params = {service:"getMetaDx"}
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
  
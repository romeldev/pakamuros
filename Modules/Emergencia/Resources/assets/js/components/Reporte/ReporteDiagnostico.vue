<template>
    <v-card outlined>
        <v-card-subtitle class="pa-3 ml-2 mr-2 mt-1">

            <legend class="full-width">
                <v-row dense no-gutters justify="space-between">
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left>{{ icon }}</v-icon>
                                {{ title }}
                        </v-chip>
                        <v-btn text small class="font-weight-bold font-custom control-label"
                            :color="isVisible ? 'error' : 'primary'"
                            @click="toggleVisibility"
                            dark>

                            <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                        </v-btn>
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


            <v-row v-if="isVisible" class="mt-2">

                <v-col cols="12" sm="6" md="3">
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
                <v-col cols="12" sm="6" md="3">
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
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="servicios"
                        label="Consultorio Ingreso"
                            v-model="form.servicioId"
                        hide-details="auto"
                        class="input-prepend"
                        @change="getData()"
                        >
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" md="3">
                    <CBuscadorPaciente @selected="selected" />
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field dense outlined clearable
                        label="N° Cuenta"
                    v-model="form.cuentaAtencion"
                        hide-details="auto"
                        class="input-prepend"
                        @keyup.enter="getData()"
                    >
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field dense outlined clearable
                        label="N° Archivo"
                        v-model="form.archivo"
                        hide-details="auto"
                        class="input-prepend"
                        @keyup.enter="getData()"
                    >
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-text-field dense outlined clearable
                        label="N° Historia"
                        v-model="form.historia"
                        hide-details="auto"
                        class="input-prepend"
                        @keyup.enter="getData()"
                    >
                    </v-text-field>
                </v-col>
                <v-col cols="6" sm="6" md="3">
                    <v-select hide-details dense
                        :items="tipoFiltro"
                        v-model="form.filtroFecha"
                        outlined clearable
                        label="Tipo"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="5" sm="4" md="4">
                    <v-text-field v-model="form.fecha_desde" type="date" clearable
                        value-format="yyyy-MM-dd"
                        format="dd/MM/yyyy"
                        label="Fecha Inicio"
                        hide-details dense
                        outlined
                        @keyup.enter="getData()"
                        ></v-text-field>
                </v-col>
                <v-col cols="5" sm="4" md="4">
                    <v-text-field v-model="form.fecha_hasta" type="date" clearable
                        value-format="yyyy-MM-dd"
                        format="dd/MM/yyyy"
                        label="Fecha Fin"
                        hide-details
                        dense
                        @keyup.enter="getData()"
                        outlined></v-text-field>
                </v-col>
                <v-col cols="2" sm="3" md="3">
                    <v-btn color="primary" small fab @click="getData()">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
            </v-row>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="12" md="12">
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering dense
                        hide-default-footer :items-per-page="itemsPerPage" class="mt-2 elevation-2 rounded">

                        <template v-slot:[`item.ApellidosNombre`]="{ item }">
                            {{ item.ApellidosNombre | capitalize }}
                        </template>
                        <!--template v-slot:[`item.ServicioIngreso.Nombre`]="{ item }">
                            {{ item.ServicioIngreso.Nombre | capitalize }}
                        </template-->
                        <!--template v-slot:[`item.FechaIngreso`]="{ item }">
                            {{ $moment(item.FechaIngreso, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.FechaEgreso`]="{ item }">
                            {{ $moment(item.FechaEgreso, "YYYY-MM-DD HH:mm").format('DD/MM/YYYY HH:mm') }}
                        </template-->
                        <template v-slot:[`item.CuentaDescripcion`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.CuentaColor"
                            >{{item.CuentaDescripcion}}</v-chip>
                        </template>
                    </v-data-table>
                </v-col>

                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="ítems por pagina"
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
    </v-card>
</template>

<script>
import CBuscadorPaciente from '../../../../../../../resources/js/components/common/CBuscadorPaciente.vue';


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
        isVisible: false,  //Controla la visibilidad
        form : new Form({
            filtroFecha: 'I',
            archivo: null,
            departamentoId: null,
            especialidadId: null,
            servicioId: null,
            tipoServicio: null,
            pacienteId: null,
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
            { text: "N° Cuenta", value: "IdCuentaAtencion", align: 'center' },
            { text: "N° Archivo", value: "paciente.NroHistoriaClinica", align: 'center' },
            { text: "N° Historia", value: "paciente.NroDocumento", align: 'center' },
            { text: "Paciente", value: "ApellidosNombre", align: 'center' },
            { text: "Fuente Financiamiento", value: "fuenteFinanciamiento.Descripcion", align: 'center' },
            { text: "Estado", value: "CuentaDescripcion", align: 'center' },
            { text: "Fecha Ingreso", value: "FechaIngreso", align: 'center' },
            { text: "Consultorio Ingreso", value: "ServicioIngreso.Nombre", align: 'center' },
            { text: "DX Ingreso", value: "DXIngreso", align: 'center' },
            { text: "Gravedad", value: "Gravedad.Descripcion", align: 'center' },
            { text: "Fecha Egreso", value: "FechaEgreso", align: 'center' },
            { text: "Consultorio Egreso", value: "ServicioEgreso.Nombre", align: 'center' },
            { text: "DX Egreso", value: "DXEgreso", align: 'center' },
            { text: "Tipo Alta", value: "TipoAlta.Descripcion", align: 'center' },
            { text: "Condición Alta", value: "CondicionAlta.Descripcion", align: 'center' },
        ],
    }),
    mounted() {
        this.title = this.tipo == 'H' ? "Hospitalización Diagnóstico" :  "Emergencia Diagnóstico"
        this.form.tipoServicio = this.tipo ? this.tipo : 'E'
        this.getMeta()
        this.getData()

    },
    methods: {
        selected(pacienteId){
            this.form.pacienteId = pacienteId
            this.getData();
        },
        toggleVisibility() {
            this.isVisible = !this.isVisible; // Cambia la visibilidad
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
    .bordered-subtitle {
        border: 1px solid #313030;  /* Ajusta el color y estilo del borde */
        padding: 16px;           /* Ajusta el padding si es necesario */
        border-radius: 4px;      /* Opcional: Añadir bordes redondeados */
    }
  </style>

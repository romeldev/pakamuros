<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
            <fieldset>
                <legend>
                <v-row dense>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                                {{ title }} <template v-if="totalItems != null">- {{ totalItems }}</template>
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
                <v-col cols="12" sm="6" md="6" class="mb-n2">
                    <v-text-field dense outlined clearable
                        type="search" label="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()">

                        <template #prepend >
                            <v-select dense outlined
                                style="min-width: 120px; transform: translateY(-8px);"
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
                <v-col cols="12" sm="6" md="3" lg="3">
                    <v-autocomplete dense outlined clearable
                        :items="serviciosCe"
                        label="Consultorio Ingreso"
                            v-model="form.servicioId"
                        hide-details="auto"
                        class="input-prepend"
                        @change="getData()"
                        >
                    </v-autocomplete>
                </v-col>
                <v-col cols="auto">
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
                    <v-data-table :headers="headers" :items="items" :loading="loading" disable-sort disable-filtering
                        hide-default-footer :items-per-page="itemsPerPage" class="elevation-2 rounded">

                        <template v-slot:[`item.ApellidosNombre`]="{ item }">
                            {{ item.ApellidosNombre | capitalize }}
                        </template>
                        <template v-slot:[`item.TipoCama`]="{ item }" >
                             <!-- class="d-flex justify-center" style="min-width: 120px; max-width: 120px;" -->
                            <v-chip rounded :color="item.EsAislado ? 'red' : 'info'" dark small
                                :title="item.EsAislado ? 'Aislada' : 'Normal'">
                                    {{ (item.TipoCama + ' - ' + item.Codigo).toUpperCase() }}
                            </v-chip>
                        </template>
                        <template v-slot:[`item.Paciente.Edad`]="{ item }" >
                            <!-- <div class="d-flex align-center justify-canter"> -->
                                <v-chip small outlined :color="item.Paciente.IdTipoSexo === 1 ? 'primary' : (item.Paciente.IdTipoSexo === 2 ? 'pink' : 'grey')" class="ma-1" >
                                    <v-icon size="20" left>
                                        {{ item.Paciente.IdTipoSexo === 1 ? 'mdi-face-man' : (item.Paciente.IdTipoSexo === 2 ? 'mdi-face-woman' : 'mdi-gender-non-binary') }}
                                    </v-icon> 
                                    {{ item.Paciente.Edad }}
                                </v-chip>
                            <!-- </div> -->
                        </template>
                    </v-data-table>
                </v-col>

                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined v-model="itemsPerPage" :items="[10, 25, 50, 100]" label="ítems por pagina"
                    hide-details="auto" @change="getData()">
                    </v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination v-model="page" :length="pageCount" total-visible="5"
                        @input="getData(false)">
                    </v-pagination>
                </v-col>
            </v-row>
        </v-card-text>
    </v-card>
</template>

  <script>
import {mapState} from 'vuex'
export default {
    props: {
        tipo: String,
    },
    data: () => ({
        icon: "mdi-clipboard-account",
        title: "ESTANCIA ACTUAL DE PACIENTES",
        loading: false,
        apiReport: "/emergencia/reporte/pacientesactuales",
        headers: [],
        pacientes: [],
        totalItems: null,
        isVisible: true,  //Controla la visibilidad
        form : new Form({
            BuscarPor: 'NroCuenta',
            BuscarTexto: null,
            servicioId: null,
            // tipoServicio: null,
            pacienteId: null,
        }),
        loadingMeta: false,
        items: [],
        page: 1,
        pageCount: 0,
        itemsPerPage: 10,
        pageOptions: [10, 25, 50, 100],

        headers: [
            { text: "N° Cuenta", value: "IdAtencion", align: 'center' },
            { text: "N° Historia Clínica", value: "Paciente.NumeroHistoria", align: 'center' },
            { text: "Paciente", value: "Paciente.ApellidosNombres", align: 'left' },
            { text: "Edad", value: "Paciente.Edad", align: 'center' },
            { text: "Financiamiento", value: "Financiamiento", align: 'center' },
            { text: "Cama", value: "TipoCama", align: 'center' },
            { text: "Consultorio/Ambiente Actual", value: "ServicioActual", align: 'center' },
            // { text: "Es Aislado", value: "EsAislado", align: 'center' },
            { text: "Estancia Actual", value: "TiempoEstancia.HoraReal", align: 'center' },
            { text: "Estancia Total", value: "TiempoEstanciaTotal.HoraReal", align: 'center' },
        ],

        filtros: [
            { text: 'N° Cuenta', value: 'NroCuenta' },
            { text: 'N° Historia Clínica', value: 'NumeroHistoria' },
            { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },

        ],
    }),
    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios.sort((a, b) => a.text.localeCompare(b.text)),
        }),

        serviciosCe() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2 || servicio.IdTipoServicio == 3)
        },

    },
    mounted() {
        // this.title = this.tipo == 'H' ? "HOSPITALIZACIÓN PACIENTES" :  "EMERGENCIA PACIENTES"
        // this.form.tipoServicio = this.tipo ? this.tipo : 'E'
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
        exportExcel(){

            // Clonar parámetros actuales excluyendo paginación
            const params = {
                ...this.form.data(),
                format: 'excel' // Agregar flag para Excel
            };
            
            const query = QueryString.stringify(params);
            window.open(`${this.apiReport}?${query}`, '_blank');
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

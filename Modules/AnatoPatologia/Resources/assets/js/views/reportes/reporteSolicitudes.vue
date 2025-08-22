<template>
    <v-card class="elevation-0">
        <v-card-subtitle>
            <fieldset>
                <legend class="full-width">
                <v-row>
                    <v-col cols="auto">
                        <v-chip small label outlined>
                            <v-icon left small>{{ icon }}</v-icon>
                            {{ title }}
                        </v-chip>
                        <!-- <v-btn small text class="font-weight-bold font-custom control-label"
                            :color="isVisible ? 'error' : 'primary'"
                            @click="toggleVisibility"
                            dark>
                            <strong>{{ isVisible ? '- ' : '+ ' }}</strong>Filtros
                        </v-btn> -->

                    </v-col>
                    <v-spacer></v-spacer>
                    <v-col class="d-flex justify-end">
                        <v-btn color="#107D42" :block="$vuetify.breakpoint.xsOnly" dark small  @click="exportExcel()"
                                :loading="loading">
                                <v-icon left> mdi-microsoft-excel </v-icon>Exportar
                        </v-btn>
                    </v-col>
                </v-row>
            </legend>
            <v-row dense>

                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="8" md="5" lg="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <v-col cols="12" sm="4" md="3" lg="2">
                    <v-select dense outlined
                        :items="meta.tipoSolicitudes"
                        label="Tipo Solicitud"
                        v-model="form.IdTipoSolicitud"
                        hide-details="auto"
                        item-text="text" 
                        item-value="value"
                        :error="form.errors.has('IdTipoSolicitud')"
                        :error-messages="form.errors.get('IdTipoSolicitud')"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="6" md="4" lg="3">
                    <v-autocomplete dense hide-details v-model="form.IdServicio" label="Consultorio Origen" outlined
                            :items="servicios" clearable @change="getData()" @keydown.enter="getData()">
                        </v-autocomplete>
                </v-col>
                <!-- IdMedico -->
                <v-col cols="12" sm="6" md="3">
                    <v-autocomplete dense outlined clearable
                        :items="medicos"
                        label="Profesional de la Salud"
                        v-model="form.IdMedico"
                        hide-details="auto"
                        :error="form.errors.has('IdMedico')"
                        :error-messages="form.errors.get('IdMedico')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>
                <!-- DesdeFecha -->
                <v-col cols="12" sm="5" md="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Desde"
                        v-model="form.DesdeFecha"
                        hide-details="auto"
                        :error="form.errors.has('DesdeFecha')"
                        :error-messages="form.errors.get('DesdeFecha')"
                        @keyup.enter="getData()"
                        :max="form.HastaFecha"
                    ></v-text-field>
                </v-col>
                <!-- HastaFecha-->
                <v-col cols="10" sm="5" md="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Hasta"
                        v-model="form.HastaFecha"
                        hide-details="auto"
                        :error="form.errors.has('HastaFecha')"
                        :error-messages="form.errors.get('HastaFecha')"
                        @keyup.enter="getData()"
                        :min="form.DesdeFecha"
                        :max="getCurrentDate()"
                    ></v-text-field>
                </v-col>
                <v-col cols="2" sm="1" md="1">
                    <v-btn fab small @click="getData()" :loading="loading" class="primary">
                        <v-icon>mdi-magnify</v-icon>
                    </v-btn>
                </v-col>
            </v-row>
            </fieldset>
        </v-card-subtitle>
        <v-card-text>
            <v-row>
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >
                    <template v-slot:[`item.EsPositivo`]="{ item}">
                            <v-chip rounded small color="warning" v-if="item.EsPositivo">SI</v-chip>
                            <v-chip v-else small rounded color="success">NO</v-chip>
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="5"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>       
        </v-card-text>
    </v-card>
</template>

<script>
import { mapState } from 'vuex';
export default {
    data() {
        return {
            icon: 'mdi-file-document-arrow-right',
            title: 'SOLICITUDES - ANATOMÍA PATOLÓGICA',
            apiResource: '/anatopatologia/reportes/solicitudes',
            loading: false,
            formularioAbierto: false,

            headers: [
                { text: 'ID', value: 'IdInforme', align: 'center' },
                { text: 'N° Cuenta', value: 'IdAtencion', align: 'center' },
                { text: 'N° Historia Clínica', value: 'NroHistoria', align: 'center' },
                // { text: 'N° Archivo', value: 'NroArchivo', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Tipo Solicitud', value: 'nombreSolicitud', align: 'center', width: '280px' },
                { text: 'Positivo A Cáncer', value: 'EsPositivo', align: 'center' },
                { text: 'Consultorio Origen', value: 'ServicioOrigen'},
                { text: 'Fecha Solicitud', value: 'FechaSolicitud', align: 'center', width: '110px' },
                { text: 'Usuario Solicitud', value: 'UsuarioSolicitud' },
                { text: 'Fecha Resultado', value: 'FechaFinaliza', align: 'center', width: '110px' },
                { text: 'Usuario Resultado', value: 'UsuarioFinaliza' },
            ],

            form: new Form({
                IdMedico: null,
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                IdTipoSolicitud: null,
                IdServicio: null,
                DesdeFecha: this.getFirstDayOfMonth(),
                HastaFecha: this.getCurrentDate()
            }),
            meta: {
                tipoSolicitudes: [],
                upsOptions:[],
            },
            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroHistoria' },
                { text: 'N° Archivo', value: 'NroArchivo' },
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            ],

            items: [],
            itemsLoaded: false,
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,
        }
    },
    mounted() {
        this.getData()
        this.getMeta();
    },
    computed:{
        paciente(){
            return this.Atencion.Paciente
        },
        tieneAlta(){
            return this.Atencion.TieneAlta
        },
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            especialidades: state => state.repo.maestras.especialidades,
            servicios: state => state.repo.maestras.servicios,
        }),
    },
    methods: {
        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },
        getFirstDayOfMonth() {
            const date = new Date();
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-01`;
        },
        getCurrentDate() {
            const date = new Date();
            return `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}-${String(date.getDate()).padStart(2, '0')}`;
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page

            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = {service: "getMetaTipoSolicitudesForm"};
                const { data } = await this.form.get("/anatopatologia/common", { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast("error", error.message);
            } finally {
                this.loadingMeta = false;
            }
        },
        exportExcel(){
            let query = QueryString.stringify({
                ...this.form.data(),
            });
            window.open(`/anatopatologia/excel?${query}`, '_blank')
        },

    },
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>

<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" clearable :crud="$can(permissions, 'A')" @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" sm="8" md="6">
                        <v-text-field dense outlined type="search" clearable label="Buscar filtro"
                            v-model="form.BuscarTexto" hide-details="auto" :error="form.errors.has('BuscarTexto')"
                            :error-messages="form.errors.get('BuscarTexto')" @search="getData()" class="input-prepend">
                            <template #prepend>
                                <div style="width: 170px;">
                                    <v-select dense outlined :items="filtros" label="Filtro" v-model="form.BuscarPor"
                                        hide-details="auto" :error="form.errors.has('BuscarPor')"
                                        :error-messages="form.errors.get('BuscarPor')"></v-select>
                                </div>
                            </template>
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="4" md="3">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" sm="4" md="3">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <!-- <v-col cols="12" md="3">
                        <v-text-field dense outlined
                            v-model="form.Paciente"
                            label="Paciente" clearable
                            hide-details="auto"
                            :error="form.errors.has('Paciente')"
                            :error-messages="form.errors.get('Paciente')"
                            @search="getData()"
                            @keydown.enter="getData()"
                        ></v-text-field>
                    </v-col> -->

                    <v-col cols="12" sm="8" md="4" lg="3">
                        <v-autocomplete dense outlined v-model="form.Medico" :items="meta.medicoregistra" label="Médico"
                            clearable hide-details="auto" @change="getData()"></v-autocomplete>
                    </v-col>

                    <v-col cols="10" sm="4" md="3" lg="2">
                        <v-select dense outlined label="Tipo" :items="['CAPTACIÓN', 'CONTROL']" v-model="form.EsControl"
                            hide-details="auto" clearable :error="form.errors.has('EsControl')"
                            :error-messages="form.errors.get('EsControl')" @change="getData()"></v-select>
                    </v-col>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
                <template #EsControl="{ item }">
                    <v-chip color="primary" v-if="item.EsControl" small label>CONTROL</v-chip>
                    <v-chip color="success" v-else small label>CAPTACIÓN</v-chip>
                </template>
                <template #FechaCreacion="{ item }">
                    {{ $moment(item.FechaCreacion, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }}
                </template>
                <template #Progreso="{ item }">
                    <v-progress-linear v-if="!isNull(item.Progreso)" v-model="item.Progreso"
                        :color="colorPorcentaje(item.Progreso)" height="20">
                        <template v-slot:default="{ value }">
                            <strong>{{ Math.ceil(value) }}%</strong>
                        </template>
                    </v-progress-linear>
                </template>
                <template #Envio="{ item }">
                    <v-btn-toggle dense>
                        <v-tooltip bottom>
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn @click="send(item)" small :loading="form.busy" v-bind="attrs" v-on="on"
                                    :disabled="!(item.PuedeEnviar && $canPermissions('CDC-Enviar Diabetes'))">
                                    <v-icon small>mdi-send</v-icon>
                                </v-btn>
                            </template>
                            <span>ENVIAR A CDC</span>
                        </v-tooltip>
                        <v-tooltip bottom v-if="isNull(item.HashResponse) && item.ApiResponse"
                            @click="showMessage(item)">
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn small dark color="error" v-bind="attrs" v-on="on">
                                    <v-icon small>mdi-alert-decagram-outline </v-icon>
                                </v-btn>
                            </template>
                            <span>ERROR EN EL ENVIO, RESPUESTA DE CDC</span>
                        </v-tooltip>
                        <v-tooltip bottom v-if="item.Enviado">
                            <template v-slot:activator="{ on, attrs }">
                                <v-btn small dark :color="item.Alterado ? 'warning' : 'success'" v-bind="attrs" v-on="on">
                                    <v-icon small>mdi-check-decagram-outline </v-icon>
                                </v-btn>
                            </template>
                            <span>{{ item.Alterado ? 'SE ALTERO DESPUES DE HABER SIDO ENVIADO' : 'ENVIADO EXITOSAMENTE'
                                }}</span>
                        </v-tooltip>
                    </v-btn-toggle>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial :hiddeDelete="item.Enviado" @click="dispatchEvent($event, item)"
                        :permissions="permissions">
                        <template #body.append>
                            <v-list-item v-if="$can(permissions, 'C')" title="Oficio"
                                @click="formato(item, 'oficio')">
                                <v-icon small left class="warning--text">mdi-file-document</v-icon>
                                <v-list-item-title class="warning--text">Oficio</v-list-item-title>
                            </v-list-item>
                        </template>
                    </CDataActionsDial>
                    <v-btn icon title="Atender" color="info" @click="openRegistro(item)" :loading="form.busy"
                        :disabled="!($can(permissions, 'C') || $can(permissions, 'M'))">
                        <v-icon>mdi-arrow-right-drop-circle</v-icon>
                    </v-btn>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
            <ShowMsg ref="ShowMsg" />
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
import ShowMsg from "./ShowMsg";
export default {
    components: {
        ShowMsg,
    },
    data: () => ({
        apiUrl: "/epidemio/diabetes",
        title: "DIABETES",
        icon: "mdi-diabetes",
        permissions: "Diabetes",
        form: new Form({
            almacenId: null,
            conceptoId: null,
            comprobante: null,
            movNumero: null,
            documentoNumero: null,
            fechaInicio: null,
            // moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
            Medico: null,
            // Paciente: null,
            BuscarPor: 'NroCuenta',
            BuscarTexto: null,
            EsControl: null,
        }),
        meta: {
            medicoregistra: [],
        },
        headers: [
            { text: 'N° Cuenta', value: 'IdCuentaAtencion', align: 'center' },
            { text: 'Tipo', value: 'EsControl', align: 'center' },
            { text: 'Fecha Creación', value: 'FechaCreacion', align: 'center' },
            { text: 'Paciente', value: 'Paciente' },
            // { text: 'N° Archivo', value: 'NroHistoriaClinica', align: 'center' },
            { text: 'N° Historia Clínica', value: 'NroDocumento', align: 'center' },
            // { text: 'EESS', value: 'EESS' }, MedicoRegistra


            { text: 'Edad', value: 'Edad', align: 'center' },
            { text: 'Médico Registra', value: 'MedicoRegistra' },
            { text: 'Progreso', value: 'Progreso', align: 'center' },
            { text: 'Envío', value: 'Envio', align: 'center' },

            { text: 'Última actualización', value: 'UltimaActualizacion', align: 'center' },
            { text: 'Acciones', value: 'actions', sortable: false, "width": "1rem", align: 'center' },
        ],
        filtros: [
            { text: 'N° Cuenta', value: 'NroCuenta' },
            { text: 'N° Archivo', value: 'NumeroHistoria' },
            { text: 'N° Historia Clínica', value: 'NumeroArchivo' },
            { text: 'Apellidos y Nombres', value: 'Paciente' },
        ],
    }),
    created() {
        this.getMaestras();
        this.connectSocket();
        // this.getResources();
    },
    beforeDestroy() {
        Echo.leave("epidemio");
    },
    mounted() {
        if (!this.loadedMeta) this.getMeta();
    },
    methods: {
        ...mapActions({
            getMaestras: "epidemio/diabetes/FETCH_MAESTRAS",
        }),
        connectSocket() {
            Echo.private("epidemio").listen(".save-diabetes", (e) => {
                this.echoAction(e);
            });
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        getData(reset = true) {
            this.$nextTick(() => {
                this.$refs.dataTable.getRecords(reset)
            });
        },
        formato(item, formato = 'ticket') {
            let url = `${this.apiUrl}/${item.MovNumero}/${formato}`
            this.$refs.PrintTicket.open(url)
        },
        colorPorcentaje(value) {
            if (value < 50) return 'error'
            if (value < 80) return 'warning'
            return 'success'
        },
        async send(item) {
            try {
                this.form.busy = true
                let { data } = await axios.put(`${this.apiUrl}/${item.IdCuentaAtencion}/send`)
                const foundIndex = this.$refs.dataTable.records.findIndex(x => x.IdSeguimiento == data.IdSeguimiento)
                this.$refs.dataTable.records.splice(foundIndex, 1, data)
            } catch (error) {
                this.$toast2('error', error)
            } finally {
                this.form.busy = false
            }
        },
        async showMessage(item) {
            await this.$refs.ShowMsg.open(item.ApiResponse)
        },
        async dispatchEvent(event, item) {
            if (event == 'delete') {
                this.deleteItem(item)
            } else {
                this.$emit('click:crud', event, item)
            }
        },
        async deleteItem(item) {
            try {
                let { isConfirmed } = await Swal.fire({
                    text: "¿Está seguro de eliminar el registro?",
                    icon: 'question',
                    showDenyButton: true,
                    confirmButtonText: "Si, eliminar!",
                    denyButtonText: "Cancelar",
                });
                if (!isConfirmed) return;
                let resp = await axios.delete(`${this.apiUrl}/${item.IdSeguimiento}`)
            } catch (error) {
                this.$toast2('error', error)
            }
        },
        echoAction({ registro, evento }) {
            let foundIndex = this.$refs.dataTable.records.findIndex(x => x.IdSeguimiento == registro.IdSeguimiento)
            if (evento == 'D') {
                if (foundIndex < 0) return;
                this.$refs.dataTable.records.splice(foundIndex, 1)
            } else {
                if (foundIndex < 0) {
                    this.$refs.dataTable.records.unshift(registro)
                } else {
                    this.$refs.dataTable.records.splice(foundIndex, 1, registro)
                }
            }
        },
        openRegistro(item) {
            this.form.busy = true
            this.$router.push({ name: 'epi.diabetes.resumen', params: { id: item.IdSeguimiento } })
        },
        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMedicoRegistraForm',
                }
                const { data } = await this.form.get('/epidemio/common', { params })
                this.meta = data.data
                this.loadedMeta = true

                console.log(this.meta)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}

.input-prepend>>>.v-input__prepend-outer {
    margin-top: 0px !important;
}
</style>

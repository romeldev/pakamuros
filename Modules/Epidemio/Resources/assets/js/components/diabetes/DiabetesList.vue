<template>
    <v-card outlined class="ma-2" elevation="0">
        <v-card-subtitle class="pa-0">
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="3">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="9" md="3">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <!-- <v-col cols="3" md="2" class="text-left">
                        <v-btn class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col> -->
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text class="pa-0">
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
                        <v-btn @click="send(item)" small title="Enviar" :loading="form.busy"
                            :disabled="!(item.PuedeEnviar && $canPermissions('CDC-Enviar Diabetes'))">
                            <v-icon>mdi-send</v-icon>
                        </v-btn>
                        <v-btn small color="error" title="MENSAJES" v-if="isNull(item.HashResponse) && item.ApiResponse"
                            @click="showMessage(item)">
                            <v-icon>mdi-alert-decagram-outline </v-icon>
                        </v-btn>
                        <v-btn small color="success" title="ENVIADO" v-if="item.Enviado">
                            <v-icon>mdi-check-decagram-outline </v-icon>
                        </v-btn>
                    </v-btn-toggle>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial :hiddeDelete="item.Enviado" @click="dispatchEvent($event, item)"
                        :permissions="permissions">
                        <template #body.prepend>
                            <v-btn v-if="$can(permissions, 'C')" fab x-small color="success" title="OFICIO"
                                @click="formato(item, 'oficio')">
                                <v-icon>mdi-file-document </v-icon>
                            </v-btn>
                        </template>
                    </CDataActionsDial>
                    <v-btn fab x-small icon color="purple" @click="openRegistro(item)"
                        :disabled="!($can(permissions, 'C') || $can(permissions, 'M'))">
                        <v-icon>mdi-play </v-icon>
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
        title: "EPIDEMIOLOGÍA - DIABETES",
        icon: "img-nivel-de-azucar",
        permissions: "Diabetes",
        form: new Form({
            almacenId: null,
            conceptoId: null,
            comprobante: null,
            movNumero: null,
            documentoNumero: null,
            fechaInicio: moment().startOf('month').format('YYYY-MM-DD'),
            fechaFin: moment().format('YYYY-MM-DD'),
        }),
        meta: [],
        headers: [
            { text: 'N°Cuenta', value: 'IdCuentaAtencion' },
            { text: 'Tipo', value: 'EsControl' },
            { text: 'EESS', value: 'EESS' },
            { text: 'N°HC', value: 'NroDocumento' },
            { text: 'N°Archivo', value: 'NroHistoriaClinica' },
            { text: 'Paciente', value: 'Paciente' },
            { text: 'Edad', value: 'Edad' },
            { text: 'Progreso', value: 'Progreso' },
            { text: 'Envio', value: 'Envio' },
            { text: 'Fecha Creación', value: 'FechaCreacion' },
            { text: 'Ultima actualización', value: 'UltimaActualizacion' },
            { text: '', value: 'actions', sortable: false, "width": "1rem" },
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
            this.$router.push({ name: 'epi.diabetes.resumen', params: { id: item.IdSeguimiento } })
        },
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

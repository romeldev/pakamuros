<template>
    <v-card elevation="0">
        <v-card-subtitle>
            <CDataFilter :iconTag="icon" iconColor="error" :textTag="title" @click:search="getData()"
                @click:clean="clearForm()" filter clearable :crud="$can(permissions, 'A')"
                @click:create="$emit('click:crud')">
                <template #body.append>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Inicio" type="date" v-model="form.fechaInicio" hide-details dense
                            outlined clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-col cols="12" md="2">
                        <v-text-field label="Fecha Fin" type="date" v-model="form.fechaFin" hide-details dense outlined
                            clearable @change="getData()" @keydown.enter="getData()">
                        </v-text-field>
                    </v-col>
                    <v-spacer></v-spacer>
                </template>
            </CDataFilter>
        </v-card-subtitle>
        <v-card-text>
            <CDataTable :apiResource="apiUrl" ref="dataTable" :headers="headers" autoSearch queryActions
                :filters="form">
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
                    <v-btn x-small outlined color="warning" title="ENVIAR A CDC" :disabled="!item.PuedeEnviar"
                        @click="send(item)">
                        <v-icon left>mdi-send </v-icon>
                        ENVIAR
                    </v-btn>
                </template>
                <template #actions="{ item }">
                    <CDataActionsDial :hiddeDelete="item.EstadoId == 0" @click="$emit('click:crud', $event, item)"
                        :permissions="permissions">
                        <template #body.prepend>
                            <v-btn v-if="$can(permissions, 'C')" fab x-small color="success" title="OFICIO"
                                @click="formato(item, 'oficio')">
                                <v-icon>mdi-file-document </v-icon>
                            </v-btn>
                        </template>
                    </CDataActionsDial>
                </template>
            </CDataTable>
            <CPrintTicket ref="PrintTicket" />
        </v-card-text>
    </v-card>
</template>

<script>
import moment from 'moment';
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/epidemio/diabetes",
        title: "EPIDEMIOLOGÍA-DIABETES",
        icon: "mdi-clipboard-arrow-up-outline",
        permissions: "NS",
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
        // this.getResources();
    },
    methods: {
        ...mapActions({
            getMaestras: "epidemio/diabetes/FETCH_MAESTRAS",
        }),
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
        async send({ IdCuentaAtencion }) {
            try {
                let { data } = await axios.put(`${this.apiUrl}/${IdCuentaAtencion}/send`)
                console.log(data)
            } catch (error) {
                this.$toast2('error', error)
            }
        }
    },
};
</script>
<style scoped>
.fix-check-lbl>>>label {
    margin-bottom: 0px !important;
}
</style>

<template>
    <table v-if="show">
        <thead>
            <tr>
                <th>
                    <h3>HISTORIAL SOP</h3>
                </th>
            </tr>
            <tr>
                <th>
                    {{ pacienteData }}
                </th>
            </tr>
        </thead>
        <tbody>
            <tr v-if="busy">
                <td colspan="2" class="text-center">
                    <v-progress-circular indeterminate color="primary"></v-progress-circular>
                </td>
            </tr>
            <tr v-else v-for="(record, index) in records" :key="index">
                <td>ESPEC: {{ record.especialista_text }} <br>
                    <div :class="record.es_emergencia ? 'red--text' : ''">
                        {{ record.tipoSolicitud }}
                    </div>
                    Fecha CQX: {{ $moment(record.fecha_estimada_qx, "YYYY-MM-DD").format("DD/MM/YYYY")}} <br>
                    Fecha Creación: {{ $moment(record.created_at, "YYYY-MM-DD HH:mm").format("DD/MM/YYYY HH:mm") }} <br>
                    <v-btn text @click="print(record.id)" color="primary" small outlined>
                        <v-icon left>mdi-printer</v-icon> SOLICITUD
                    </v-btn>
                    <v-btn text @click="printConsentimiento(record.id, 'consentimiento')" color="primary" small outlined>
                        <v-icon left>mdi-printer</v-icon> CONSENTIM.
                    </v-btn>
                </td>
            </tr>
        </tbody>
    </table>
</template>

<script>
import { mapActions } from "vuex";
export default {
    props: {
        autoHidden: {
            type: Boolean,
            required: false,
        },
    },
    data: () => ({
        busy: false,
        records: [],
    }),
    computed: {
        pacienteData() {
            if (this.records.length === 0) return null;
            let paciente = this.records[0];
            return `N°Archivo: ${paciente.NroHistoriaClinica} - ${paciente.paciente_text}`
        },
        show() {
            if (this.autoHidden) return this.records.length > 0;
            return true;
        }
    },
    methods: {
        ...mapActions({
            fetchCQXCommon: "cqx/config/FETCH_TO_COMMON",
        }),
        async fetchHistorico(IdAtencion) {
            let params = {
                service: "gethistoricoSSSOP",
                params: {
                    atencion_id: IdAtencion,
                },
            };
            try {
                this.busy = true;
                let { data } = await this.fetchCQXCommon(params);
                this.records = data;
            } finally {
                this.busy = false;
            }
        },
        printConsentimiento(id, type) {
            window.open(`/cqx/sop/solicitud/print/${id}?tipo=${type}`, "_blank");
        },
        print(id, type) {
            window.open(`/reporte/solicitud-sop/${id}`, '_blank')
        },
        clean() {
            this.records = [];
        },
    }
}
</script>

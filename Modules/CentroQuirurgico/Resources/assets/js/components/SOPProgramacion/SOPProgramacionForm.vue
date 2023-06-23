<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title>
            <span class="headline"> PROGRAMACIÓN SOP </span>
            <v-text-field placeholder="N° Solicitud SOP" outlined dense hide-details="auto" v-model="form.solicitud_id"
                :error-messages="form.errors.get('solicitud_id')" :clearable="!readonly" :readonly="readonly"
                shaped></v-text-field>
        </template>
        <template v-slot:body>
            <v-row>
                <v-col cols="6">
                    <v-text-field dense hide-details="auto" label="SALA" v-model="form.sala"
                        :error-messages="form.errors.get('sala')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-select dense hide-details="auto" label="TURNO" v-model="form.turno_id" :items="meta.turnos"
                        :error-messages="form.errors.get('turno_id')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-select>
                </v-col>
                <v-col cols="6">
                    <v-select dense hide-details="auto" label="ESTADO" v-model="form.estado_id" :items="meta.estados"
                        :error-messages="form.errors.get('estado_id')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-select>
                </v-col>
                <v-col cols="12">
                    <v-alert outlined color="primary">
                        <table width="100%">
                            <tr>
                                <td class="text-h10" width="70%">{{ form.paciente }}</td>
                                <td class="text-h6">H.C {{ form.hc }}</td>
                            </tr>
                            <tr>
                                <td>

                                </td>
                            </tr>
                        </table>
                    </v-alert>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: "PROGRAMACIÓN SOP",
        dialog: false,
        action: "create",
        apiUrl: "/cqx/sop/programacion",
        srv_id: null,
        meta: [],
        form: new Form({
            id: null,
            cab_id: null,
            solicitud_id: null,
            estado_id: 1,
            turno_id: null,
            orden: null,
            paciente_id: null,
            paciente: "TORRES FARRO DENIS JOEL",
            hc: 123456,
            atencion_id: null,
            cuenta_id: null,
            edad: null,
            edad_tipo_id: null,
            tiempo: null,
            observaciones: null,
        }),
        respHeaders: [
            { text: "Servicio", value: "text" },
            { text: "", value: "actions", sortable: false, "width": "3rem" }
        ],
    }),
    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
        }),
        readonly() {
            return ['delete', 'watch'].includes(this.action);
        },
    },
    mounted() {
        this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "cqx/config/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;
            let id = this.$route.params.id;
            this.form.cab_id = id;
            if (data) {
                // this.form.fill(data);
                this.find(data.id);
            }
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?")) return;
                let { data } = await this.form.req(this.apiUrl, this.action);
                this.$emit("event:success", data);
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }
        },
        async getResources() {
            let { data } = await this.fetchCommon('getCRUDProgramacion');
            this.meta = data;
        },
        async find(id) {
            let { data } = await this.form.get(`${this.apiUrl}/${id}`);
            this.form.fill(data);
        },

    },
}
</script>
<style scoped>
.placeholder-red>>>input::placeholder {
    color: rgb(255, 80, 80) !important;
}
</style>

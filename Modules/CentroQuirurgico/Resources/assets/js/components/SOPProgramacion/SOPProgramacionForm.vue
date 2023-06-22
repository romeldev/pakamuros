<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template #title>
            <span class="headline"> PROGRAMACIÓN SOP </span>
            <v-text-field placeholder="N° Solicitud SOP" outlined dense hide-details="auto" v-model="form.solicitud_id"
                :error-messages="form.errors.get('solicitud_id')" :clearable="!readonly"
                :readonly="readonly"></v-text-field>
        </template>
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense hide-details="auto" label="FECHA" type="date" v-model="form.fecha"
                        :error-messages="form.errors.get('fecha')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-text-field>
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
            estado_id: null,
            orden: null,
            paciente_id: null,
            hc: null,
            atencion_id: null,
            cuenta_id: null,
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
            let { data } = await this.fetchCommon('getCRUDProgramacionCab');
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

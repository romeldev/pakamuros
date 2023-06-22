<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense hide-details="auto" label="FECHA" type="date" v-model="form.fecha"
                        :error-messages="form.errors.get('fecha')" :clearable="!readonly" :readonly="readonly" outlined>
                    </v-text-field>
                </v-col>
                <v-col cols="12">
                    <table width="100%" border="1">
                        <thead>
                            <tr>
                                <th colspan="3">
                                    <h4 class="primary--text"> PROGRAMACIÓN TURNOS</h4>
                                </th>
                            </tr>
                            <tr>
                                <th width="60%" class="primary--text">MEDICO</th>
                                <th colspan="2" class="primary--text">TURNO</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr v-for="(item, index) in form.turnos" :key="index">
                                <td>
                                    <v-autocomplete dense hide-details="auto" v-model="item.empleado_id"
                                        placeholder="SELECCIONAR" :items="medicos" item-value="IdEmpleado"
                                        :error-messages="form.errors.get(`turnos.${index}.empleado_id`)"
                                        :clearable="!readonly" :readonly="readonly" class="rm-inputline placeholder-red">
                                    </v-autocomplete>
                                </td>
                                <td>
                                    <v-autocomplete dense hide-details="auto" v-model="item.turno_id"
                                        placeholder="SELECCIONAR" :items="meta['turnos']"
                                        :error-messages="form.errors.get(`turnos.${index}.turno_id`)"
                                        :clearable="!readonly" :readonly="readonly" class="rm-inputline placeholder-red">
                                    </v-autocomplete>
                                </td>
                                <td width="5%">
                                    <v-btn x-small color="error" @click="form.turnos.splice(index, 1)" icon>
                                        <v-icon color="error">mdi-delete-empty</v-icon>
                                    </v-btn>
                                </td>
                            </tr>
                            <tr>
                                <td colspan="3">
                                    <v-btn x-small color="primary" outlined
                                        @click="form.turnos.push({ medico_id: null })">+NUEVO</v-btn>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense hide-details="auto" label="Observaciones" v-model="form.observaciones"
                        :error-messages="form.errors.get('observaciones')" :clearable="!readonly" :readonly="readonly"
                        outlined>
                    </v-textarea>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: "FORMULARIO PROGRAMACIÓN SOP",
        dialog: false,
        action: "create",
        apiUrl: "/cqx/sop/programacion-cab",
        srv_id: null,
        meta: [],
        form: new Form({
            id: null,
            fecha: Moment().format('YYYY-MM-DD'),
            observaciones: null,
            turnos: [],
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

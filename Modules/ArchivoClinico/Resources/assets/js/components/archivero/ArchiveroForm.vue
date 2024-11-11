<template>
    <CDataForm dialogWidth="40rem" :icon="icon" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <v-autocomplete dense hide-details="auto" label="Usuario" v-model="form.empleado_id" clearable
                        :items="meta['usuarios']" :error-messages="form.errors.get('empleado_id')" :clearable="!readonly"
                        :readonly="readonly" outlined>
                    </v-autocomplete>
                </v-col>
                <v-col cols="12">
                    <v-select :items="meta['digitos']" dense hide-details="auto" label="Digitos" v-model="form.digitos_id" clearable
                        :error-messages="form.errors.get('digitos_id')" :clearable="!readonly" :readonly="readonly" outlined
                        multiple>
                        <template #selection="{ item }">
                            <v-chip v-if="item !== null" :style="`background-color:${item.color}`" small>
                                <div style="background-color:white; border-radius: 10px;">
                                    <strong class="px-1">{{ item.text }}</strong>
                                </div>
                            </v-chip>
                        </template>
                        <template #item="{ item }">
                            <v-list-item-content>
                                <v-list-item-title :style="`background-color:${item.color}`">
                                    <input type="checkbox" :value="item.value" v-model="form.digitos_id"
                                        style="height: 1rem!important; width: 1rem!important;">
                                    <v-chip small>
                                        <strong>{{ item.text }}</strong>
                                    </v-chip>
                                </v-list-item-title>
                            </v-list-item-content>
                        </template>
                    </v-select>
                </v-col>
                <v-col cols="12">
                    <v-textarea dense hide-details="auto" label="Observaciones" v-model="form.observaciones" clearable
                        :error-messages="form.errors.get('observaciones')" :clearable="!readonly" :readonly="readonly"
                        outlined>
                    </v-textarea>
                </v-col>
                <!-- <v-col cols="12">
                    <CSlimDataTable :items="servicios_id" :respHeaders="respHeaders" @removed="rmSrv">
                        <template slot="text" slot-scope="{ item }">
                            <v-autocomplete hide-details dense :items="servicios" :value="item" readonly append-icon=""
                                class="rm-inputline"></v-autocomplete>
                        </template>
                    </CSlimDataTable>
                </v-col> -->
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions, mapState } from "vuex";
export default {
    data: () => ({
        title: "ARCHIVERO",
        icon: "mdi-text-box-check-outline",
        dialog: false,
        action: "create",
        apiUrl: "/archivoclinico/archivero",
        srv_id: null,
        meta: [],
        form: new Form({
            id: null,
            empleado_id: null,
            digitos_id: [],
            observaciones: null,
            servicios_id: [],
        }),
        respHeaders: [
            { text: "Servicio", value: "text" },
            { text: "Acciones", value: "actions", sortable: false, "width": "3rem" }
        ],
    }),
    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
        }),
        srvFilter() {
            return this.servicios.filter(s => !this.form.servicios_id.includes(s.value));
        },
        digitosFilter() {
            if (!this.meta.digitos) return [];
            return this.meta['digitos'].filter(d => !this.form.digitos_id.includes(d.value));
        },
        readonly() {
            return ['delete', 'watch'].includes(this.action);
        },
        servicios_id() {
            return this.form.servicios_id.map(s => new Object({ "value": s }));
        }
    },
    mounted() {
        this.getResources();
    },
    methods: {
        ...mapActions({
            fetchCommon: "archivo/config/FETCH_TO_COMMON",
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
                this.form.fill(data);
                // this.find(data.id);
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
            let { data } = await this.fetchCommon('getCRUDArchivero');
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
.rm-inputline>>> ::before,
::after {
    content: none !important;
}

.rm-inputline>>>.v-input__slot::after {
    content: none !important;
}
</style>

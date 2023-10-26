<template>
    <CDataForm dialogWidth="40rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit" fullscreen>
        <template v-slot:body>
            <v-row dense>
                <v-col cols="3">
                    <v-text-field label="DOCUMENTO" hide-details="auto" dense outlined
                        :error-messages="form.errors.get('documento')">
                    </v-text-field>
                </v-col>
                <v-col cols="3">
                    <v-text-field hide-details="auto" dense outlined
                        :error-messages="form.errors.get('documento')">
                    </v-text-field>
                </v-col>
                <v-col cols="3">
                    <v-text-field label="N°PREVENTA" hide-details="auto" dense outlined
                        :error-messages="form.errors.get('documento')">
                    </v-text-field>
                </v-col>
                <v-col cols="2">
                    <v-text-field label="F.REGISTRO" type="date" hide-details="auto" dense outlined
                        :error-messages="form.errors.get('documento')">
                    </v-text-field>
                </v-col>
                <v-col cols="1">
                    <v-text-field type="time" hide-details="auto" dense outlined
                        :error-messages="form.errors.get('documento')">
                    </v-text-field>
                </v-col>
                <v-col cols="6">
                    <v-autocomplete label="FARMACIA" hide-details="auto" dense outlined :items="almacenes"
                        :error-messages="form.errors.get('documento')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="3">
                    <v-text-field label="ESTADO" hide-details="auto" dense outlined
                        :error-messages="form.errors.get('documento')">
                    </v-text-field>
                </v-col>
                <v-col cols="3">
                    <v-autocomplete label="TIPO RECETA" hide-details="auto" dense outlined :items="tiposRecetas"
                        :error-messages="form.errors.get('documento')">
                    </v-autocomplete>
                </v-col>
                <v-col cols="3">
                    <v-select label="TIPO RECETA" hide-details="auto" dense outlined :items="tiposRecetas"
                        :error-messages="form.errors.get('documento')">
                    </v-select>
                </v-col>
                <!-- <v-col cols="12">
                    <v-select :items="meta['digitos']" dense hide-details="auto" label="Digitos" v-model="form.digitos_id"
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
                </v-col> -->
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
        title: "VENTAS",
        dialog: false,
        action: "create",
        apiUrl: "/farmacia/venta",
        srv_id: null,
        meta: [],
        form: new Form({

        }),
        respHeaders: [
            { text: "Servicio", value: "text" },
            { text: "", value: "actions", sortable: false, "width": "3rem" }
        ],
    }),
    computed: {
        ...mapState({
            medicos: state => state.repo.maestras.medicos,
            almacenes: state => state.farmacia.config.almacenes,
            tiposRecetas: state => state.farmacia.config.tiposRecetas,
        }),
    },
    mounted() {
        // this.getResources();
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
            console.log(action, data);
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

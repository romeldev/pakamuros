<template>
    <CDataForm dialogWidth="35rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <v-select dense hide-details="auto" clearable label="TIPO COMPLICACIÓN"
                        :error-messages="form.errors.get('tipo_complicacion_id')" v-model="form.tipo_complicacion_id"
                        outlined :items="meta['tipos_complicacion']">
                    </v-select>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense hide-details="auto" clearable label="COMPLICACIÓN" v-model="form.descripcion"
                        :error-messages="form.errors.get('descripcion')" outlined>
                    </v-text-field>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions } from "vuex";
export default {
    data: () => ({
        title: "FORMULARIO COMPLICACIONES",
        dialog: false,
        apiUrl: "/cqx/sop/solicitud/complicacion",
        srv_id: null,
        action: 'create',
        meta: [],
        form: new Form({
            id: null,
            tipo_complicacion_id: null,
            descripcion: null,
        }),
        resolve: null,
    }),
    async mounted() {
        await this.fetchMeta();
    },
    methods: {
        ...mapActions({
            fetchCommon: "archivo/config/FETCH_TO_COMMON",
            fetchCQXCommon: "cqx/config/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        async openForm() {
            this.dialog = true;
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
        },
        async fetchMeta() {
            try {
                let { data } = await this.fetchCQXCommon('getMetaCRUDComplicacion');
                this.meta = data;
            } catch (error) {
                console.log(error);
            }
        },
        async submit() {
            try {
                if (this.action === 'delete' && !confirm("¿Está seguro de eliminar este registro?")) return;
                let { data } = await this.form.req(this.apiUrl, this.action);
                this.$emit("event:success", data);
                this.$emit("complicacion-creada", data); //  LINEA NUEVA
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }

        },
    },
}
</script>

<template>
    <CDataForm dialogWidth="30rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense hide-details="auto" clearable label="DESCRIPCION MOTIVO" v-model="form.descripcion" outlined>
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
        title: "FORMULARIO NUEVO MOTIVO",
        dialog: false,
        apiUrl: "/archivoclinico/cita-asignada/motivo",
        srv_id: null,
        action: 'create',
        meta: [],
        form: new Form({
            id: null,
            descripcion: null,
        }),
        resolve: null,
    }),
    methods: {
        ...mapActions({
            fetchCommon: "archivo/config/FETCH_TO_COMMON",
        }),
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        async openForm() {
            this.dialog = true;
            await this.fetchDigitosAsignados();
            return new Promise((resolve) => {
                this.resolve = resolve;
            });
        },
        closeForm() {
            this.clearForm();
            this.dialog = false;
            this.resolve("Valor de retorno");
        },
        async fetchDigitosAsignados() {
            try {
                let { data } = await this.fetchCommon('getMotivosHCNoEncontrada');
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
                this.$toast('success', "Operación realizada con éxito");
                this.closeForm();
            } catch (error) {
                this.$toast('error', error);
            }

        },
    },
}
</script>

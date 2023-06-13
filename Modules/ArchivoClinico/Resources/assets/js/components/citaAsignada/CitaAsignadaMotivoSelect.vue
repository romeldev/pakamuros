<template>
    <CDataForm dialogWidth="30rem" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()">
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <CCrudAutocomplete dense hide-details="auto" clearable label="MOTIVO" v-model="form.motivo_id" outlined
                        :items="meta['motivos']" @click:crud="$refs.motivoForm.openForm()">
                    </CCrudAutocomplete>
                </v-col>
            </v-row>
            <CitaAsignadaMotivoForm ref="motivoForm" @event:success="getMotivosHCNoEncontrada()"></CitaAsignadaMotivoForm>
        </template>
        <template #actions>
            <v-btn text @click="closeForm()" color="primary" :disabled="form.busy" :loading="form.busy">GUARDAR</v-btn>
        </template>
    </CDataForm>
</template>

<script>
import { mapActions } from "vuex";
import CitaAsignadaMotivoForm from "./CitaAsignadaMotivoForm";
export default {
    components: {
        CitaAsignadaMotivoForm,
    },
    data: () => ({
        title: "MOTIVO",
        dialog: false,
        apiUrl: "/archivoclinico/cita-asignada",
        srv_id: null,
        action: 'edit',
        meta: [],
        form: new Form({
            motivo_id: null,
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
            await this.getMotivosHCNoEncontrada();
            return new Promise((resolve) => {
                this.resolve = resolve;
            });
        },
        closeForm() {
            let value = this.form.motivo_id;
            this.clearForm();
            this.dialog = false;
            this.resolve(value);
        },
        async getMotivosHCNoEncontrada() {
            try {
                let { data } = await this.fetchCommon('getMotivosHCNoEncontrada');
                this.meta = data;
            } catch (error) {
                console.log(error);
            }
        },
    },
}
</script>

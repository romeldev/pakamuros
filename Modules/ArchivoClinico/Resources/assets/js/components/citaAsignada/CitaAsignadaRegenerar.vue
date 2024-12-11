<template>
    <CDataForm dialogWidth="30rem" :icon="icon" :title="title" :loading="form.busy" :saving="form.busy" :showReqMssg="false"
        :dialog="dialog" :action="action" @click:close="closeForm()" @click:submit="submit">
        <template v-slot:body>
            <v-row>
                <v-col cols="12">
                    <v-text-field dense hide-details="auto" label="Fecha Inicial" v-model="form.fecha_inicial"
                        :error-messages="form.errors.get('fecha_inicial')" outlined type="date">
                    </v-text-field>
                </v-col>
                <v-col cols="12">
                    <v-text-field dense hide-details="auto" label="Fecha Final" v-model="form.fecha_final"
                        :error-messages="form.errors.get('fecha_final')" outlined type="date">
                    </v-text-field>
                </v-col>
            </v-row>
        </template>
    </CDataForm>
</template>

<script>
export default {
    data: () => ({
        title: "REGENERAR CITAS ASIGNADAS",
        icon: "mdi-calendar-refresh",
        dialog: false,
        action: "create",
        apiUrl: "/archivoclinico/cita-asignada",
        srv_id: null,
        meta: [],
        form: new Form({
            fecha_inicial: null,
            fecha_final: Moment().format('YYYY-MM-DD'),
        }),
    }),
    methods: {
        clearForm() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        openForm(action = 'create', data) {
            this.action = action;
            this.dialog = true;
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
    },
}
</script>

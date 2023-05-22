<template>
    <v-container>
        <div class="row">
            <div class="col-12">
                <v-autocomplete dense outlined hide-details="auto" label="Especialista" :readonly="readonly"
                    v-model="form.especialista_id" :items="meta.especialistas" :error="form.errors.has('especialista_id')"
                    :error-messages="form.errors.get('especialista_id')" :loading="form.busy"></v-autocomplete>
            </div>
            <div class="col-lg-2 col-md-2">
                <v-text-field dense outlined hide-details="auto" label="Peso (Kgrs)" :readonly="readonly"
                    v-model="form.peso" :error="form.errors.has('peso')" :error-messages="form.errors.get('peso')"
                    :loading="form.busy"></v-text-field>
            </div>
            <div class="col-lg-2 col-md-2">
                <v-text-field dense outlined hide-details="auto" label="Talla (Mt.)" :readonly="readonly"
                    v-model="form.talla" :error="form.errors.has('talla')" :error-messages="form.errors.get('talla')"
                    :loading="form.busy"></v-text-field>
            </div>
            <div class="col-lg-3 col-md-3">
                <v-text-field dense outlined shaped hide-details="auto" label="Pres. Art. Sisto.(mmHg)" :readonly="readonly"
                    v-model="form.presion_sistolica" :error="form.errors.has('presion_sistolica')"
                    :error-messages="form.errors.get('presion_sistolica')" :loading="form.busy"></v-text-field>
            </div>
            <div class="col-lg-3 col-md-3">
                <v-text-field dense outlined shaped hide-details="auto" label="Pres. Art. Diasto.(mmHg)"
                    :readonly="readonly" v-model="form.presion_diastolica" :error="form.errors.has('presion_diastolica')"
                    :error-messages="form.errors.get('presion_diastolica')" :loading="form.busy"></v-text-field>
            </div>
            <div class="col-lg-2 col-md-2">
                <v-text-field dense outlined hide-details="auto" label="Temperatura" :readonly="readonly"
                    v-model="form.temperatura" :error="form.errors.has('temperatura')"
                    :error-messages="form.errors.get('temperatura')" :loading="form.busy"></v-text-field>
            </div>
            <div class="col-lg-2 col-md-2">
                <v-text-field dense outlined hide-details="auto" label="Frec. Card. (I/min)" :readonly="readonly"
                    v-model="form.frec_cardiaca" :error="form.errors.has('frec_cardiaca')"
                    :error-messages="form.errors.get('frec_cardiaca')" :loading="form.busy"></v-text-field>
            </div>
            <div class="col-lg-3 col-md-3">
                <v-select dense outlined hide-details="auto" label="Acceso Venoso" :readonly="readonly"
                    v-model="form.acces_venoso_id" :items="meta.accesos_venosos" :error="form.errors.has('acces_venoso_id')"
                    :error-messages="form.errors.get('acces_venoso_id')" :loading="form.busy"></v-select>
            </div>
            <div class="col-12">
                <v-select dense outlined hide-details="auto" :items="meta.estados_examen" label="Estado Examen"
                    v-model="form.estadoexamenfisico_id" :error="form.errors.has('estadoexamenfisico_id')"
                    :error-messages="form.errors.get('estadoexamenfisico_id')" :loading="form.busy"></v-select>
            </div>
            <div class="col-12">
                <v-textarea dense outlined hide-details="auto" rows="2" label="Observaciones" v-model="form.observacion"
                    :error="form.errors.has('observacion')" :error-messages="form.errors.get('observacion')"
                    :loading="form.busy"></v-textarea>
            </div>
        </div>
    </v-container>
</template>

<script>
export default {
    props: {
        apiResource: { type: String },
    },
    data: () => ({
        tabId: 1,
        metaService: "getMetaCRUDExamenFisico", //si es null no hace request
        meta: [],
        saving: false,
        item: null,
        action: "create",
        form: new Form({
            id: null,
            solicitud_id: null,
            especialista_id: null,
            peso: null,
            talla: null,
            presion_sistolica: null,
            presion_diastolica: null,
            frec_cardiaca: null,
            temperatura: null,
            acces_venoso_id: null,
            estadoexamenfisico_id: null,
            observacion: null,
        }),
    }),
    computed: {
        readonly() {
            return this.action === "delete" || this.action === "show";
        },
    },
    mounted() {
        this.getMeta();
    },
    methods: {
        cleanForm() {
            this.form.clear();
            this.form.reset();
        },
        async openForm(data) {
            this.form.clear();
            this.form.reset();
            await this.getMeta();
            this.action = data.action;
            this.loadData(data);
        },
        loadData({ item }) {
            if (item) {
                this.item = item.examenFisico;
                this.form.fill(this.item);
            }
        },
        async getMeta() {
            if (!this.metaService) return;
            if (this.meta.length != 0) return;
            try {
                this.form.busy = true;
                const params = { service: this.metaService };
                const { data } = await this.form.get(`/bancosangre/common`, { params });
                this.meta = data;
            } catch (error) {
                Toastr.error(params.service);
            } finally {
                this.form.busy = false;
            }
        },
        async submit(data) {
            let success = false;
            try {
                this.saving = true;

                if (
                    this.action === "delete" &&
                    !confirm("¿Realmente desea eliminar el registro?")
                )
                    return;
                const { data } = await this.form.req(
                    `/${this.apiResource}`,
                    this.action
                );
                this.loadData({ item: data });

                if (this.action === "create") {
                    Toastr.success("registro creado!");
                    this.form.clear();
                    this.cleanForm();
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
                    this.form.clear();
                    this.cleanForm();
                }

                this.$emit("submited", data);
                success = true;
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            } finally {
                this.saving = false;
            }
            return success;
        },
    },
};
</script>

<style></style>

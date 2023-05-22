<template>
    <v-container>
        <div class="row">
            <div class="col-12">
                <v-select hide-details="auto" outlined dense v-model="form.precalificacion_id"
                    :items="meta.precalificaciones" label="PRECALIFICACIÓN" :error="form.errors.has('precalificacion_id')"
                    :error-messages="form.errors.get('precalificacion_id')"></v-select>
            </div>
            <template v-if="form.precalificacion_id == 3">
                <div class="col-lg-3 col-md-3">
                    <v-select hide-details="auto" outlined dense v-model="form.permanencia_id" :items="meta.permanencias"
                        @change="clcFechaHabili()" label="PERMANENCIA"></v-select>
                </div>
                <div class="col-lg-3 col-md-3">
                    <v-text-field dense outlined hide-details="auto" label="TIEMPO" v-on:keyup="clcFechaHabili()"
                        v-model="form.tiempo" :error="form.errors.has('tiempo')"
                        :error-messages="form.errors.get('tiempo')"></v-text-field>
                </div>
                <div class="col-lg-6 col-md-6">
                    <v-text-field dense outlined hide-details="auto" type="date" label="FECHA QUE PUEDE RETOMAR"
                        v-model="form.fecha_habilitacion" readonly :error="form.errors.has('fecha_habilitacion')"
                        :error-messages="form.errors.get('fecha_habilitacion')"></v-text-field>
                </div>
            </template>
            <template v-if="![1, 2].includes(form.precalificacion_id)">
                <div class="col-12">
                    <v-textarea dense outlined hide-details="auto" rows="2" label="MOTIVOS" v-model="form.motivo"
                        :error="form.errors.has('motivo')" :error-messages="form.errors.get('motivo')"></v-textarea>
                </div>
            </template>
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
        metaService: "getMetaCRUDPrecalificacion", //si es null no hace request
        meta: [],
        saving: false,
        item: null,
        action: "create",
        form: new Form({
            id: null,
            solicitud_id: null,
            tiempo: null,
            permanencia_id: 3,
            fecha_habilitacion: null,
            motivo: null,
            precalificacion_id: 1,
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
            this.action = data.action;
            this.loadData(data);
        },
        loadData({ item }) {
            if (item) {
                this.form.solicitud_id = item.id;
                if (item.precalificacionDetalle) {
                    this.item = item.precalificacionDetalle;
                    this.form.fill(this.item);
                }
            }
        },
        async getMeta() {
            if (!this.metaService) return;
            try {
                const params = { service: this.metaService };
                const { data } = await this.form.get(`/bancosangre/common`, { params });
                this.meta = data;
            } catch (error) {
                Toastr.error(params.service);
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
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
                }

                this.$emit("submited", data);
                success = true;
                if (this.action !== "edit") {
                    this.cleanForm();
                }
            } catch (error) {
                this.$store.dispatch("SHOW_ERROR", error);
            } finally {
                this.saving = false;
            }
            return success;
        },
        clcFechaHabili() {
            let dateincrement = "days";
            if (this.form.tiempo) {
                switch (this.form.permanencia_id) {
                    case 1:
                        dateincrement = "years";
                        break;
                    case 2:
                        dateincrement = "months";
                        break;
                    default:
                        dateincrement = "days";
                        break;
                }
                this.form.fecha_habilitacion = Moment()
                    .add(this.form.tiempo, dateincrement)
                    .format("YYYY-MM-DD");
            }
        },
    },
};
</script>

<style></style>

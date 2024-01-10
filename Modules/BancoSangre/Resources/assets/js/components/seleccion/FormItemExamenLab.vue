<template>
    <v-container>
        <div class="row">
            <div class="col-12">
                <v-autocomplete dense outlined hide-details="auto" label="Especialista Toma Prueba" :readonly="readonly"
                    v-model="form.tomo_prueba_id" :items="meta.especialistas" :error="form.errors.has('tomo_prueba_id')"
                    :loading="form.busy" :error-messages="form.errors.get('tomo_prueba_id')"></v-autocomplete>
            </div>
            <div class="col-sm-2">
                <v-text-field dense outlined shaped v-model="form.grupo_sanguineo" label="Grupo Sanguineo"
                    hide-details="auto" :error-messages="form.errors.get('grupo_sanguineo')" :loading="form.busy"
                    :readonly="readonly" @change="form.isUpdated = true"></v-text-field>
            </div>
            <div class="col-sm-2">
                <v-text-field dense outlined shaped v-model="form.factor_rh" label="Factor RH" hide-details="auto"
                    :error-messages="form.errors.get('factor_rh')" :loading="form.busy" :readonly="readonly"
                    @change="form.isUpdated = true"></v-text-field>
            </div>
            <div class="col-sm-2">
                <v-text-field dense outlined shaped v-model="form.titulacion" label="Titulación" hide-details="auto"
                    :error="form.errors.has('titulacion')" :error-messages="form.errors.get('titulacion')"
                    :loading="form.busy" :readonly="readonly" @change="form.isUpdated = true"></v-text-field>
            </div>
            <div class="col-sm-2">
                <v-text-field dense outlined shaped v-model="form.score" label="Score" hide-details="auto"
                    :error="form.errors.has('score')" :error-messages="form.errors.get('score')" :readonly="readonly"
                    @change="form.isUpdated = true" :loading="form.busy"></v-text-field>
            </div>
            <div class="col-sm-4">
                <v-autocomplete dense outlined v-model="form.fenotipo_id" :items="meta.fenotipos" label="Fenotipo"
                    hide-details="auto" :error="form.errors.has('fenotipo_id')" :loading="form.busy"
                    :error-messages="form.errors.get('fenotipo_id')" :readonly="readonly"
                    @change="form.isUpdated = true"></v-autocomplete>
            </div>
            <div class="col-sm-2">
                <v-text-field dense outlined shaped v-model="form.hemoglobina" label="Hemoglobina" hide-details="auto"
                    :error="form.errors.has('hemoglobina')" :error-messages="form.errors.get('hemoglobina')"
                    :loading="form.busy" :readonly="readonly" @change="form.isUpdated = true"></v-text-field>
            </div>
            <div class="col-sm-2">
                <v-text-field dense outlined shaped v-model="form.hematocrito" label="Hematocrito" hide-details="auto"
                    :error="form.errors.has('hematocrito')" :error-messages="form.errors.get('hematocrito')"
                    :loading="form.busy" :readonly="readonly" @change="form.isUpdated = true"></v-text-field>
            </div>
            <div class="col-lg-3 col-md-3">
                <v-select dense outlined hide-details="auto" label="Acceso Venoso" :readonly="readonly"
                    v-model="form.acces_venoso_id" :items="meta.accesos_venosos" :error="form.errors.has('acces_venoso_id')"
                    :error-messages="form.errors.get('acces_venoso_id')" :loading="form.busy"></v-select>
            </div>

            <div class="col-12">
                <v-autocomplete dense outlined hide-details="auto" label="Especialista Valida Prueba" :readonly="readonly"
                    v-model="form.valido_prueba_id" :items="meta.especialistas" :error="form.errors.has('valido_prueba_id')"
                    :error-messages="form.errors.get('valido_prueba_id')" :loading="form.busy"></v-autocomplete>
            </div>
            <div class="col-2">
                <v-switch hide-details="auto" v-model="form.diferido" inset label="DIFERIDO"
                    :readonly="readonly"></v-switch>
            </div>
            <div class="col-10" v-if="form.diferido">
                <v-textarea dense outlined hide-details="auto" rows="3" label="MOTIVOS DIFERIDO" v-model="form.motivo_diferido"
                    :error="form.errors.has('motivo_diferido')" :error-messages="form.errors.get('motivo_diferido')"></v-textarea>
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
        metaService: "getMetaCRUDExamenPreDon", //si es null no hace request
        meta: [],
        saving: false,
        item: null,
        action: "create",
        form: new Form({
            id: null,
            solicitud_id: null,
            tomo_prueba_id: null,
            valido_prueba_id: null,
            gruposanguineo_id: null,
            grupo_sanguineo: null,
            factor_rh: null,
            titulacion: null,
            score: null,
            hemoglobina: null,
            hematocrito: null,
            fenotipo_id: null,
            diferido: false,
            motivo_diferido: null,
            acces_venoso_id: null,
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
                this.item = item.examenPreDonacion;
                this.form.innerAssignForm(this.item);
            }
            this.form.solicitud_id = item.id;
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
                    this.cleanForm();
                }
                if (this.action === "edit") {
                    Toastr.success("registro actualizado!");
                }
                if (this.action === "delete") {
                    Toastr.success("registro eliminado!");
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

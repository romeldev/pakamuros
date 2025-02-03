<template>
    <v-dialog v-model="dialog" width="50rem" persistent scrollable>
        <v-card>
            <v-card-title>EJECUTAR REGENERACIÓN DE FARMACIA
                <v-btn elevation="0" x-small @click="closeForm" :disabled="form.busy" color="error" title="Cerrar" fab
                    absolute right>
                    <v-icon color="white">mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row dense class="pa-3">
                    <v-alert type="warning" border="left" outlined prominent>
                        <span>
                            <strong>ADVERTENCIA!!!</strong>
                        </span> <br>
                        <span>
                            Una vez iniciado el proceso, este no debe ser detenido ni se debe actualizar la
                            pagina
                        </span>
                    </v-alert>
                    <v-col cols="12">
                        <v-autocomplete label="Farmacia" :items="meta['farmacias']" v-model="form.IdAlmacenes" multiple
                            :loading="form.busy" hide-details="auto" dense outlined clearable
                            :error-messages="form.errors.get('IdAlmacenes')">
                            <template v-slot:prepend-item>
                                <v-list-item ripple @mousedown.prevent @click="toggle">
                                    <v-list-item-action>
                                        <v-icon :color="form.IdAlmacenes.length > 0 ? 'indigo darken-4' : ''">
                                            {{ icon }}
                                        </v-icon>
                                    </v-list-item-action>
                                    <v-list-item-content>
                                        <v-list-item-title>
                                            SELECCIONAR TODO
                                        </v-list-item-title>
                                    </v-list-item-content>
                                </v-list-item>
                                <v-divider class="mt-2"></v-divider>
                            </template>
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense hide-details="auto" outlined append-icon="mdi-magnify" :hint="form.Insumo"
                            persistent-hint :loading="form.busy" @keydown.enter="findCodigo()"
                            @click:append="$refs.seleccionfarmref.openModal()"
                            :error-messages="form.errors.get('codigo')" v-model="form.Codigo" label="Codigo Insumo">
                        </v-text-field>
                        <CModalFarmInsumo ref="seleccionfarmref" @selected="selectedInsumo($event)" withMov>
                        </CModalFarmInsumo>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-btn block @click="initProcess" color="primary" :loading="form.busy">
                    INICIAR REGENERACIÓN
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState, mapActions } from "vuex";
export default {
    data: () => ({
        apiUrl: "/farmacia/tools/regenerar",
        dialog: false,
        meta: [],
        form: new Form({
            IdAlmacenes: [],
            Codigo: null,
            Insumo: null,
        }),
    }),
    computed: {
        selectedAll() {
            return this.form.IdAlmacenes.length === this.meta['farmacias']?.length;
        },
        selectedSome() {
            return this.form.IdAlmacenes.length > 0 && !this.selectedAll
        },

        icon() {
            if (this.selectedAll) return 'mdi-close-box'
            if (this.selectedSome) return 'mdi-minus-box'
            return 'mdi-checkbox-blank-outline'
        },
    },
    methods: {
        ...mapActions({
            fetchCommon: "farmacia/maestras/FETCH_TO_COMMON",
        }),
        toggle() {
            this.$nextTick(() => {
                if (this.selectedAll) {
                    this.form.IdAlmacenes = []
                } else {
                    this.form.IdAlmacenes = this.meta['farmacias']?.map((x) => x.value).slice()
                }
            })
        },
        clearForm() {
            this.form.reset();
            this.getData();
        },
        openForm() {
            this.dialog = true;
            this.getResources();
        },
        closeForm() {
            this.form.reset();
            this.dialog = false;
        },
        async getResources() {
            try {
                this.form.busy = true;
                let { data } = await this.fetchCommon('listRegenerar');
                this.meta = data;
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async initProcess(reset = true) {
            if (!this.validateForm()) return;
            try {
                this.form.busy = true;
                let { value } = await Swal.fire({
                    title: "ADVERTENCIA",
                    text: "Esta seguro de iniciar el procedimiento?",
                    icon: 'question',
                    showDenyButton: true,
                    confirmButtonText: "SI, EJECUTAR!",
                    denyButtonText: "NO, CANCELAR!",
                });
                if (!value) return;
                let { data } = await this.form.post(this.apiUrl);
                this.$toast2('success', 'Proceso registrado exitosamente');
                // this.$emit('event:success');
                this.closeForm();
            } catch (error) {
                this.$toast2('error', error);
            } finally {
                this.form.busy = false;
            }
        },
        async findCodigo() {
            this.form.Insumo = null;
            let codigo = this.form.Codigo;
            if (!codigo) return;
            this.$refs.seleccionfarmref.filters.Codigo = codigo;
            await this.$refs.seleccionfarmref.getRecordsByFilter(true);
            await this.getData();
        },
        selectedInsumo(item) {
            this.form.Codigo = item.Codigo;
            this.form.Insumo = item.Nombre;
        },
        validateForm() {
            this.form.errors.clear();
            if (this.form.IdAlmacenes.length == 0) {
                this.form.errors.set('IdAlmacenes', 'Seleccione al menos una farmacia');
            }
            return !this.form.errors.any();
        },
    }
}
</script>

<style></style>

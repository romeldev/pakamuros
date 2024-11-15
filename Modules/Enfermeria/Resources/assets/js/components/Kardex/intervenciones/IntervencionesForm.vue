<template>
    <v-dialog v-model="dialog" width="40rem" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="form.busy">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12">
                        <v-autocomplete dense :items="meta.tipos" v-model="form.IdTipo" hide-details="auto"
                            :error-messages="errors.get(`IdTipo`)" @change="changeTipo()" :readonly="busy">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" v-if="form.IdTipo == 8">
                        <VSelectServicio v-model="form.Producto" ref="prodRef"
                            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento" top
                            :readonly="busy || !isNull(form.IdProducto)" @click:item="handleProduct($event)"
                            @click:clear="clearProduct()" :search="isNull(form.IdProducto)"
                            :errors="errors.get(`IdProducto`)" />
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete dense outlined label="Estado" :items="meta.estados" v-model="form.IdEstado"
                            hide-details="auto" :error="form.errors.has('IdEstado')"
                            :error-messages="form.errors.get('IdEstado')" :readonly="form.busy">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12">
                        <v-text-field dense outlined label="Fecha Hora Administración" type="datetime-local"
                            v-model="form.FechaHoraEjecucion" hide-details="auto"
                            :error="form.errors.has('FechaHoraEjecucion')"
                            :error-messages="form.errors.get('FechaHoraEjecucion')" />
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" :loading="form.busy">GUARDAR</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
<script>
import moment from 'moment';
import InterconsultasModal from '../InterconsultasModal.vue';
import { mapState } from 'vuex';
export default {
    components: {
        InterconsultasModal,
    },
    data: () => ({
        icon: 'mdi-table',
        title: 'EJECUCIÓN DE EXAMENES',
        action: 'create',
        dialog: false,
        apiUrl: '/enfermeria/kardex/seguimiento/interconsulta/ejecutada',
        meta: {},
        form: new Form({
            IdIntervencion: null,
            IdKardex: null,
            IdTipo: null,
            IdProducto: null,
            IdFrecuencia: null,
            FrecuenciaPersonalizada: null,
            IdEmpleado: null,
            Observaciones: null,
        }),
    }),
    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.kardex.form.Atencion,
            medicamentos: state => state.enfermeria.kardex.form.Medicamentos || [],
        }),
    },
    created() {
        this.fetchMeta();
    },
    methods: {
        clear() {
            this.form.reset();
            this.form.clear();
            this.form.errors.clear();
        },
        open(action = "create", data) {
            this.action = action;
            this.dialog = true;
            if (data) {
                this.form.fillMatch(data);
            } else {
                let params = this.$route.params;
                this.form.IdKardex = params.id;
                this.form.IdTipoFinanciamiento = this.atencion.IdTipoFinanciamiento;
            }
        },
        close() {
            this.clear();
            this.dialog = false;
        },
        async onSubmit() {
            try {
                if (
                    this.action === "delete" &&
                    !confirm("¿Está seguro de eliminar este registro?")
                )
                    return;
                if (this.action === "create") {
                    let { data } = await this.form.post(this.apiUrl);
                    this.$emit("event:success", this.action, data.data);
                } else if (this.action === "delete") {
                    let { data } = await this.form.delete(
                        `${this.apiUrl}/${this.form.IdInterconsultaEjecutada}`
                    );
                    this.$emit("event:success", this.action, this.form.data());
                } else if (this.action === "edit") {
                    let { data } = await this.form.put(
                        `${this.apiUrl}/${this.form.IdInterconsultaEjecutada}`
                    );
                    this.$emit("event:success", this.action, data.data);
                }
                this.$toast("success", "Operación realizada con éxito");
                this.close();
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        async fetchMeta() {
            try {
                let { data } = await this.$fetchCommon('/enfermeria/common', 'metaKardexIntervenciones');
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        changeFrecuencia() {
            this.form.FrecuenciaPersonalizada = null;
        },
        changeTipo() {
            this.form.IdProducto = null;
            this.form.Producto = null;
        },
        handleProduct(item) {
            this.form.IdProducto = item.IdProducto;
            this.form.Producto = item.Nombre;
        },
        clearProduct() {
            this.form.IdProducto = null;
            this.form.Producto = null;
        },
    }
}
</script>

<style></style>

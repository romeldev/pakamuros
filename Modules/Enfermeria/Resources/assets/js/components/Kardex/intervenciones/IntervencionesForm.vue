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
                        <v-autocomplete dense :items="meta.tipos" v-model="form.IdTipo" hide-details="auto" label="Intervención"
                            outlined :error-messages="form.errors.get(`IdTipo`)" @change="changeTipo()"
                            :readonly="form.busy">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" v-if="form.IdTipo == 8">
                        <VSelectServicio v-model="form.Producto" ref="prodRef" label="Otro Servicio"
                            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento" top outlined clearable
                            :readonly="form.busy " @click:item="handleProduct($event)"
                            @click:clear="clearProduct()" :search="isNull(form.IdProducto)"
                            :errors="form.errors.get('IdProducto')" />
                    </v-col>
                    <v-col cols="12">
                        <v-autocomplete dense outlined :items="meta.frecuencias" v-model="form.IdFrecuencia"
                            hide-details="auto" label="Frecuencia" :error-messages="form.errors.get(`IdFrecuencia`)"
                            @change="changeFrecuencia()" :readonly="form.busy">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" v-if="form.IdFrecuencia == 1">
                        <v-text-field dense outlined label="Frecuencia Personalizada"
                            v-model="form.FrecuenciaPersonalizada" hide-details="auto"
                            :error="form.errors.has('FrecuenciaPersonalizada')"
                            :error-messages="form.errors.get('FrecuenciaPersonalizada')" />
                    </v-col>
                    <!-- <v-col cols="12" v-if="tipoIntervencion.RequiereResultado">
                        <v-text-field dense outlined label="Valor Intervención"
                            v-model="form.Resultado" hide-details="auto"
                            :error="form.errors.has('Resultado')"
                            :error-messages="form.errors.get('Resultado')" />
                    </v-col> -->
                    <v-col cols="12">
                        <v-textarea dense outlined label="Observaciones" rows="2"
                            v-model="form.Observaciones" hide-details="auto"
                            :error="form.errors.has('Observaciones')"
                            :error-messages="form.errors.get('Observaciones')" />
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
import InterconsultasModal from '../InterconsultasModal.vue';
import { mapState } from 'vuex';
export default {
    components: {
        InterconsultasModal,
    },
    data: () => ({
        icon: 'mdi-table',
        title: 'FORMULARIO DE INTERVENCIONES',
        action: 'create',
        dialog: false,
        apiUrl: '/enfermeria/kardex/seguimiento/intervencion',
        meta: {},
        form: new Form({
            IdIntervencion: null,
            IdKardex: null,
            IdTipo: null,
            IdProducto: null,
            Producto: null,
            IdFrecuencia: null,
            IdTipoFinanciamiento: null,
            FrecuenciaPersonalizada: null,
            IdEmpleado: null,
            Observaciones: null,
        }),
    }),
    computed: {
        ...mapState({
            atencion: (state) => state.enfermeria.kardex.form.Atencion,
        }),
        tipoIntervencion() {
            if (!this.form.IdTipo) return {};
            return this.meta.tipos.find((item) => item.value == this.form.IdTipo) || {};
        },
    },
    created() {
        console.log(this.atencion);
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
                        `${this.apiUrl}/${this.form.IdIntervencion}`
                    );
                    this.$emit("event:success", this.action, this.form.data());
                } else if (this.action === "edit") {
                    let { data } = await this.form.put(
                        `${this.apiUrl}/${this.form.IdIntervencion}`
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

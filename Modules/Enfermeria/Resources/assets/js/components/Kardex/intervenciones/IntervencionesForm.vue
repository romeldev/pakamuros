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
                            label="Intervención" outlined :error-messages="form.errors.get(`IdTipo`)"
                            @change="changeTipo()" :readonly="form.busy">
                        </v-autocomplete>
                    </v-col>
                    <v-col cols="12" v-if="form.IdTipo == 8">
                        <VSelectServicio v-model="form.Producto" ref="prodRef" label="Otro Servicio"
                            :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento" top outlined clearable
                            :readonly="form.busy" @click:item="handleProduct($event)" @click:clear="clearProduct()"
                            :search="isNull(form.IdProducto)" :errors="form.errors.get('IdProducto')" />
                    </v-col>
                    <v-col cols="12" v-if="tipoIntervencion?.RequiereResultado || form.IdTipo == 8">
                        <v-text-field dense outlined label="Valor" v-model="form.Valor" hide-details="auto"
                            :error="form.errors.has('Valor')" :error-messages="form.errors.get('Valor')" />
                    </v-col>
                    <template v-if="tipoIntervencion?.RequiereFrecuencia || form.IdTipo == 8">
                        <v-col cols="12" md="6">
                            <v-autocomplete dense outlined label="Frecuencia" :items="meta.frecuencias"
                                v-model="form.IdFrecuencia" hide-details="auto" :error="form.errors.has('IdFrecuencia')"
                                @change="changeFrecuencia" :error-messages="form.errors.get('IdFrecuencia')"
                                :readonly="form.busy">
                            </v-autocomplete>
                        </v-col>
                        <v-col v-if="form.IdFrecuencia === 1" cols="12" md="6">
                            <v-text-field dense outlined label="Frecuencia Personalizada"
                                v-model="form.FrecuenciaPersonalizada" hide-details="auto"
                                :error="form.errors.has('FrecuenciaPersonalizada')"
                                :error-messages="form.errors.get('FrecuenciaPersonalizada')" />
                        </v-col>
                    </template>
                    <v-col cols="12">
                        <v-autocomplete dense outlined label="Turno" :items="meta.turnos" v-model="form.IdTurno"
                            hide-details="auto" :error="form.errors.has('IdTurno')"
                            :error-messages="form.errors.get('IdTurno')" :readonly="form.busy">
                        </v-autocomplete>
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
                <v-btn color="primary" @click="onSubmit()" v-if="action == 'create'" :loading="form.busy">CREAR</v-btn>
                <v-btn color="success" @click="onSubmit()" v-if="action == 'edit'"
                    :loading="form.busy">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" v-if="action == 'delete'" :loading="form.busy">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>
<script>
import moment from 'moment';
import { mapState } from 'vuex';
export default {
    data: () => ({
        icon: 'mdi-table',
        title: 'EJECUCIÓN',
        action: 'create',
        dialog: false,
        apiUrl: '/enfermeria/kardex/seguimiento/intervencion/ejecutada',
        meta: {
            turnos: [],
        },
        form: new Form({
            IdIntervencionEjecutada: null,
            IdSeguimiento: null,
            IdTipo: null,
            IdProducto: null,
            Producto: null,
            IdFrecuencia: null,
            FrecuenciaPersonalizada: null,
            IdEmpleado: null,
            IdTurno: null,
            IdEstado: 1,
            IdTipoFinanciamiento: null,
            Valor: null,
            Observaciones: null,
            FechaHoraRegistro: null,
            FechaHoraEjecucion: moment().format('YYYY-MM-DDTHH:mm'),
        }),
    }),
    computed: {
        ...mapState({
            items: state => state.enfermeria.kardex.form.Intervenciones || [],
            atencion: (state) => state.enfermeria.kardex.form.Atencion,
        }),
        tipoIntervencion() {
            if (!this.form.IdTipo) return {};
            return this.meta.tipos.find((item) => item.value == this.form.IdTipo) || {};
        },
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
            this.form.fillMatch(data);
            if (this.isNull(this.form.IdIntervencionEjecutada)) {
                this.currentTurno();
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
                        `${this.apiUrl}/${this.form.IdIntervencionEjecutada}`
                    );
                    this.$emit("event:success", this.action, this.form.data());
                } else if (this.action === "edit") {
                    let { data } = await this.form.put(
                        `${this.apiUrl}/${this.form.IdIntervencionEjecutada}`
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
        currentTurno() {
            let time = moment().format('HH:mm');
            let turno = this.meta.turnos.find(t => t.inicio <= time && t.fin >= time);
            this.form.IdTurno = turno?.value || 3;
        },
        changeFrecuencia() {
            this.form.FrecuenciaPersonalizada = null;
        },
    }
}
</script>

<style></style>

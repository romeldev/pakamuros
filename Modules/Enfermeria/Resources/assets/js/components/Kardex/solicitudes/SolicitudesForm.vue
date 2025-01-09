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
                        <v-text-field dense outlined label="Examen Solicitado" v-model="form.Producto"
                            hide-details="auto" :error="form.errors.has('Producto')"
                            :error-messages="form.errors.get('Producto')" :readonly="!isNull(form.IdProducto)">
                            <template #append>
                                <v-btn v-if="isNull(form.IdProducto)" icon color="primary"
                                    @click="$refs.recetas.open(atencion.IdAtencion)" :disabled="form.busy">
                                    <v-icon>mdi-magnify</v-icon>
                                </v-btn>
                                <v-btn v-else icon color="error" :disabled="form.busy" @click="clearInsumoReceta()">
                                    <v-icon>mdi-close</v-icon>
                                </v-btn>
                            </template>
                        </v-text-field>
                        <RecetasSrvModal ref="recetas" @click:item="handleInsumoReceta" />
                    </v-col>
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
import RecetasSrvModal from '../RecetasSrvModal.vue';
import { mapState } from 'vuex';
export default {
    components: {
        RecetasSrvModal,
    },
    data: () => ({
        icon: 'mdi-table',
        title: 'EJECUCIÓN DE EXAMENES',
        action: 'create',
        dialog: false,
        apiUrl: '/enfermeria/kardex/seguimiento/solicitud/ejecutada',
        meta: {},
        form: new Form({
            IdSolicitudEjecutada: null,
            IdSeguimiento: null,
            IdReceta: null,
            IdRecetaItem: null,
            IdProducto: null,
            Producto: null,
            Cantidad: 1,
            IdTurno: null,
            IdEstado: 1,
            FechaHoraRegistro: null,
            FechaHoraEjecucion: moment().format('YYYY-MM-DDTHH:mm'),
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
            this.form.fillMatch(data);
            if (this.isNull(this.form.IdTurno)) {
                this.currentTurno();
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
                        `${this.apiUrl}/${this.form.IdSolicitudEjecutada}`
                    );
                    this.$emit("event:success", this.action, this.form.data());
                } else if (this.action === "edit") {
                    let { data } = await this.form.put(
                        `${this.apiUrl}/${this.form.IdSolicitudEjecutada}`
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
                let { data } = await this.$fetchCommon('/enfermeria/common', 'metaKardexProcedimientoEjecucion');
                this.meta = data;
            } catch (error) {
                this.$toast2("error", error);
            }
        },
        currentTurno() {
            let time = moment().format('HH:mm');
            let turno = this.meta.turnos.find(t => t.inicio <= time && t.fin >= time);
            this.form.IdTurno = turno?.value || 3;
        },
        async handleInsumoReceta(item) {
            this.form.IdProducto = item.IdProducto;
            this.form.IdReceta = item.IdReceta;
            this.form.IdRecetaItem = item.IdRecetaItem;
            this.form.Producto = item.Nombre;
        },
        clearInsumoReceta() {
            this.form.IdProducto = null;
            this.form.IdReceta = null;
            this.form.IdRecetaItem = null;
            this.form.Producto = null;
        },
    }
}
</script>

<style></style>

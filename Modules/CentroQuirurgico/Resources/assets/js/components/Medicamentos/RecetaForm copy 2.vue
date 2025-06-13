<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <BuscadorRecetaFarm class="ml-3" @receta-seleccionada="handleBuscar" title="Agregar medicamentos para el monitoreo" />
                <v-spacer></v-spacer>
                <v-btn fab dark x-small color="error" @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <!-- <v-btn small color="success" class="ml-3" title="Inicializar" @click="inicializarDosis"
                    v-if="!horasInicializadas && !readonly && form.Detalles.length > 0">
                    <v-icon>mdi-play</v-icon>Inicializar
                </v-btn>
                <v-btn small color="error" class="ml-3" title="Finalizar" @click="finalizarDosis"
                    v-if="horasInicializadas && !readonly">
                    <v-icon>mdi-stop</v-icon>Finalizar
                </v-btn> -->
                <!-- <div v-if="!readonly && horasInicializadas">
                    <v-btn icon x-small color="primary" @click="agregarDosisColumna">
                        <v-icon small>mdi-plus</v-icon>
                    </v-btn>
                </div> -->
                <table class="table table-bordered table-sm" style="margin-bottom: 0px;">
                    <thead style="background-color: #115884; color: white !important;">
                        <tr class="text-center">
                            <th>MEDICAMENTOS</th>
                            <th>VÍA</th>
                            <template v-for="(n, i) in totalDosis">
                                <th>
                                    DOSIS {{ i + 1 }}
                                    <v-btn icon x-small v-if="i === totalDosis - 1 && i > 0 && !readonly"
                                        @click="eliminarDosisColumna">
                                        <v-icon small color="error">mdi-delete</v-icon>
                                    </v-btn>
                                </th>
                            </template>
                            <!-- BOTÓN PARA AGREGAR COLUMNA -->
                            <th class="text-center">
                                <v-btn icon small elevation="2" color="success" @click="agregarDosisColumna"
                                    :disabled="readonly || !horasInicializadas || form.Detalles.every(item => item.Bloqueado)"
                                    title="Agregar columna de dosis">
                                    <v-icon >mdi-plus</v-icon>
                                </v-btn>
                            </th>

                            <!-- BOTONES DE CONTROL -->
                            <th class="text-right pr-4">
                                <v-btn color="success" class="ml-2" @click="inicializarDosis"
                                    v-if="!horasInicializadas && !readonly && form.Detalles.length > 0"
                                    title="Inicializar" >
                                    <v-icon left>mdi-play</v-icon>Inicializar
                                </v-btn>

                                <v-btn color="error" class="ml-2" @click="finalizarDosis"
                                    v-if="horasInicializadas && !readonly" title="Finalizar" >
                                    <v-icon left>mdi-stop</v-icon>Finalizar
                                </v-btn>
                            </th>
                            <!-- <th>
                                <v-btn icon small elevation="2" color="success" @click="agregarDosisColumna"
                                    :disabled="readonly || !horasInicializadas || form.Detalles.every(item => item.Bloqueado)"
                                    title="Agregar columna de dosis">
                                    <v-icon small>mdi-plus</v-icon>
                                </v-btn>
                            </th> -->
                            <!-- <th style="width: 40px;"></th> -->
                        </tr>
                    </thead>
                    <tbody style="background-color: #f3faff;">
                        <tr v-for="(item, index) in form.Detalles" :key="`med-${index}`">
                            <td>{{ item.Nombre }}</td>
                            <td>{{ item.Via }}</td>
                            <!-- <template v-for="i in totalDosis">
                                <td>
                                    <input type="number" v-model="item.Dosis[i - 1]" class="input-cell" min="0"
                                        :readonly="readonly || i < totalDosis" />
                                </td>
                            </template> -->
                            <template v-for="i in totalDosis">
                                <td>
                                    <input type="number" v-model="item.Dosis[i - 1]" class="input-cell" min="0"
                                        :readonly="item.Bloqueado || readonly || i < totalDosis"
                                        :placeholder="item.Bloqueado ? '—' : ''" />
                                </td>

                            </template>

                            <td class="text-center">
                                <v-btn @click="removeItem(item)" icon small tabindex="-1" :disabled="readonly">
                                    <v-icon color="error" small>mdi-delete</v-icon>
                                </v-btn>
                            </td>
                            <td class="text-center">
                                <!-- <v-btn icon small @click="item.Bloqueado = !item.Bloqueado"
                                    :color="item.Bloqueado ? 'grey' : 'success'">
                                    <v-icon>{{ item.Bloqueado ? 'mdi-flag-outline' : 'mdi-flag' }}</v-icon>
                                </v-btn> -->
                                <v-btn icon small @click="toggleBloqueo(item)"
                                    :color="item.Bloqueado ? 'grey' : 'success'">
                                    <v-icon>{{ item.Bloqueado ? 'mdi-flag-outline' : 'mdi-flag' }}</v-icon>
                                </v-btn>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="2"><strong>Horas</strong></td>
                            <template v-for="(n, i) in totalDosis">
                                <td>
                                    <v-text-field v-model="form.Horas[i]" dense hide-details
                                       type="time"></v-text-field>
                                </td>
                            </template>
                            <td></td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>

                <v-alert dense outlined type="error" class="m-0" v-if="form.errors.has('message')" icon="mdi-alert">
                    {{ form.errors.get('message') }}
                </v-alert>
            </v-card-text>
            <v-card-actions class="d-flex">
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" v-if="action == 'create'">Crear</v-btn>
                <v-btn color="success" @click="onSubmit()" :loading="saving" v-if="action == 'edit'">Actualizar</v-btn>
                <v-btn color="error" @click="onSubmit()" :loading="saving" v-if="action == 'delete'">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
        <DialogSync ref="prompt" width="500">
            <template slot-scope="{ value }">
                <v-select color v-model="value.diagnostico"
                    :items="diagnosticos.map(x => ({ ...x, text: `${x.Codigo} - ${x.Diagnostico}`, value: x.IdDiagnostico }))"
                    label="Seleccione un diagnostico" return-object></v-select>
            </template>
        </DialogSync>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex';
import BuscadorRecetaFarm from './BuscadorRecetaFarm.vue';

export default {
    components: { BuscadorRecetaFarm },
    props: {
        atencion: { type: Object, default: () => ({}) },
        diagnosticos: { type: Array, default: () => [] },
        IdFarmacia: { type: Number },
        IdServicio: { type: Number },
        tiposReceta: { type: Array, default: () => [] },
    },
    data() {
        return {
            icon: 'mdi-pill',
            apiResource: '/cqx/receta-quirurgico',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            horasInicializadas: false,
            form: new Form({
                IdReceta: null,
                Fecha: null,
                IdPuntoCarga: null,
                IdServicio: null,
                IdMedico: null,
                IdEstado: 1,
                IdCuenta: null,
                IdAtencion: null,
                SecuenciaEstancia: null,
                IdEvolucion: null,
                PuntoCarga: null,
                Detalles: [],
                Horas: [],
                IdTipoRecetaAtencion: null,
                IdUnidadMedidaDosis: null,
            }),
            index: null,
            action: null,
            meta: { vias: [], dosis: [], farmacias: [], frecuencias: [], unidadMedidas: [] },
            metaLoaded: false,
        };
    },
    computed: {
        ...mapState({ puntosOrdenesMedicas: state => state.repo.maestras.puntosOrdenesMedicas }),
        totalDosis() {
            return this.form.Detalles[0]?.Dosis?.length || 1;
        },
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        title() {
            let tipo = this.tiposReceta?.find(item => item.value === this.form.IdTipoRecetaAtencion);
            return `MONITOREO ${tipo ? tipo.text.toUpperCase() : ''} - MEDICAMENTOS `;
        }
    },
    methods: {
        toggleBloqueo(item) {
            item.Bloqueado = !item.Bloqueado;

            if (!item.Bloqueado) {
                // Al desbloquear, deja vacía la última dosis para que se edite
                const index = item.Dosis.length - 1;
                if (index >= 0) {
                    this.$set(item.Dosis, index, null); // o "" si prefieres texto vacío
                }
            }
        },
        inicializarDosis() {
            const total = this.totalDosis || 1;
            const horaActual = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
            this.form.Detalles.forEach(item => {
                const ultima = item.Dosis?.[item.Dosis.length - 1] ?? 1;
                item.Dosis = Array(total).fill(ultima);
                if (typeof item.Bloqueado === 'undefined') item.Bloqueado = false;
            });
            this.form.Horas = Array(total).fill(horaActual);
            this.horasInicializadas = true;
            this.$toast('info', 'Monitoreo inicializado');
            this.iniciarCronometro(); // Inicia el cronómetro automáticamente
        },
        iniciarCronometro() {
            if (this.timer) clearInterval(this.timer); // Limpieza por si ya hay uno
            this.timer = setInterval(() => {
                this.agregarDosisColumna();
            }, 900000); // cada 15 minutos
        },
        finalizarDosis() {
            clearInterval(this.timer);
            this.timer = null;
            this.horasInicializadas = false;
            this.$toast('info', 'Monitoreo finalizado');
        },
        // agregarDosisColumna() {
        //   const horaActual = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
        //   this.form.Detalles.forEach(item => {
        //     if (item.Bloqueado === true) return;
        //     if (!Array.isArray(item.Dosis)) this.$set(item, 'Dosis', [1]);
        //     const ultima = item.Dosis[item.Dosis.length - 1] ?? 1;
        //     item.Dosis.push(ultima);
        //   });
        //   this.form.Horas.push(horaActual);
        // },
        agregarDosisColumna() {
            // Verificar si todas las filas están bloqueadas
            const todasBloqueadas = this.form.Detalles.every(item => item.Bloqueado === true);

            if (todasBloqueadas) {
                this.$toast('warning', 'No se puede agregar más columnas porque todas las filas están bloqueadas.');
                return;
            }
            const horaActual = new Date().toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit'
            });

            this.form.Detalles.forEach(item => {
                if (!Array.isArray(item.Dosis)) {
                    this.$set(item, 'Dosis', []);
                }

                if (item.Bloqueado) {
                    item.Dosis.push(null); // o "" si prefieres
                } else {
                    const ultima = item.Dosis[item.Dosis.length - 1] ?? 1;
                    item.Dosis.push(ultima);
                }
            });

            this.form.Horas.push(horaActual);
        },

        eliminarDosisColumna() {
            this.form.Detalles.forEach(item => {
                if (item.Dosis.length > 1) item.Dosis.pop();
            });
            if (this.form.Horas.length > 1) this.form.Horas.pop();
        },
        handleBuscar(item) {
            const total = this.totalDosis;
            const nuevaDosis = Array(total).fill(null);
            nuevaDosis[total - 1] = item.DosisUnitaria || 1;
            const nuevaEntrada = {
                IdItem: item.IdItem,
                IdAtencion: item.idCuentaAtencion,
                IdReceta: item.idReceta,
                Nombre: item.Nombre,
                IdVia: item.IdVia || null,
                Via: item.Via || '',
                Dosis: nuevaDosis,
                Cantidad: 1,
                TipoProducto: 0,
                Bloqueado: false
            };
            this.form.Detalles.push(nuevaEntrada);
        },
        removeItem(item) {
            const index = this.form.Detalles.findIndex(x => x.IdItem == item.IdItem);
            this.form.Detalles.splice(index, 1);
        },
        openForm({ action, item, index }) {
            this.form.clear();
            this.form.reset();
            this.dialog = true;
            this.action = action;
            this.index = index;
            this.horasInicializadas = false;
            if (action === 'create') {
                this.form.fill(item);
                this.form.Detalles = [];
                this.form.Horas = [];
            } else {
                this.form.fill({ ...item, Detalles: item.Detalles || [], Horas: item.Horas || [] });
            }
            if (!this.loadedMeta) this.getMeta();
        },
        closeForm() {
            this.form.clear();
            this.form.reset();
            this.dialog = false;
            this.action = null;
            this.index = null;
        },
        async onSubmit() {
            if (this.action == 'delete' && !confirm("¿Desea eliminar el registro?")) return;
            try {
                this.saving = true;
                this.form.clear();
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST');
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReceta}`;
                const { data } = await this.form.submit(method, url);
                this.$toast('success', this.action == 'delete' ? 'Solicitud Eliminada!' : (this.action == 'edit' ? 'Solicitud Actualizada!' : 'Solicitud Registrada!'));
                this.$emit('submited', { action: this.action, item: data.data, index: this.index });
                this.closeForm();
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.saving = false;
            }
        },
        async getMeta() {
            try {
                this.loadingMeta = true;
                const params = { service: 'getMetaFormRecetas' };
                const { data } = await this.form.get('/common', { params });
                this.meta = data;
                this.loadedMeta = true;
            } catch (error) {
                this.$toast('error', error.message);
            } finally {
                this.loadingMeta = false;
            }
        }
    }
};
</script>

<style scoped>
.input-cell {
    width: 100% !important;
    outline: 0 !important;
    text-align-last: center !important;
}

.input-cell:focus {
    border: solid;
    border-width: 1px !important;
    border-color: #2B81D6 !important;
}

.input-invalid {
    border: solid;
    border-width: 1px !important;
    border-color: red !important;
}
</style>

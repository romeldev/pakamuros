<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="closeForm()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pa-0">
                <v-row class="ma-0">
                    <v-col cols="12">
                        <div class="d-flex justify-end">
                            <v-chip class="ml-3" color="orange" text-color="white" v-if="horasDosis[0]">
                                Hora Inicio: {{ horasDosis[0] }}
                            </v-chip>
                            <v-chip class="ml-3" color="red" text-color="white" v-if="horaFin">
                                Hora Fin: {{ horaFin }}
                            </v-chip>
                            <BuscadorServMed class="ml-3" :TienePaquetes="true" :IdFarmacia="IdFarmacia"
                                :IdServicio="IdServicio" :IdPuntoCarga="this.form.IdPuntoCarga"
                                :IdTipoFinanciamiento="atencion.IdTipoFinanciamiento" @click:row="handleBuscar"
                                title="NUEVO" v-if="readonly == false" ref="BuscadorServMed" />
                            <v-btn small color="success" class="ml-3" v-if="!modoEdicion" title="Inicializar"
                                @click="inicializar">
                                <v-icon>mdi-play</v-icon>Inicializar
                            </v-btn>
                            <v-btn small color="error" class="ml-3" v-if="modoEdicion" title="Finalizar"
                                @click="finalizar">
                                <v-icon>mdi-stop</v-icon>Finalizar
                            </v-btn>
                        </div>

                        <div class="d-flex justify-end">
                            <v-btn small color="success" class="ml-3" icon v-if="modoEdicion"
                                title="Agregar columna de Dosis" @click="agregarColumnaDosis">
                                <v-icon>mdi-plus</v-icon>
                            </v-btn>
                        </div>
                        <table class="table table-bordered table-sm" style="margin-bottom: 0;">
                            <thead>
                                <tr class="text-center">
                                    <th width="50">DX</th>
                                    <th>MEDICAMENTOS</th>
                                    <th width="100">VIA</th>
                                    <th v-for="(col, index) in dosisColumns" :key="'dosis-header-' + index">
                                        DOSIS {{ index + 1 }}
                                        <button v-if="index === dosisColumns.length - 1 && dosisColumns.length > 1"
                                            @click="eliminarUltimaColumnaDosis" class="delete-btn">
                                            🗑️
                                        </button>
                                    </th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr v-for="(item, index) in form.Detalles.filter(x => x.TipoProducto === 0)"
                                    :key="`med-${index}`">
                                    <td>
                                        <select v-model="item.IdDiagnostico" :disabled="readonly">
                                            <option :value="null">Seleccione</option>
                                            <option v-for="(x, key) in diagnosticos" :key="key"
                                                :value="x.IdDiagnostico">{{ x.Codigo }}</option>
                                        </select>
                                    </td>
                                    <td>{{ item.Nombre }}</td>
                                    <td>
                                        <select v-model="item.IdVia"
                                            :disabled="item.finalizado || dosisColumns.length > 1">
                                            <option :value="null">Seleccione</option>
                                            <option v-for="(x, key) in meta.vias" :key="key" :value="x.value">{{ x.text
                                                }}</option>
                                        </select>
                                    </td>
                                    <td v-for="(col, i) in dosisColumns" :key="'dosis-' + index + '-' + i">
                                        <input type="number" v-model="item.DosisUnitaria[col]"
                                            :disabled="item.finalizado || i < dosisColumns.length - 1">
                                    </td>
                                    <td class="text-center">
                                        <v-icon @click="toggleBandera(item)" style="cursor: pointer;"
                                            :color="item.finalizado ? 'grey' : 'red'">
                                            mdi-flag
                                        </v-icon>
                                    </td>
                                    <td class="text-center">
                                        <v-btn @click="removeItem(item)" icon small v-if="!readonly">
                                            <v-icon small>mdi-delete</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                                <tr class="text-center">
                                    <td colspan="3"><strong>Horas</strong></td>
                                    <td v-for="(col, index) in dosisColumns" :key="'hora-' + index">
                                        {{ horasDosis[col] || '--:--' }}
                                    </td>
                                    <td></td>
                                </tr>
                            </tbody>
                            <tbody>
                                <tr v-for="(item, key) in form.Detalles.filter(x => x.TipoProducto === 1)"
                                    :key="`med-${key}`">
                                    <td>
                                        <select v-model="item.IdDiagnostico"
                                            :class="{ 'input-cell': true, 'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.IdDiagnostico`) }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.IdDiagnostico`) || ''"
                                            :disabled="readonly">
                                            <option :value="null">Seleccione</option>
                                            <option v-for="(x, key) in diagnosticos" :key="key" :value="x.IdDiagnostico"
                                                v-html="x.Codigo" :title="x.Diagnostico"></option>
                                        </select>
                                    </td>
                                    <td colspan="6">{{ item.Nombre }}</td>
                                    <td>
                                        <input type="number" v-model="item.Cantidad"
                                            :class="{ 'input-cell': true, 'input-invalid': form.errors.has(`Detalles.${realIndex(item.IdItem)}.Cantidad`) }"
                                            :title="form.errors.get(`Detalles.${realIndex(item.IdItem)}.Cantidad`) || ''"
                                            :disabled="readonly">
                                    </td>
                                    <td class="text-center">
                                        <input type="checkbox" v-model="item.Hay" tabindex="-1" :disabled="readonly">
                                    </td>
                                    <td class="text-center">
                                        <v-btn @click="removeItem(item)" icon small tabindex="-1" v-if="!readonly">
                                            <v-icon small>mdi-delete</v-icon>
                                        </v-btn>
                                    </td>
                                </tr>
                            </tbody>
                        </table>

                        <error-message :message="form.errors.get('Detalles')" class="ml-3"></error-message>
                    </v-col>
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary" @click="onSubmit()" :loading="saving" :disabled="modoEdicion"
                    v-if="action == 'create'">Crear</v-btn>
                <v-btn color="success" @click="onSubmit()" :loading="saving" v-if="action == 'edit'">Modificar</v-btn>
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
import { mapState } from 'vuex'

import SelectorPaqueteFarmacia from '@moduleCommon/components/Common/SelectorPaqueteFarmacia.vue'

export default {
    props: {
        atencion: { type: Object, default: () => { } },
        diagnosticos: { type: Array, default: () => [] },
        IdFarmacia: { type: Number },
        IdServicio: { type: Number },
        enablePrescriptor: { type: Boolean, default: false },
    },

    components: {
        SelectorPaqueteFarmacia,
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'RECETA - DETALLE',
            apiResource: '/common/receta-farms/medicamentos',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            dosisColumns: [0], // Inicialmente solo una columna de dosis
            modoEdicion: false, // Controla el estado de los botones
            mostrarBandera: false, // Controla si las banderas deben aparecer o no
            horasDosis: {}, // Almacena las horas por cada columna de dosis
            DosisUnitaria: false,
            mostrarBanderas: {},
            ultimaColumnaActiva: 0, // 🔹 Almacena la última columna agregada
            horaFin: null,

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
                IdVisitaMedica: null,
                Detalles: [],
            }),

            index: null,
            action: null,

            headers: [
                { text: 'NOMBRE', value: 'Nombre', },
                { text: 'DX', value: 'IdDiagnostico', width: '100', align: 'center' },
                { text: 'HAY', value: 'Hay', width: '30', align: 'center' }, //Hay haySaldo
                { text: 'VIA', value: 'IdVia', width: '130', align: 'center' },
                // { value: 'IdDosis', text: 'DOSIS', width: '80', align: 'center'  },
                { text: 'DOSIS(U)', value: 'DosisUnitaria', width: '80', align: 'center' },
                { text: 'UM', value: 'UnidadMedida', width: '80', align: 'center' },
                { text: 'FRECUENCIA', value: 'IdFrecuencia', width: '200', align: 'center' },
                { text: 'CANT', value: 'Cantidad', width: '80', align: 'center' },
                { text: 'DURACION', value: 'DuracionTratamiento', width: '80', align: 'center' },
                { text: '', value: 'actions', width: '50', align: 'center' }
            ],

            meta: {
                vias: [],
                dosis: [],
                farmacias: [],
                frecuencias: [],
            },
            metaLoaded: false,
        }
    },
    computed: {
        ...mapState({
            puntosOrdenesMedicas: (state) => state.repo.maestras.puntosOrdenesMedicas,
            medicos: (state) => state.repo.maestras.medicos,
        }),
        _puntoCarga() {
            return this.puntosOrdenesMedicas.find(x => x.IdPuntoCarga == this.form.IdPuntoCarga) || {}
        },
        readonly() {
            return ['delete', 'show'].includes(this.action)
        },
    },

    methods: {
        inicializar() {
            this.modoEdicion = true; // Activa la edición
            this.mostrarBandera = true; // Muestra las banderas
            const horaActual = new Date().toLocaleTimeString(); // Obtener la hora actual
            this.horasDosis[0] = horaActual; // Guardar la hora en la estructura visual
            this.form.Detalles.forEach(item => {
                if (!item.HorasDosis) {
                    item.HorasDosis = {};
                }
                item.HorasDosis[0] = horaActual; // Guardar la hora en el array que se enviará
                item.finalizado = false; // Se asegura de que la bandera esté visible al iniciar
            });
            // Iniciar el cronómetro
            this.iniciarCronometro();
            console.log("Horas después de inicializar:", this.horasDosis);
            console.log("Horas en Detalles después de inicializar:", this.form.Detalles);
        },
        iniciarCronometro() {
            this.timer = setInterval(() => {
                this.agregarColumnaDosis(); // Duplicar la columna de dosis cada minuto
            }, 10000); // 60000 ms = 1 minuto
        },
        finalizar() {
            this.modoEdicion = false; // Desactiva la edición
            clearInterval(this.timer); // Detiene el cronómetro
            this.timer = null; // Limpia la variable del temporizador
            this.mostrarBandera = false; // Oculta todas las banderas
            const horaFin = new Date().toLocaleTimeString();
            this.horaFin = new Date().toLocaleTimeString(); // Guarda la hora de finalización
            this.form.Detalles.forEach(item => {
                item.finalizado = true; // Oculta todas las banderas
            });
        },
        toggleBandera(item) {
            item.finalizado = !item.finalizado; // Alternar el estado
            console.log("Estado de la bandera:", item.finalizado ? "Apagado" : "Encendido");
            // Forzar actualización si es necesario
            this.form.Detalles = [...this.form.Detalles];
        },
        eliminarUltimaColumnaDosis() {
            if (this.dosisColumns.length > 1) {
                const ultimaColumna = this.dosisColumns.length - 1; // Última columna
                // Eliminar la última columna de la lista
                this.dosisColumns.pop();
                // Limpiar la última columna en cada fila
                this.form.Detalles.forEach(item => {
                    if (item.DosisUnitaria) {
                        delete item.DosisUnitaria[ultimaColumna];
                    }
                    if (item.HorasDosis) {
                        delete item.HorasDosis[ultimaColumna];
                    }
                });
                console.log("Última columna eliminada:", this.form.Detalles);
            }
        },
        agregarColumnaDosis() {
            const nuevaColumna = this.dosisColumns.length; // Obtiene el índice de la nueva columna
            this.dosisColumns.push(nuevaColumna);
            this.ultimaColumnaActiva = nuevaColumna; // se agrego - Actualiza la última columna
            const horaActual = new Date().toLocaleTimeString(); // Obtener la hora actual
            this.horasDosis[nuevaColumna] = horaActual;
            this.form.Detalles.forEach(item => {
                if (!item.finalizado) { // Solo modificar si no está finalizado
                    if (!item.DosisUnitaria) {
                        item.DosisUnitaria = {};
                    }
                    if (!item.HorasDosis) {
                        item.HorasDosis = {};
                    }
                    // Solo agregar la hora si no existe en la columna nueva
                    if (!item.HorasDosis[nuevaColumna]) {
                        item.HorasDosis[nuevaColumna] = horaActual;
                    }

                    // Inicializar la dosis en la nueva columna (si es necesario)
                    if (!item.DosisUnitaria[nuevaColumna]) {
                        item.DosisUnitaria[nuevaColumna] = "";
                    }
                    item.DosisUnitaria[nuevaColumna] = "";
                }
            });

            console.log("Dosis y horas después de agregar:", this.form.Detalles);
        },
        realIndex(IdItem) {
            return this.form.Detalles.findIndex(x => x.IdItem == IdItem)
        },
        changeFrecuencia(item) {
            const frecuencia = this.meta.frecuencias.find(x => x.IdFrecuencia == item.IdFrecuencia)
            item.Observaciones = frecuencia.IdFrecuencia == 1 ? null : frecuencia.Descripcion
            // this.calcularCantidad(item)
        },
        calcularCantidad(item) {
        },

        async handleBuscar({ item, isPack }) {
            if (isPack) {
                let noAdded = [], added = []
                const pack = item

                let IdDiagnostico = null

                if (this.diagnosticos.length == 1) {
                    IdDiagnostico = this.diagnosticos[0].IdDiagnostico
                }

                if (this.diagnosticos.length > 1) {
                    const response = await this.$refs.prompt.open();
                    if (response && response.diagnostico) {
                        IdDiagnostico = response.diagnostico.IdDiagnostico
                    } else {
                        return
                    }
                }


                pack.Detalles.forEach(detalle => {
                    const foundItem = this.form.Detalles.find(x => x.IdItem == detalle.Producto.IdProducto)
                    if (foundItem) {
                        noAdded.push(detalle.Producto.Nombre)
                    } else {
                        this.addItem(
                            detalle.Producto.IdProducto,
                            detalle.Producto.Codigo + ' - ' + detalle.Producto.Nombre,
                            detalle.Producto.Precio,
                            parseInt(detalle.Cantidad),
                            IdDiagnostico
                        )
                        added.push(detalle.Producto.Nombre)
                    }
                })

                if (added.length > 0) this.$toast('info', `Items agregados: <br>- ${added.join('<br>- ')}`)

                if (noAdded.length > 0) this.$toast('warning', `Items ya existen: <br>- ${noAdded.join('<br>- ')}`)

            } else {
                const foundItem = this.form.Detalles.find(x => x.IdItem == item.IdProducto)
                if (foundItem) {
                    this.$toast('warning', `El item ${item.Nombre} ya fue agregado`, { position: 'toast-top-center' })
                } else {
                    const IdDiagnostico = this.diagnosticos.length == 1 ? this.diagnosticos[0].IdDiagnostico : null
                    this.addItem(
                        item.IdProducto,
                        item.Codigo + ' - ' + item.Nombre,
                        item.Precio,
                        1,
                        IdDiagnostico,
                        item.SaldoFarm,
                        7, // cada 24 horas
                        item.TipoProducto
                    )
                    this.$toast('info', `Item ${item.Nombre} agregado!`)

                    // this.$refs.BuscadorServMed.clearData()
                    this.$refs.BuscadorServMed.$refs.search.focus()
                }
            }
        },

        generateTicket(item) {
            const url = `/emergencia/solicitud-procedimientos/ticket?IdCuenta=${this.IdCuenta}`
            window.open(url, '_blank')
        },

        addItem(IdProducto, Nombre, Precio, Cantidad, IdDiagnostico = null, Saldo = 0, IdFrecuencia = null, TipoProducto) {
            const frecuencia = IdFrecuencia ? this.meta.frecuencias.find(x => x.IdFrecuencia == IdFrecuencia) : null;
            const dosisUnitaria = {};
            const horasDosis = {};
            // Generar dosis vacías y registrar la hora correspondiente si existe una dosis
            this.dosisColumns.forEach((col, index) => {
                dosisUnitaria[index] = ""; // Se ingresará manualmente
                horasDosis[index] = ""; // No se asigna hora hasta que haya dosis
            });

            const med = {
                IdItem: IdProducto,
                Cantidad: Cantidad,
                Precio: Precio,
                IdEstadoDetalle: 1, // Recetado
                IdDiagnostico: IdDiagnostico,
                Nombre: Nombre,
                IdDosis: 0, // deprecated
                IdVia: 0,
                Hay: Saldo > 0,
                IdFrecuencia: IdFrecuencia,
                Observaciones: frecuencia ? frecuencia.Descripcion : null,
                DosisUnitaria: dosisUnitaria,
                HorasDosis: horasDosis,
                UnidadMedida: null,
                DuracionTratamiento: null,
                TipoProducto: TipoProducto,
            };
            this.form.Detalles.push(med);
        },

        removeItem(item) {
            const index = this.form.Detalles.findIndex(x => x.IdItem == item.IdItem)
            this.form.Detalles.splice(index, 1)
        },

        openForm({ action, item, index }) {
            console.log("Datos recibidos en openForm:", item);
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.index = index

            this.form.fill(item)

            if (!this.loadedMeta) {
                this.getMeta()
            }
        },

        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.index = null
        },

        async onSubmit() {

            if (!this.form.RecetaInterna) {
                this.form.RecetaInterna = null;
            }
            if (this.action == 'delete' && !confirm("¿Desea eliminar el registro?")) { return }
            try {
                this.saving = true
                this.form.clear()
                const method = this.action == 'edit' ? 'PUT' : (this.action == 'delete' ? 'DELETE' : 'POST')
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.IdReceta}`
                const { data } = await this.form.submit(method, url)
                // return
                if (this.action == 'create') {
                    this.$toast('success', 'Solicitud Registrada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'edit') {
                    this.$toast('success', 'Solicitud Actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Solicitud Eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFormRecetas',
                }
                const { data } = await this.form.get('/common', { params })
                console.log(this.form.Detalles); // Verificar si llegan todas las dosis
                this.meta = data
                this.loadedMeta = true
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false
            }
        },
    }
}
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
    border-color: #2B81D6 !important
}

.input-invalid {
    border: solid;
    border-width: 1px !important;
    border-color: red !important
}
</style>

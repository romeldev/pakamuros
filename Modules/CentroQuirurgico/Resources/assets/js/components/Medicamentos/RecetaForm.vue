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
                            <!-- <BuscadorRecetaFarm class="ml-3"  @click:row="handleBuscar"
                                title="NUEVO" v-if="readonly == false" ref="BuscadorServMed" /> -->
                            <BuscadorRecetaFarm @receta-seleccionada="handleBuscar" />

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
                        <table class="table table-bordered table-sm" style="margin-bottom: 0px;">
                            <!-- <thead>
                                <tr class="text-center">
                                    <th>MEDICAMENTOS</th>
                                    <th width="100">VIA</th>
                                    <th v-for="(col, index) in dosisColumns" :key="'dosis-header-' + index">
                                        DOSIS {{ index + 1 }}
                                        <button v-if="index === dosisColumns.length - 1 && dosisColumns.length > 1"
                                            @click="eliminarUltimaColumnaDosis"
                                            style="margin-left: 5px; cursor: pointer; background: none; border: none; color: red;">
                                            🗑️
                                        </button>
                                    </th>
                                    <th></th>
                                </tr>
                            </thead> -->
                            <tbody>
                                <tr v-for="(receta, index) in recetas" :key="receta.idReceta">
                                    <td>{{ receta.medicamento }}</td>
                                    <td>{{ receta.via }}</td>
                                    <td v-for="(dosis, dIndex) in receta.dosis" :key="'dosis-' + dIndex">{{ dosis }}
                                    </td>
                                    <td>
                                        <button @click="eliminarItem(item ? item.IdItem : null)">Eliminar</button>

                                    </td>
                                </tr>
                            </tbody>

                            <tbody v-for="(receta, recetaIndex) in form.Detalles" :key="'receta-' + recetaIndex">
                                <!-- Encabezado de cada receta -->
                                <tr class="bg-primary text-white">
                                    <td colspan="7" class="text-center">
                                        <strong>Receta ID: {{ receta.IdReceta }}</strong> - Atención: {{
                                        receta.IdAtencion }}

                                    </td>
                                    <v-btn @click="removeItem(item)" icon small v-if="!readonly">
                                        <v-icon small>mdi-delete</v-icon>
                                    </v-btn>
                                </tr>


                                <!-- Detalles de cada receta -->
                                <tr v-for="(item, index) in receta.Detalles" :key="`med-${recetaIndex}-${index}`">
                                    <!-- <td>
                                        <select v-model="item.IdDiagnostico" :disabled="readonly">
                                            <option :value="null">Select</option>
                                            <option v-for="(x, key) in diagnosticos" :key="key"
                                                :value="x.IdDiagnostico">{{ x.Codigo }}</option>
                                        </select>
                                    </td> -->

                                    <td>{{ item.Nombre }}</td>
                                    <td>
                                        <select v-model="item.IdVia"
                                            :disabled="item.finalizado || dosisColumns.length > 1">
                                            <option :value="null">Select</option>
                                            <option v-for="(x, key) in meta.vias" :key="key" :value="x.value">{{ x.text
                                                }}</option>
                                        </select>
                                    </td>

                                    <td v-for="(col, i) in dosisColumns"
                                        :key="'dosis-' + recetaIndex + '-' + index + '-' + i">
                                        <input v-model="item.DosisUnitaria[col]"
                                            :disabled="item.finalizado || i < dosisColumns.length - 1">
                                    </td>
                                    <!-- 
                                    <td>
                                        <input type="number" v-model="item.Cantidad"
                                            :disabled="item.finalizado || i < dosisColumns.length - 1">
                                    </td> -->

                                    <td class="text-center">
                                        <v-icon @click="toggleBandera(item)" style="cursor: pointer;"
                                            :color="item.finalizado ? 'grey' : 'red'">
                                            mdi-flag
                                        </v-icon>
                                    </td>

                                    <!-- <td class="text-center">
                                        <v-btn @click="removeItem(item)" icon small v-if="!readonly">
                                            <v-icon small>mdi-delete</v-icon>
                                        </v-btn>
                                    </td> -->
                                </tr>
                                <!-- Horas para cada receta -->
                                <tr class="text-center">
                                    <td colspan="3"><strong>Horas</strong></td>
                                    <td v-for="(col, index) in dosisColumns" :key="'hora-' + recetaIndex + '-' + index">
                                        {{ horasDosis[col] || '--:--' }}
                                    </td>
                                    <td></td>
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
import BuscadorRecetaFarm from '../../../../../../../resources/js/components/common/BuscadorRecetaFarm.vue'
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
        BuscadorRecetaFarm
    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'RECETA - DETALLE',
            apiResource: '/common/receta-quirurgico',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            dosisColumns: [0], // Inicialmente solo una columna de dosis
            modoEdicion: false, // Controla el estado de los botones
            mostrarBandera: false, // Controla si las banderas deben aparecer o no
            horasDosis: {}, // Almacena las horas por cada columna de dosis
            DosisUnitaria: false,
            Dosis: false,
            mostrarBanderas: {},
            ultimaColumnaActiva: 0, // 🔹 Almacena la última columna agregada
            horaFin: null,
            recetasSeleccionadas: [],
            item: {},


            form: new Form({
                IdReceta: null,
                idRecetaGeneral: null,
                Fecha: null,
                IdEstado: 1,
                IdCuenta: null,
                IdAtencion: null,
                nombre: null,
                IdVia: null,
                Detalles: [],
            }),

            index: null,
            action: null,

            headers: [
                { text: 'NOMBRE', value: 'Nombre', },
                { text: 'DX', value: 'IdDiagnostico', width: '100', align: 'center' },
                { text: 'HAY', value: 'Hay', width: '30', align: 'center' }, //Hay haySaldo
                { text: 'VIA', value: 'IdVia', width: '130', align: 'center' },
                { text: 'DOSIS(U)', value: 'DosisUnitaria', width: '80', align: 'center' },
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
        medicamentosUnificados() {
            let mapaMedicamentos = {};

            // Recorremos todas las recetas y sus detalles
            this.form.Detalles.forEach(receta => {
                receta.Detalles.forEach(detalle => {
                    let key = detalle.Nombre; // Clave única para agrupar

                    if (!mapaMedicamentos[key]) {
                        mapaMedicamentos[key] = {
                            Nombre: detalle.Nombre,
                            IdVias: new Set(), // Almacena las vías únicas
                            IdRecetas: new Set(), // Almacena los IdReceta únicos
                            Dosis: {}, // Guarda las dosis separadas por receta
                            Cantidades: {} // Guarda las cantidades separadas
                        };
                    }
                    // Guardamos los IDs únicos de la receta y vía
                    mapaMedicamentos[key].IdRecetas.add(receta.IdReceta);
                    mapaMedicamentos[key].IdVias.add(detalle.IdVia);
                    // Agregamos las dosis separadas por IdReceta
                    mapaMedicamentos[key].Dosis[receta.IdReceta] = detalle.DosisUnitaria;
                    mapaMedicamentos[key].Cantidades[receta.IdReceta] = detalle.Cantidad;
                });
            });

            // Convertimos los Sets a arrays y devolvemos la lista de medicamentos
            return Object.values(mapaMedicamentos).map(med => ({
                ...med,
                IdRecetas: Array.from(med.IdRecetas).join(', '), // Convertimos a string separado por comas
                IdVias: Array.from(med.IdVias).join(', ') // Convertimos a string separado por comas
            }));
        }
    },

    methods: {
        agregarReceta(receta) {
            this.recetasSeleccionadas.push(receta);
        },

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
            }, 30000); // 60000 ms = 1 minuto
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
        eliminarItem(id) {
            if (!id) {
                console.error("Error: ID no definido");
                return;
            }
            console.log("Eliminando item con ID:", id);
            this.items = this.items.filter(item => item.IdItem !== id);
        },
        // eliminarUltimaColumnaDosis() {
        //     if (this.dosisColumns.length > 1) {
        //         const ultimaColumna = this.dosisColumns.length - 1; // Última columna
        //         // Eliminar la última columna de la lista
        //         this.dosisColumns.pop();
        //         // Limpiar la última columna en cada fila
        //         this.form.Detalles.forEach(item => {
        //             if (item.DosisUnitaria) {
        //                 delete item.DosisUnitaria[ultimaColumna];
        //             }
        //             if (item.HorasDosis) {
        //                 delete item.HorasDosis[ultimaColumna];
        //             }
        //         });
        //         console.log("Última columna eliminada:", this.form.Detalles);
        //     }
        // },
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
        // handleBuscar(item) {
        //     if (!this.form.Detalles) {
        //         this.form.Detalles = [];
        //     }
        //     this.form.Detalles.push(item); // Agregar receta seleccionada
        // },
        handleBuscar(item) {
            console.log("📥 Medicamento seleccionado:", item);

            if (!item || !item.idReceta || !item.Nombre) {
                console.warn(" Medicamento inválido:", item);
                return;
            }

            // Verificar que IdVia realmente tiene un valor antes de asignarlo
            const idViaAsignado = item.IdVia ?? null;
            console.log(" ID VIA ASIGNADO:", idViaAsignado);

            // Buscar si ya existe la receta en form.Detalles
            let receta = this.form.Detalles.find(r => r.IdReceta === item.idReceta);

            if (!receta) {
                // Si la receta no existe, la creamos
                receta = {
                    IdReceta: item.idReceta,
                    IdAtencion: item.idCuentaAtencion,
                    Detalles: []
                };
                this.form.Detalles.push(receta);
            }

            // Verificar si el medicamento ya está en la receta
            let existeMedicamento = receta.Detalles.some(detalle => detalle.Nombre === item.Nombre);

            if (existeMedicamento) {
                console.warn(" Este medicamento ya está en la receta y no se agregará.");

                return;  // Evita agregar el duplicado
            }

            // Agregar el medicamento con su IDVia correcto
            receta.Detalles.push({
                IdAtencion: item.idCuentaAtencion,
                IdReceta: item.idReceta,
                Nombre: item.Nombre,
                IdVia: idViaAsignado,  // Se asigna correctamente
                DosisUnitaria: {},
                Cantidad: 1,
                finalizado: false
            });

            // Forzar reactividad en Vue
            this.$set(this.form, "Detalles", [...this.form.Detalles]);

            console.log(" Receta después de agregar:", JSON.stringify(this.form.Detalles, null, 2));
        },

        generateTicket(item) {
            const url = `/emergencia/solicitud-procedimientos/ticket?IdCuenta=${this.IdCuenta}`
            window.open(url, '_blank')
        },

        addItem(idReceta, Nombre) {
            const dosisUnitaria = {};
            const horasDosis = {};
            // Generar dosis vacías y registrar la hora correspondiente si existe una dosis
            this.dosisColumns.forEach((col, index) => {
                dosisUnitaria[index] = ""; // Se ingresará manualmente
                horasDosis[index] = ""; // No se asigna hora hasta que haya dosis
            });

            const med = {
                IdItem: idReceta,
                Cantidad: Cantidad,
                Nombre: Nombre,
                IdDosis: 0, // deprecated
                IdVia: 0,
                DosisUnitaria: dosisUnitaria,
                HorasDosis: horasDosis,

            };
            this.form.Detalles.push(med);
        },

        removeItem(item) {
            const index = this.form.Detalles.findIndex(x => x.IdItem == item.IdItem)
            this.form.Detalles.splice(index, 1)
        },

        openForm({ action, item, index }) {
            console.log(" Datos recibidos en openForm:", item);

            this.form.clear();
            this.form.reset();

            this.dialog = true;
            this.action = action;
            this.index = index;


            if(action=="create"){
                // Si item tiene un array `data`, asignamos todas las recetas a Detalles
                this.form.fill({
                    ...item,
                    Detalles: Array.isArray(item.data) ? item.data : [], // Asignamos todas las recetas
                });
            }else{
                this.form.fill({
                    ...item,
                    Detalles: Array.isArray(item.CabecerasReceta) ? item.CabecerasReceta : [], // Asignamos todas las recetas
                });  
            }
            console.log(" Datos después de asignar a this.form:", this.form);

            if (!this.loadedMeta) {
                this.getMeta();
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
                const url = method == 'POST' ? `${this.apiResource}` : `${this.apiResource}/${this.form.idRecetaGeneral}`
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

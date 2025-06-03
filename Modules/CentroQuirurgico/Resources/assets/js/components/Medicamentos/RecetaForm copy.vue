<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
        <v-card :loading="loading">
            <v-card-title>
                <div class="d-flex align-center">
                    <v-icon left v-if="icon">{{ icon }}</v-icon>
                    <span>{{ title }}</span>

                    <!-- Separación mediante clase personalizada -->
                    <div class="ml-4">
                        <BuscadorRecetaFarm @receta-seleccionada="handleBuscar" />
                    </div>

                    <v-spacer></v-spacer>
                </div>
                <v-spacer></v-spacer>

                <v-btn icon class="elevation-2"
                    style=" border-radius: 50%; border: 2px solid #1976D2;  background-color: white; color: black; "
                    @click="minimizarModal()" v-if="action == 'create'">
                    <v-icon>mdi-minus</v-icon>
                </v-btn>
                <!-- <p>Minimizado: {{ isMinimizado }}</p> -->
                <v-btn icon @click="closeForm()" v-if="action == 'show'">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pa-0">
                <template v-if="action == 'create'">
                    <v-row class="ma-0">
                        <v-col cols="12">
                            <!-- <div class="d-flex justify-end mb-3">
                                <v-chip class="ml-3" color="orange" text-color="white" v-if="horasDosis[0]">
                                    Hora Inicio: {{ horasDosis[0] }}
                                </v-chip>
                                <v-chip class="ml-3" color="red" text-color="white" v-if="horaFin">
                                    Hora Fin: {{ horaFin }}
                                </v-chip>
                                <v-btn small color="success" class="ml-3" v-if="!modoEdicion" title="Inicializar"
                                    @click="inicializar">
                                    <v-icon>mdi-play</v-icon>Inicializar
                                </v-btn>
                                <v-snackbar v-model="alertaActiva" color="warning" top>
                                    {{ mensajeAlerta }}
                                </v-snackbar>
                                <v-btn small color="error" class="ml-3" v-if="modoEdicion" title="Finalizar"
                                    @click="finalizar">
                                    <v-icon>mdi-stop</v-icon>Finalizar
                                </v-btn>
                            </div> -->

                            <!-- <div class="d-flex justify-end mb-3">
                                <v-btn small color="success" class="ml-3" icon v-if="modoEdicion"
                                    title="Agregar columna de Dosis" @click="agregarColumnaDosis">
                                    <v-icon>mdi-plus</v-icon>
                                </v-btn>
                            </div> -->
                            <table class="table table-bordered table-sm" style="margin-bottom: 0px;">
                                <thead>
                                    <tr>
                                        <td :colspan="2 + dosisColumns.length + 1" class="text-right pr-4">
                                            <v-chip class="ml-3" color="orange" text-color="white" v-if="horasDosis[0]">
                                                Hora Inicio: {{ horasDosis[0] }}
                                            </v-chip>
                                            <v-chip class="ml-3" color="red" text-color="white" v-if="horaFin">
                                                Hora Fin: {{ horaFin }}
                                            </v-chip>

                                            <v-btn small color="success" class="ml-3" v-if="!modoEdicion"
                                                title="Inicializar" @click="inicializar">
                                                <v-icon>mdi-play</v-icon>Inicializar
                                            </v-btn>

                                            <v-btn small color="error" class="ml-3" v-if="modoEdicion" title="Finalizar"
                                                @click="finalizar">
                                                <v-icon>mdi-stop</v-icon>Finalizar
                                            </v-btn>
                                        </td>
                                    </tr>
                                    <tr class="text-center">
                                        <th>MEDICAMENTOS</th>
                                        <th width="100">VIA</th>
                                        <!-- <th v-for="(col, index) in dosisColumns" :key="'dosis-header-' + index">
                                            DOSIS {{ index + 1 }}
                                            <button v-if="index === dosisColumns.length - 1 && dosisColumns.length > 1"
                                                @click="eliminarUltimaColumnaDosis"
                                                style="margin-left: 5px; cursor: pointer; background: none; border: none; color: red;">
                                                🗑️
                                            </button>
                                        </th> -->
                                        <th v-for="(col, index) in dosisColumns" :key="'dosis-header-' + index">
                                            DOSIS {{ index + 1 }}

                                            <!-- Botón para eliminar la última columna -->
                                            <button v-if="index === dosisColumns.length - 1 && dosisColumns.length > 1"
                                                @click="eliminarUltimaColumnaDosis"
                                                style="margin-left: 5px; cursor: pointer; background: none; border: none; color: red;">
                                                🗑️
                                            </button>

                                            <!-- Botón para agregar una nueva columna de dosis -->
                                            <v-btn v-if="index === dosisColumns.length - 1 && modoEdicion" small icon
                                                color="success" @click="agregarColumnaDosis"
                                                title="Agregar columna de Dosis" class="ml-1">
                                                <v-icon>mdi-plus</v-icon>
                                            </v-btn>
                                        </th>
                                        <th></th>
                                    </tr>
                                </thead>
                                <tbody v-for="(receta, recetaIndex) in form.Detalles" :key="'receta-' + recetaIndex">
                                    <!-- Encabezado de cada receta -->
                                    <tr class="bg-primary text-white">
                                        <td :colspan="2 + dosisColumns.length + 1" class="text-center">
                                            <strong>Receta ID: {{ receta.IdReceta }}</strong> - Atención: {{
                                                receta.IdAtencion }}

                                            <v-btn @click="removeReceta(receta.IdReceta)" icon small v-if="!readonly"
                                                class="ml-2">
                                                <v-icon small>mdi-delete</v-icon>
                                            </v-btn>
                                        </td>
                                    </tr>
                                    <!-- Detalles de cada receta -->
                                    <tr v-for="(item, index) in receta.Detalles" :key="`med-${recetaIndex}-${index}`">
                                        <td>{{ item.Nombre }}</td>
                                        <td>{{ item.Via }}</td>

                                        <td v-for="(col, i) in dosisColumns"
                                            :key="'dosis-' + recetaIndex + '-' + index + '-' + i">
                                            <input v-model="item.DosisUnitariaAnestesiologo[i]"
                                                :disabled="item.finalizado || i < dosisColumns.length - 1">
                                        </td>

                                        <td class="text-center">
                                            <v-icon @click="toggleBandera(item)" style="cursor: pointer;"
                                                :color="item.finalizado ? 'grey' : 'green'">
                                                mdi-flag
                                            </v-icon>
                                        </td>
                                    </tr>
                                    <!-- Horas para cada receta -->
                                    <tr class="text-center">
                                        <td colspan="2"><strong>Horas</strong></td>
                                        <td v-for="(col, index) in dosisColumns"
                                            :key="'hora-' + recetaIndex + '-' + index">
                                            <input type="time" v-model="horasDosis[col]" class="form-control"
                                                style="width: 100px;" />
                                        </td>
                                        <td></td>
                                    </tr>
                                </tbody>
                            </table>
                            <error-message :message="form.errors.get('Detalles')" class="ml-3"></error-message>
                        </v-col>
                    </v-row>
                </template>
                <template v-else>
                    <v-row class="ma-0">

                        <v-col cols="12" v-if="recetaData">

                            <table class="table table-bordered table-sm" style="margin-bottom: 0px;">
                                <thead>
                                    <tr class="text-center">
                                        <th>MEDICAMENTOS</th>
                                        <th width="100">VIA</th>

                                        <th v-for="(dosis, index) in recetaData.Detalles[0]?.DetalleCabMed[0]?.DetalleDosis || []"
                                            :key="'header-dosis-' + index">
                                            DOSIS {{ index + 1 }}
                                        </th>
                                    </tr>
                                </thead>
                                <tbody v-for="detalle in recetaData.Detalles" :key="detalle.id">
                                    <!-- Encabezado de cada receta -->
                                    <tr class="bg-primary text-white">
                                        <td :colspan="2 + (detalle.DetalleCabMed.length && detalle.DetalleCabMed[0].DetalleDosis ? detalle.DetalleCabMed[0].DetalleDosis.length : 0)"
                                            class="text-center">
                                            <strong>Receta ID: {{ detalle.IdReceta }}</strong> - Atención: {{
                                                detalle.IdReceta }}
                                        </td>
                                    </tr>
                                    <!-- Detalles de cada receta -->
                                    <tr v-for="cabMed in detalle.DetalleCabMed" :key="cabMed.id">
                                        <td>{{ cabMed.NombreMed }}</td>
                                        <td>{{ cabMed.Via }}</td>
                                        <!-- Mostrar dosis dinámicamente -->
                                        <td v-for="(dosis, index) in cabMed.DetalleDosis" :key="index">
                                            {{ dosis.Dosis }}
                                        </td>
                                    </tr>
                                    <!-- Horas -->
                                    <tr class="text-center"
                                        v-if="detalle.DetalleCabMed.length && detalle.DetalleCabMed[0].DetalleDosis">
                                        <td colspan="2"><strong>Horas</strong></td>
                                        <td v-for="(dosis, index) in detalle.DetalleCabMed[0].DetalleDosis"
                                            :key="'hora-' + index">
                                            {{ dosis.HoraRegistro ? dosis.HoraRegistro.slice(0, 8) : '' }}
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </v-col>
                    </v-row>
                </template>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <!--  -->
                <v-btn color="primary" @click="onSubmit()" :loading="saving" :disabled="modoEdicion"
                    v-if="action == 'create'">Crear</v-btn>
                <v-btn color="success" @click="onSubmit()" :loading="saving" v-if="action == 'edit'">Modificar</v-btn>
                <v-btn color="error" @click="onSubmit()" :loading="saving" v-if="action == 'delete'">Eliminar</v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'

//import SelectorPaqueteFarmacia from '@moduleCommon/components/Common/SelectorPaqueteFarmacia.vue'
// import BuscadorRecetaFarm from '../../../../../../../resources/js/components/common/BuscadorRecetaFarm.vue'
import BuscadorRecetaFarm from './BuscadorRecetaFarm.vue'
export default {
    props: {
        atencion: { type: Object, default: () => { } },
        diagnosticos: { type: Array, default: () => [] },
        IdFarmacia: { type: Number },
        IdServicio: { type: Number },
        enablePrescriptor: { type: Boolean, default: false },
        isMinimizado: Boolean,

    },

    components: {
        // SelectorPaqueteFarmacia,
        BuscadorRecetaFarm

    },

    data() {
        return {
            icon: 'mdi-pill',
            title: 'RECETA - DETALLE',
            // apiResource: '/common/receta-quirurgico',
            apiResource: '/cqx/receta-quirurgico',
            dialog: false,
            saving: false,
            loading: false,
            loadingMeta: false,
            dosisColumns: [0], // Inicialmente solo una columna de dosis
            modoEdicion: false, // Controla el estado de los botones
            mostrarBandera: false, // Controla si las banderas deben aparecer o no
            horasDosis: {}, // Almacena las horas por cada columna de dosis
            DosisUnitariaAnestesiologo: [],
            Dosis: false,
            mostrarBanderas: {},
            ultimaColumnaActiva: 0, // 🔹 Almacena la última columna agregada
            horaFin: null,
            recetasSeleccionadas: [],
            recetaData: null, // <---- AGREGAR ESTO
            horacero: '',
            formMinimizado: false,
            alertaActiva: false,
            mensajeAlerta: '',

            form: new Form({
                IdReceta: null,
                idRecetaGeneral: null,
                Fecha: null,
                IdEstado: 1,
                IdCuenta: null,
                IdAtencion: null,
                nombre: null,
                IdVia: null,
                Detalles: {
                    DosisUnitariaAnestesiologo: [], // Asegurar que sea un array
                },
            }),


            index: null,
            action: null,

            headers: [
                { text: 'NOMBRE', value: 'Nombre', },
                { text: 'DX', value: 'IdDiagnostico', width: '100', align: 'center' },
                { text: 'HAY', value: 'Hay', width: '30', align: 'center' }, //Hay haySaldo
                { text: 'VIA', value: 'IdVia', width: '130', align: 'center' },
                { text: 'DOSIS(U)', value: 'DosisUnitariaAnestesiologo', width: '80', align: 'center' },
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

        async fetchRecetaData(item) {
            try {
                this.recetaData = null;
                const response = await axios.get(`/cqx/receta-quirurgico/${item.IdRecetaGeneral}`);
                if (!response.data || !response.data.data) {
                    console.error("Error: La API no devolvió datos válidos.");
                    return;
                }
                this.recetaData = response.data.data;
            } catch (error) {
                console.error("Error obteniendo la receta:", error.response?.data || error);
            }
        },

        agregarReceta(receta) {
            this.recetasSeleccionadas.push(receta);
        },

        inicializar() {
            // if (!this.horasDosis[0]) {
            //     this.mensajeAlerta = 'Debe seleccionar la hora de la primera dosis antes de inicializar.';
            //     this.alertaActiva = true;
            //     return;
            // }
            this.modoEdicion = true; // Desactiva la edición
            this.mostrarBandera = true; // Muestra las banderas
            // const horaActual = new Date().toLocaleTimeString(); // Obtener la hora actual
            const now = new Date();
            const horaActual = now.toTimeString().slice(0, 5); // 'HH:mm'
            this.horasDosis[0] = horaActual; // Guardar la hora en la estructura visual
            this.form.Detalles.forEach(item => {
                if (!item.HorasDosis) {
                    item.HorasDosis = {};
                }
                item.HorasDosis[0] = horaActual; // Guardar la hora en el array que se enviará
                this.horacero = item.HorasDosis[0];
                item.finalizado = false; // Se asegura de que la bandera esté visible al iniciar
            });

            this.iniciarCronometro();
        },
        iniciarCronometro() {
            this.timer = setInterval(() => {
                this.agregarColumnaDosis();
                // }, 60000); //  15 minuto
            }, 900000); //  15 minuto
        },
        finalizar() {
            Swal.fire({
                icon: 'warning',
                title: '¿Está seguro?',
                text: '¿Desea finalizar el monitoreo?',
                showCancelButton: true,
                confirmButtonText: 'Sí, finalizar',
                cancelButtonText: 'Cancelar'
            }).then((result) => {
                if (result.isConfirmed) {
                    this.modoEdicion = false; // Desactiva la edición
                    clearInterval(this.timer); // Detiene el cronómetro
                    this.timer = null; // Limpia la variable del temporizador
                    this.mostrarBandera = false; // Oculta todas las banderas
                    const horaFin = new Date().toLocaleTimeString();
                    this.horaFin = horaFin; // Guarda la hora de finalización
                    this.form.Detalles.forEach(item => {
                        item.finalizado = true;
                    });
                    // Opcional: mostrar un mensaje de éxito
                    this.mensajeAlerta = 'El monitoreo se ha finalizado correctamente.';
                    this.alertaActiva = true;
                }
            });
        },

        toggleBandera(item) {
            item.finalizado = !item.finalizado; // Alternar el estado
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
                    if (item.DosisUnitariaAnestesiologo) {
                        delete item.DosisUnitariaAnestesiologo[ultimaColumna];
                    }
                    if (item.HorasDosis) {
                        delete item.HorasDosis[ultimaColumna];
                    }
                });
            }
        },
        agregarColumnaDosis() {
            const nuevaColumna = this.dosisColumns.length; // Índice de la nueva columna
            this.dosisColumns.push(nuevaColumna);
            this.ultimaColumnaActiva = nuevaColumna;
            // const horaActual = new Date().toLocaleTimeString();
            const now = new Date();
            const horaActual = now.toTimeString().slice(0, 5); // 'HH:mm'
            this.$set(this.horasDosis, nuevaColumna, horaActual);
            this.form.Detalles.forEach((receta, recetaIndex) => {
                receta.Detalles.forEach((item, itemIndex) => {
                    if (!item.finalizado) {
                        // Asegurar que `DosisUnitariaAnestesiologo` es un array y que tenga espacio suficiente
                        if (!Array.isArray(item.DosisUnitariaAnestesiologo)) {
                            this.$set(item, "DosisUnitariaAnestesiologo", []);
                        }
                        //Expandir `DosisUnitariaAnestesiologo` para que tenga la misma longitud que `dosisColumns`
                        while (item.DosisUnitariaAnestesiologo.length < this.dosisColumns.length) {
                            item.DosisUnitariaAnestesiologo.push(""); // Rellenar con valores vacíos si es necesario
                        }
                        // Asegurar que `HorasDosis` es un objeto
                        if (!item.HorasDosis || typeof item.HorasDosis !== "object") {
                            this.$set(item, "HorasDosis", {});
                        }
                        item.HorasDosis[0] = this.horacero;
                        // Obtener la última columna existente
                        const ultimaColumna = this.dosisColumns.length - 2;
                        let ultimaDosis = item.DosisUnitariaAnestesiologo[ultimaColumna] !== undefined
                            ? item.DosisUnitariaAnestesiologo[ultimaColumna]
                            : "";
                        // Asignar el nuevo valor
                        this.$set(item.DosisUnitariaAnestesiologo, nuevaColumna, ultimaDosis);
                        this.$set(item.HorasDosis, nuevaColumna, horaActual);
                    }
                });
            });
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
        //     //   console.log("📥 Medicamento seleccionado:", item);

        //     if (!item || !item.idReceta || !item.Nombre) {
        //         console.warn(" Medicamento inválido:", item);
        //         return;
        //     }
        //     // Verificar que IdVia realmente tiene un valor antes de asignarlo
        //     const idViaAsignado = item.IdVia ?? null;
        //     //  console.log(" ID VIA ASIGNADO:", idViaAsignado);
        //     // Buscar si ya existe la receta en form.Detalles
        //     let receta = this.form.Detalles.find(r => r.IdReceta === item.idReceta);
        //     if (!receta) {
        //         // Si la receta no existe, la creamos
        //         receta = {
        //             IdReceta: item.idReceta,
        //             IdAtencion: item.idCuentaAtencion,
        //             Detalles: []
        //         };
        //         this.form.Detalles.push(receta);
        //     }
        //     // Verificar si el medicamento ya está en la receta
        //     let existeMedicamento = receta.Detalles.some(detalle => detalle.Nombre === item.Nombre);
        //     if (existeMedicamento) {
        //         console.warn(" Este medicamento ya está en la receta y no se agregará.");
        //         return;  // Evita agregar el duplicado
        //     }
        //     console.log('itemmmmmmm',item)
        //     // Agregar el medicamento con su IDVia correcto
        //     receta.Detalles.push({
        //         // IdItem: item.IdItem || null,
        //         IdItem: item.IdItem,
        //         IdAtencion: item.idCuentaAtencion,
        //         IdReceta: item.idReceta,
        //         Nombre: item.Nombre,
        //         Via: item.Via,
        //         DosisUnitaria: item.DosisUnitaria,
        //         IdVia: idViaAsignado,  // Se asigna correctamente
        //         DosisUnitariaAnestesiologo: [item.DosisUnitaria || ''],
        //         Cantidad: 1,
        //         finalizado: false
        //     });
        //     // Forzar reactividad en Vue
        //     this.$set(this.form, "Detalles", [...this.form.Detalles]);
        // },
        handleBuscar(item) {
            if (!item || !item.idReceta || !item.Nombre) {
                console.warn("Medicamento inválido:", item);
                return;
            }

            const idViaAsignado = item.IdVia ?? null;

            // Buscar si ya existe la receta en form.Detalles
            let receta = this.form.Detalles.find(r => r.IdReceta === item.idReceta);
            if (!receta) {
                receta = {
                    IdReceta: item.idReceta,
                    IdAtencion: item.idCuentaAtencion,
                    Detalles: []
                };
                this.form.Detalles.push(receta);
            }

            // Evitar duplicados
            let existeMedicamento = receta.Detalles.some(detalle => detalle.Nombre === item.Nombre);
            if (existeMedicamento) {
                console.warn("Este medicamento ya está en la receta.");
                return;
            }

            // Crear arrays de dosis y horas vacías, según la cantidad de columnas - 1
            const columnas = this.dosisColumns.length;
            const dosis = Array(columnas - 1).fill('');
            const horas = Array(columnas - 1).fill('');

            // Agrega la dosis y hora solo en la última columna
            dosis.push(item.DosisUnitaria || '');
            horas.push(new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' }));

            // Crear la nueva entrada de medicamento
            let nuevaEntrada = {
                IdItem: item.IdItem,
                IdAtencion: item.idCuentaAtencion,
                IdReceta: item.idReceta,
                Nombre: item.Nombre,
                Via: item.Via,
                DosisUnitaria: item.DosisUnitaria,
                IdVia: idViaAsignado,
                DosisUnitariaAnestesiologo: dosis,
                HorasDosis: horas, // horas solo en la última posición
                Cantidad: 1,
                finalizado: false
            };

            receta.Detalles.push(nuevaEntrada);
            this.$set(this.form, "Detalles", [...this.form.Detalles]);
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
                DosisUnitariaAnestesiologo: dosisUnitaria,
                HorasDosis: horasDosis,

            };
            this.form.Detalles.push(med);
        },
        removeReceta(idReceta) {
            // Filtra las recetas para eliminar solo la seleccionada
            this.form.Detalles = this.form.Detalles.filter(receta => receta.IdReceta !== idReceta);
        },
        async openForm({ action, item, index }) {
            console.log("validador", this.formMinimizado)
            this.dialog = true;
            this.action = action;
            this.index = index;
            if (this.action == "show") {
                this.formMinimizado = false
            }
            if (!this.formMinimizado) {
                this.form.clear();
                this.form.reset();
                //Restablecer valores iniciale
                this.modoEdicion = false
                this.mostrarBandera = false
                this.horasDosis = {}
                this.horaFin = null
                this.dosisColumns = [0]
                this.recetasSeleccionadas = [];
                this.form = new Form({
                    IdReceta: null,
                    idRecetaGeneral: null,
                    Fecha: null,
                    IdEstado: 1,
                    IdCuenta: null,
                    IdAtencion: null,
                    IdEstancia: null,
                    nombre: null,
                    IdVia: null,
                    Detalles: {
                        DosisUnitariaAnestesiologo: [], // Asegurar que sea un array
                    },
                }),
                    console.log("Formulario reiniciado:", this.form);
                if (action == "create") {
                    const recetas = Array.isArray(item.data) ? item.data : [];

                    recetas.forEach(receta => {
                        receta.Detalles.forEach(detalle => {
                            if (!Array.isArray(detalle.DosisUnitariaAnestesiologo)) {
                                this.$set(detalle, "DosisUnitariaAnestesiologo", []);
                            }
                            // Si no hay nada en la posición 0, usa el valor DosisUnitaria
                            if (!detalle.DosisUnitariaAnestesiologo[0]) {
                                detalle.DosisUnitariaAnestesiologo[0] = detalle.DosisUnitaria || "";
                            }
                        });
                    });

                    this.form.fill({
                        ...item,
                        Detalles: recetas,
                    });

                }
                else {
                    this.form.fill({
                        ...item,
                        Detalles: Array.isArray(item.Detalles) ? item : [], // Asignamos todas las recetas
                    });
                    this.fetchRecetaData({ IdRecetaGeneral: item.IdRecetaGeneral })
                }
            }
        },

        minimizarModal() {
            this.dialog = false
            this.formMinimizado = true;
            this.$emit('update:isMinimizado', true); // ← aquí se actualiza en el padre
        },
        closeForm() {
            this.form.clear()
            this.form.reset()
            this.dialog = false
            this.action = null
            this.index = null
            this.formMinimizado = false; // <- se cierra definitivamente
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
                    this.mostrarGraficaSV()
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                    this.$emit('update:isMinimizado', false)

                } else if (this.action == 'edit') {
                    this.$toast('success', 'Solicitud Actualizada!')
                    this.$emit('submited', { action: this.action, item: data.data, index: this.index })
                } else if (this.action == 'delete') {
                    this.$toast('info', 'Solicitud Eliminada!')
                    this.$emit('submited', { action: this.action, item: this.form.data(), index: this.index })
                }
                this.formMinimizado = 0
                this.closeForm()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },
        mostrarGraficaSV() {
            let IdAtencion = this.form.IdAtencion
            let IdEstancia = this.form.IdEstancia
            const timestamp = new Date().getTime(); // Genera un valor único
            const url = `/cqx/grafica-sv?IdAtencion=${IdAtencion}&IdEstancia=${IdEstancia}&_=${timestamp}`
            window.open(url, '_blank')
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaFormRecetas',
                }
                const { data } = await this.form.get('/common', { params })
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

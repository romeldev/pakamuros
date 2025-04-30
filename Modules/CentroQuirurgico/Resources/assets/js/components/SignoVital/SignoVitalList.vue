<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}

            <!-- <v-btn @click="$refs.SignosVitalesGrafica.open()" x-small class="ml-3" color="warning" text>
                <v-icon left>mdi-chart-line</v-icon> Grafica
            </v-btn> -->
            <v-spacer></v-spacer>
            <!-- <v-btn small icon color="success" class="ml-1" @click="iniciarDuplicacion" v-if="!duplicacionActiva">
                <v-icon>mdi-play</v-icon>
            </v-btn> -->
            <v-btn small icon color="success" class="ml-1" @click="iniciarDuplicacion"
                v-if="mostrarDuplicacion && !duplicacionActiva">
                <v-icon>mdi-play</v-icon>
            </v-btn>
            <!-- <v-btn small icon color="error" class="ml-1" @click="finalizarDuplicacion" v-else>
                <v-icon>mdi-stop</v-icon>
            </v-btn> -->

            <v-btn small icon color="error" class="ml-1" @click="finalizarDuplicacion"
                v-if="mostrarDuplicacion && duplicacionActiva">
                <v-icon>mdi-stop</v-icon>
            </v-btn>

            <!-- Cronómetro -->
            <!-- <v-chip v-if="duplicacionActiva" class="ml-2" color="primary">
                <v-icon left>mdi-timer</v-icon>
                {{ tiempoTranscurrido }}
            </v-chip> -->

            <v-chip v-if="mostrarDuplicacion && duplicacionActiva" class="ml-2" color="primary">
                <v-icon left>mdi-timer</v-icon>
                {{ tiempoTranscurrido }}
            </v-chip>
            <!-- <Grafica ref="Grafica" :IdAtencion="IdAtencion" :Atencion="Atencion" /> -->
             
            <!-- <v-btn rounded class="ml-3" x-small color="primary" @click="clickCrud('create')">
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn> -->
            <v-btn rounded class="ml-3" x-small color="primary" @click="activarDuplicacionYCrear">
                <v-icon small left>mdi-plus</v-icon> Nuevo
            </v-btn>
        </v-card-subtitle>
        <v-card-text class="pa-0">
            <v-data-table dense :headers="headers" :items="_sortedItems" disable-filtering disable-sort
                :loading="loading">
                <!-- <template v-slot:[`item.Fecha`]="{ item }">
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm A') }}
                </template> -->
                <template v-slot:[`item.Fecha`]="{ item }">
                    {{ item.Fecha | moment('YYYY-MM-DD HH:mm:ss') }}
                </template>
                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list dense>
                            <v-list-item @click="clickCrud('show', item, index)">
                                <v-list-item-icon>
                                    <v-icon>mdi-eye</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index)" v-if="!readMode"
                                :disabled="item.IdUsuario != $user().IdEmpleado">
                                <v-list-item-icon>
                                    <v-icon>mdi-pencil</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index)" v-if="!readMode"
                                :disabled="item.IdUsuario != $user().IdEmpleado">
                                <v-list-item-icon>
                                    <v-icon color="error">mdi-delete</v-icon>
                                </v-list-item-icon>
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>

        <SignosVitalesGrafica ref="SignosVitalesGrafica" :IdAtencion="IdAtencion" />
    </v-card>
</template>

<script>
//import SignosVitalesGrafica from './SignosVitalesGrafica.vue'
import SignosVitalesGrafica from './SignosVitalesGrafica.vue'
import Grafica from './Grafica.vue'
import { mapState } from 'vuex'
export default {
    props: {
        atencion: { type: Object, default: () => { } },
        IdAtencion: { type: Number },
        Atencion: { type: Object },
        readMode: { type: Boolean, default: false },
    },

    components: {
        SignosVitalesGrafica,
        Grafica
    },

    data() {
        return {
            icon: '',
            title: 'HISOTRIAL DE MONITOREO',
            loading: false,
            apiResource: '/cqx/signos-vitales',
            estanciasX: [],
            horaInicio: null,
            horaEjecucion: null,
            mostrarDuplicacion: false, // NUEVO


            headers: [
                { text: 'ID', value: 'IdSignoVital' },
                { text: 'F.Registro', value: 'Fecha' },
                //{ text: 'F.Registro', value: 'FechaCreacion' },
                { text: 'Temp', value: 'Temp' },
                { text: 'Presion', value: 'Presion' },
                { text: 'Pulso', value: 'Pulso' },
                { text: 'Fc', value: 'Fc' },
                { text: 'Fr', value: 'Fr' },
                { text: 'Sato2', value: 'Sato2' },
                { text: 'Peso', value: 'Peso' },
                { text: 'Talla', value: 'Talla' },
                //{ text: 'Pab', value: 'Pab' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Usuario', value: 'Usuario' },
                { text: 'EKG', value: 'Ekg' },
                { text: 'T. Respiración', value: 'IdTipoRespiracion' }, //ESPONT, ASIST, CONTR
                // { text: 'PAM', value: 'Pam' },//(PRESIOON SISTOLICA + 2(P.D)/3)
                // { text: 'CO2', value: 'Co2' },
                // { text: 'PVC', value: 'Pvc' },
                // { text: 'BISS', value: 'Biss' },

                // { text: 'Evolucion', value: 'IdEvolucion' },
                { text: '', value: 'actions' },
            ],

            items: [],
            itemsLoaded: false,
            duplicacionActiva: false, // Controlar si la duplicación está activa
            intervalo: null, // Almacenar el intervalo de duplicación
            tiempoInicio: null, // Almacenar el tiempo de inicio
            tiempoTranscurrido: '00:00:00', // Mostrar el tiempo transcurrido
            intervaloReloj: null, // Almacenar el intervalo del cronómetro

            form: new Form({

            })
        }
    },

    mounted() {
        this.getData()
        // this.$nextTick(() => {
        //     this.$refs.SignosVitalesGrafica.open()
        // })
    },
    computed: {
        ...mapState({
            //  atencion: (state) => state.cqx.atencion.data,
            //  atencion: (state) => state.cqx.atencion.atencion,
            estancia: (state) => state.cqx.atencion.atencion?.EstanciaActual || {},
            estancias: (state) => state.cqx.atencion.atencion.Estancias,
            emerHosp: (state) => state.cqx.atencion.atencion.EmerHosp,
        }),

        _sortedItems() {
            return this.items.slice().sort((a, b) => new Date(b.Fecha) - new Date(a.Fecha));
        },
        tieneAlta() {
            // return this.Atencion.TieneAlta
            return this.Atencion?.TieneAlta ?? false;

        },
        _estancias() {
            if (this.emerHosp) {
                this.estanciasX = this.estanciasX || []; // Si es undefined, lo inicializa como un array vacío
                this.estanciasX.sort((a, b) => b.IdEstancia - a.IdEstancia || b.Secuencia - a.Secuencia);
            }
            return (this.estanciasX || []).filter(estancia => estancia.TieneSignos > 0);
        },

    },

    methods: {
        activarDuplicacionYCrear() {
            this.mostrarDuplicacion = true;
            this.clickCrud('create'); // esto mantiene tu lógica original
        },

        async iniciarDuplicacion() {
            try {
                //this.duplicacionActiva = true;
                const { data } = await axios.post(`/cqx/iniciar-duplicacion`);
                this.duplicacionActiva = true;
                this.tiempoInicio = new Date(); // Guardar el tiempo de inicio
                this.iniciarContador();
                this.iniciarCronometro();
                this.$toast('success', data.message);  // Aquí asumo que `data.message` es el mensaje de éxito
                this.getData();
            } catch (error) {
                this.$toast('error', error.response?.data?.message || "Error al iniciar duplicación");
                // Evitar que se muestren los controles si no hay datos que duplicar
                this.duplicacionActiva = false;
                this.mostrarDuplicacion = false; // <- ocultar los botones y cronómetro
            }
        },
        async finalizarDuplicacion() {
            try {
                this.duplicacionActiva = false;

                const { data } = await axios.post(`/cqx/detener-duplicacion`);
                this.duplicacionActiva = false;
                clearInterval(this.intervalo); // Detener el intervalo de duplicación
                clearInterval(this.intervaloReloj); // Detener el cronómetro
                this.tiempoTranscurrido = '00:00:00'; // Reiniciar el cronómetro
                this.$toast('success', data.message);  // Aquí asumo que `data.message` es el mensaje de éxito
                this.getData();
            } catch (error) {
                this.$toast('error', error.response?.data?.message || "Error al iniciar duplicación");
            }
        },
        iniciarContador() {
            this.intervalo = setInterval(async () => {
                try {
                    const { data } = await axios.post(`/cqx/ejecutar-duplicacion`);
                    if (data) {
                        this.items.unshift(data); // Agregar el nuevo registro al inicio de la lista
                    }
                } catch (error) {
                    this.$toast('error', error.message);
                }
            }, 60000); //
            // }, 900000); //
        },
        iniciarCronometro() {
            this.intervaloReloj = setInterval(() => {
                const ahora = new Date();
                const diferencia = ahora - this.tiempoInicio; // Diferencia en milisegundos
                const horas = Math.floor(diferencia / 3600000); // 1 hora = 3600000 ms
                const minutos = Math.floor((diferencia % 3600000) / 60000); // 1 minuto = 60000 ms
                const segundos = Math.floor((diferencia % 60000) / 1000); // 1 segundo = 1000 ms
                this.tiempoTranscurrido = `${this.pad(horas)}:${this.pad(minutos)}:${this.pad(segundos)}`;
            }, 1000); // Actualizar cada segundo
        },
        pad(num) {
            return num.toString().padStart(2, '0'); // Formatear a dos dígitos
        },

        clickCrud(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = [...this.items].filter(sv => sv.IdAtencion == this.IdAtencion).sort((a, b) => b.IdSignoVital - a.IdSignoVital)[0] || { IdAtencion: this.IdAtencion }
                // item = {
                //     IdAtencion: this.IdAtencion,
                //     Sato2: this.IdAtencion,
                //     Talla: this.IdAtencion,
                // }
            }
            const ingreso = {
                IdTipoEdad: this.Atencion.IdTipoEdad,
                Edad: this.Atencion.Edad,
                IdTipoSexo: this.Atencion.Paciente.IdTipoSexo
            }

            this.$emit('click:crud', { action, item, index, ingreso })
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                    IdEmerHosp: this.Atencion.EmerHosp?.Atencion.IdAtencion

                }
                // console.log('IdAtencion:', this.IdAtencion);
                // console.log('IdEmerHosp:', this.Atencion.EmerHosp?.Atencion.IdAtencion);
                const { data } = await this.form.get(this.apiResource, { params })
                this.items = data.data
                this.itemsLoaded = true
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        openForm(action = 'create', item = null, index = null) {
            if (action == 'create') {
                item = {
                    IdEvolucion: this.IdEvolucion
                }
            }
            this.$emit('click:crud', { action, item, index })
        },

        updateItem({ action, item, index }) {
            if (action == 'create') {
                this.items.unshift(item)
                this.$emit('submited', { item: item, action: action })
            } else if (action == 'delete') {
                const foundIndex = this.items.findIndex(x => x.IdSignoVital == item.IdSignoVital)
                this.items.splice(foundIndex, 1)
                this.$emit('submited', { item: item, action: action })
            } else if (action == 'edit') {
                const foundIndex = this.items.findIndex(x => x.IdSignoVital == item.IdSignoVital)
                this.items.splice(foundIndex, 1, item)
            }
        },
    }
}
</script>

<style></style>

<template>
    <v-dialog
        v-model="dialog"
        scrollable width="950"
        persistent
        :fullscreen="$vuetify.breakpoint.smAndDown"
    >
        <v-card outlined :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                {{ title }}
                <v-btn small icon
                    @click="getData()"
                    :loading="loading"
                    class="ml-3"
                    color="info"
                >
                    <v-icon>mdi-reload</v-icon>
                </v-btn>
                <!-- <v-btn small @click="getMeta()" :loading="loadingMeta" class="info ml-3">Meta</v-btn> -->
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense>
                    <v-col cols="12" sm="5">
                        <v-select
                            dense clearable
                            outlined
                            :items="meta.tiposServicios"
                            item-value="IdTipoServicio"
                            item-text="Descripcion"
                            label="Tipo de servicio"
                            v-model="form.IdTipoServicio"
                            hide-details="auto"
                            @change="() => {
                                form.IdServicio = null
                                getData()
                            }"
                            :loading="loadingMeta"
                        ></v-select>
                    </v-col>
                    <v-col cols="12" sm="7">
                        <v-autocomplete
                            label="Consultorio"
                            dense outlined clearable
                            :items="_servicios"
                            item-value="IdServicio"
                            item-text="Nombre"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            @change="getData()"
                        ><!-- Cómo se muestra cada item en el dropdown -->
                            <template v-slot:item="{ item }">
                                <div class="d-flex align-center justify-space-between" style="width:100%;">
                                    <div class="text-truncate" style="max-width: 60%;">
                                        {{ item.Nombre }}
                                    </div>
                                    <div class="d-flex align-center">
                                        <v-chip small rounded class="ma-1" title="Libres" color="info" v-if="item.Disponibles !== undefined">
                                            {{ Number(item.Disponibles) }} /
                                        <!-- </v-chip>
                                        <v-chip small rounded class="ma-1" title="TotalCamas" color="warning" text-color="white" v-if="item.TotalCamas !== undefined"> -->
                                            {{ Number(item.TotalCamas) }}
                                        </v-chip>
                                    </div>
                                </div>
                            </template>

                            <!-- Cómo se muestra el item seleccionado dentro del input -->
                            <template v-slot:selection="{ item }">
                                <div class="d-flex align-center">
                                    <span v-if="item && item.Nombre" class="mr-2">{{ item.Nombre }}</span>
                                    <v-chip small rounded class="ma-0" color="info" v-if="item && item.Disponibles !== undefined">
                                        {{ Number(item.Disponibles) }} /
                                    <!-- </v-chip>
                                    <v-chip small rounded class="ma-0 ml-1" color="warning" text-color="white" v-if="item && item.TotalCamas !== undefined"> -->
                                        {{ Number(item.TotalCamas) }}
                                    </v-chip>
                                </div>
                            </template>
                        </v-autocomplete>
                    </v-col>

                    <!-- BuscarPor -->
                    <v-col cols="12" sm="5">
                        <v-select dense outlined clearable
                            :items="opcionesBuscar"
                            label="Buscar por"
                            v-model="form.BuscarPor"
                            hide-details="auto"
                        ></v-select>
                    </v-col>
                    <!-- BuscarTexto -->
                    <v-col cols="12" sm="6">
                        <v-text-field clearable dense outlined
                            type="search"
                            label="Buscar texto"
                            v-model="form.BuscarTexto"
                            hide-details="auto"
                            @search="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="auto">
                        <v-btn class="primary" fab small @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                    </v-col>
                </v-row>
                <v-row>
                    <!-- <v-col cols="12" v-for="(servicio, i) in _serviciosYCamas" :key="i">
                        <v-row>
                            <v-col cols="12" class="py-1">
                                <span class="font-weight-bold text-uppercase text-h6">{{ servicio.Nombre }}</span>
                            </v-col>
                            <v-col cols="12" sm="6" md="4" v-for="(cama, j) in servicio.Camas" :key="j">
                                <Cama :cama="cama"
                                    @click:liberar="openDesocuparCama"
                                    @click:recibir="openSeleccionarPaciente"
                                />
                            </v-col>
                        </v-row>
                    </v-col> -->
                    <v-col cols="12">
                            <v-expansion-panels multiple v-model="panelesAbiertos">
                                <v-expansion-panel v-for="(servicio, i) in _serviciosYCamas" :key="i">
                                    <v-expansion-panel-header class="font-weight-bold text-uppercase">
                                    <h5><b>{{ servicio.Nombre }} </b></h5>
                                    <!-- ({{ servicio.Camas.length }} camas) -->
                                    </v-expansion-panel-header>
                                    <v-expansion-panel-content>
                                        <div class="pr-2 pb-2" style="max-height: 480px; overflow-y: auto;">
                                        <v-row dense>
                                            <v-col cols="12" sm="6" md="4" v-for="(cama, j) in servicio.Camas" :key="j">
                                            <Cama 
                                                :cama="cama" @estado-cambiado="actualizarEstadoCama"
                                                @click:liberar="openDesocuparCama"
                                                @click:recibir="openSeleccionarPaciente"
                                            />
                                            </v-col>
                                        </v-row>
                                        </div>
                                    </v-expansion-panel-content>
                                </v-expansion-panel>
                            </v-expansion-panels>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>

        <DesocuparCama ref="DesocuparCama" @submited="handleDesocuparCama" />
        <SeleccionarPaciente
            ref="SeleccionarPaciente"
            @submited="handleSeleccionarPaciente"
            :tiposServicios="meta.tiposServicios"
            :servicios="meta.servicios"
            :conOxi="meta.conOxigeno"
            :conVenti="meta.conVentilador"
        />
    </v-dialog>
</template>

<script>
import Cama from './Cama.vue'
import DesocuparCama from './DesocuparCama.vue'
import SeleccionarPaciente from './SeleccionarPaciente.vue'

export default {
    components: {
        Cama,
        DesocuparCama,
        SeleccionarPaciente,
    },

    data() {
        return {
            icon: 'mdi-bed',
            title: 'GESTIÓN DE CAMAS',
            dialog: false,
            saving: false,
            loading: false,
            panelesAbiertos: [0], // Índices de los primeros dos paneles
            form: new Form({
                IdTipoServicio: 2,
                IdServicio: null,
                IdEstado: null,
                IdTipo: null,
                NumeroHistoria: "",
                IdCuenta: "",
                Apellidos: "",

                BuscarPor: "Cama",
                BuscarTexto: ""
            }),

            opcionesBuscar: [
                { value: 'Cama', text: 'N° Cama' },
                { value: 'Cuenta', text: 'N° Cuenta' },
                { value: 'Historia', text: 'N° Historia' },
                { value: 'Apellidos', text: 'Apellidos' },
            ],

            items: [],

            meta: {
                tipos: [],
                estados: [],
                servicios: [],
                tiposServicios: [],
                conOxigeno: [],
                conVentilador: []
            },
            loadedMeta: false,
            loadingMeta: false,
        }
    },

    watch: {
        'form.IdTipoServicio': (val) => {
            if(val){
                localStorage.setItem('GestionCama.IdTipoServicio', val)
            }else {
                localStorage.removeItem('GestionCama.IdTipoServicio')
            }
        },

        'form.IdServicio': (val) => {
            if(val){
                localStorage.setItem('GestionCama.IdServicio', val)
            }else {
                localStorage.removeItem('GestionCama.IdServicio')
            }
        },
    },

    mounted() {
        // this.open()
    },

    computed: {
        _servicios() {
            if(this.form.IdTipoServicio) {
                return this.meta.servicios.filter(x => x.IdTipoServicio === this.form.IdTipoServicio)
            }else {
                return this.meta.servicios
            }
        },

        _serviciosYCamas() {
            // let IdServicios = this.items.flatMap(cama => [cama.IdServicioPropietario, cama.IdServicioActual]);
            //let IdServicios = this.items.flatMap(cama => cama.IdServicioPropietario);
            let IdServicios = this.items.flatMap(cama => cama.IdServicioActual);

            let servicios = [...new Set(IdServicios)].map(IdServicio => {
                let servicio =  this.meta.servicios.find(x => x.IdServicio === IdServicio)
                if(servicio) {
                    let camas = this.items
                        .filter(cama => cama.IdServicioActual === IdServicio)
                        .sort((a, b) => this.naturalCompare(a.Codigo, b.Codigo));  // Usar la función aquí
                    servicio.Camas = camas
                    return servicio
                }else {
                    return null
                }
            })
            .filter(x => x)
            .sort((a, b) => a.Nombre.localeCompare(b.Nombre))
            ;
            return servicios;
        }
    },

    beforeDestroy() {
        this.finishSocket()
    },

    methods: {
        naturalCompare(a, b) {
            const ax = [], bx = [];
            
            // Procesar cadena 'a'
            a.replace(/(\d+)|(\D+)/g, (_, $1, $2) => {
                ax.push([$1 || Infinity, $2 || ""]);
            });
            
            // Procesar cadena 'b'
            b.replace(/(\d+)|(\D+)/g, (_, $1, $2) => {
                bx.push([$1 || Infinity, $2 || ""]);
            });
            
            // Comparar segmento por segmento
            while (ax.length && bx.length) {
                const an = ax.shift();
                const bn = bx.shift();
                const nn = (an[0] - bn[0]) || an[1].localeCompare(bn[1]);
                if (nn) return nn;
            }
            
            return ax.length - bx.length;
        },
        startSocket() {
            Echo.private('auth').listen('.cama-desocupar', (e) => {
                const data = e.payload
                this.handleEventCama('desocupar', data)
            })

            Echo.private('auth').listen('.cama-ocupar', (e) => {
                const data = e.payload
                this.handleEventCama('ocupar', data)
            })
        },

        stopSocket() {
            Echo.private('auth').stopListening('.cama-desocupar')
        },

        handleEventCama(action, item) {
            if(action=='desocupar' || action=='ocupar') {
                const index = this.items.findIndex(x => x.IdCama === item.IdCama)
                if(index >= 0) {
                    this.items.splice(index, 1, item)
                }
            }
        },

        openDesocuparCama(data) {
            this.$refs.DesocuparCama.open(data)
        },

        handleDesocuparCama(data) {

        },

        openSeleccionarPaciente(cama) {
            this.$refs.SeleccionarPaciente.open(cama)
        },

        handleSeleccionarPaciente(data) {
            console.log('handleSeleccionarPaciente', data)
        },

        async open() {
            this.startSocket()
            this.dialog = true
            if(!this.loadedMeta) await this.getMeta()


            if(localStorage.getItem('GestionCama.IdTipoServicio')) this.form.IdTipoServicio = parseInt(localStorage.getItem('GestionCama.IdTipoServicio'))
            if(localStorage.getItem('GestionCama.IdServicio')) this.form.IdServicio = parseInt(localStorage.getItem('GestionCama.IdServicio'))

            this.getData()
        },
        actualizarEstadoCama(camaActualizada) {
            this.getMeta()
            this.getData()
        },
        close() {
            this.stopSocket()
            this.dialog = false
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    ...this.form.data()
                }
                const { data } = await this.form.get('/common/camas', {params})
                this.items = data.data
            } catch (error) {
                this.$toast('error', 'Error al cargar las camas')
            } finally {
                this.loading = false
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = { service: 'getMetaCamaForm' }
                const {data} = await axios.get('/common', {params})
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

<style>

</style>

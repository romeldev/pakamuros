<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <!-- <v-btn icon class="ml-3" color="primary" @click="clearFiltro()">
                <v-icon >mdi-magnify</v-icon>
            </v-btn> -->
            <v-spacer></v-spacer>

        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <!-- BuscarTexto / BuscarPor -->
                <v-col cols="12" sm="6" md="5" lg="4">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar filtro"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @search="getData()"
                        class="input-prepend"
                    >
                        <template #prepend>
                            <div style="width: 150px;">
                                <v-select dense outlined
                                    :items="filtros"
                                    label="Filtro"
                                    v-model="form.BuscarPor"
                                    hide-details="auto"
                                    :error="form.errors.has('BuscarPor')"
                                    :error-messages="form.errors.get('BuscarPor')"
                                    @search="getData()"
                                ></v-select>
                            </div>
                        </template>
                    </v-text-field>
                </v-col>
                <!-- IdTipoServicio -->
                <!-- <v-col cols="12" md="3" sm="6">
                    <v-autocomplete dense outlined clearable
                        :items="_tiposServicios"
                        label="Tipo de servicio"
                        v-model="form.IdTipoServicio"
                        hide-details="auto"
                        :error="form.errors.has('IdTipoServicio')"
                        :error-messages="form.errors.get('IdTipoServicio')"
                        @change="() => {
                            form.IdServicio = null
                            getData()
                        }"
                    ></v-autocomplete>
                </v-col> -->

                <!-- IdServicio -->
                <v-col cols="12" sm="6" md="4" lg="3">
                    <v-autocomplete dense outlined clearable
                        :items="_servicios"
                        label="Consultorio"
                        v-model="form.IdServicio"
                        hide-details="auto"
                        item-text="text"
                        item-value="value"
                        :error="form.errors.has('IdServicio')"
                        :error-messages="form.errors.get('IdServicio')"
                        @change="getData()"
                    ></v-autocomplete>
                </v-col>

                <!-- Fecha -->
                <v-col cols="12" sm="6" md="3" lg="3">
                    <v-text-field dense clearable outlined
                        type="date"
                        label="Fecha"
                        v-model="form.Fecha"
                        hide-details="auto"
                        :error="form.errors.has('Fecha')"
                        :error-messages="form.errors.get('Fecha')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <!-- SoloSinEgreso -->
                <v-col cols="auto">
                    <v-checkbox dense inset
                        class="custom-checkbox mt-1 mr-2"
                        true-value="1"
                        false-value="0"
                        label="SIN ALTA"
                        v-model="form.SoloSinEgreso"
                        hide-details="auto"
                        :error="form.errors.has('SoloSinEgreso')"
                        :error-messages="form.errors.get('SoloSinEgreso')"
                        @change="getData()"
                    ></v-checkbox>
                </v-col>
                <v-col cols="2" md="auto" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        :loading="loading"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        class="elevation-2 rounded mt-2 mb-2"
                    >
                        <template v-slot:[`item.FechaHoraIngreso`]="{ item }" >
                            {{ item.FechaHoraIngreso | moment('DD/MM/YYYY HH:mm') }}
                        </template>

                        <template v-slot:[`item.Paciente`]="{item}">
                            {{ item.Paciente | capitalize }}
                        </template>

                        <template v-slot:[`item.ServicioActual`]="{item}">
                            {{ item.ServicioActual | capitalize }}
                        </template>

                        <template v-slot:[`item.EstadoCuenta`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoCuentaColor"
                            >{{item.EstadoCuenta}}</v-chip>
                        </template>

                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-chip x-small dark
                                :color="item.EstadoColor"
                            >{{item.Estado}}</v-chip>
                        </template>

                        <template v-slot:[`item.Recibido`]="{ item }" >
                            <v-icon color="green" v-if="item.Recibido" size="20" title="Confirmado">mdi-check-bold</v-icon>
                            <v-icon color="error" v-else size="20" title="Pendiente">mdi-clock-outline</v-icon>
                        </template>
                        <template v-slot:[`item.TieneEgreso`]="{ item }" >
                            <span>{{ item.TieneEgreso? 'SI': 'NO' }}</span>
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon
                                :disabled="item.IdEstadoCuenta == 9"
                                :color="item.Recibido ? 'info' : 'grey'"
                                title="Atender"
                                @click="goAtencion(item)"
                            >
                                <!-- Atencion -->
                                <v-icon>mdi-arrow-right-drop-circle</v-icon>
                            </v-btn>
                            <!--v-btn x-small rounded outlined
                                :color="item.Recibido ? 'info' : 'grey'"
                                @click="goAtencion(item)"
                                title="Atender"
                            >
                                Atencion
                            </v-btn-->
                            <!-- <v-btn icon class="heartbeat-chip" v-if="mostrarAlerta(item)" :title="horasTranscurridas(item.FechaHoraIngreso)+' horas'">
                                <v-icon :color="colorAlerta(item)">mdi-bell-alert</v-icon>
                            </v-btn> -->
                        </template>
                    </v-data-table>
                </v-col>
                <v-col cols="12" sm="2" md="2">
                    <v-select dense outlined
                        v-model="itemsPerPage"
                        :items="[10, 25, 50, 100]"
                        label="Ítems por página"
                        hide-details="auto"
                        @change="getData()"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="10" md="10">
                    <v-pagination class="mx-auto"
                        v-model="form.page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>

        <RecibirPaciente ref="RecibirPaciente" @submited="handleRecibirPaciente" />
    </v-card>
</template>

<script>
import {mapState} from 'vuex'
import RecibirPaciente from './RecibirPaciente.vue'

export default {
    components: {
        RecibirPaciente
    },
    data() {
        return {
            icon: 'mdi-clipboard-file-outline',
            title: 'ATENCIONES - EMERGENCIA | HOSPITALIZACIÓN',
            loading: false,
            pageCount: 0,
            itemsPerPage: 10,

            form: new Form({
                // Fecha: this.$moment().format('YYYY-MM-DD'),
                Fecha: null,
                BuscarPor: 'NroCuenta',
                BuscarTexto: null,
                IdServicio: null,
                page: 1,
                SoloSinEgreso: '1',
            }),

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia Clínica', value: 'NroDocumento' },
                { text: 'N° Archivo', value: 'NroHistoriaClinica' },
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres' },
            ],

            headers: [
                { text: 'N° Cuenta', value: 'IdCuentaAtencion', align: 'center' },
                { text: 'Fecha Ingreso', value: 'FechaHoraIngreso', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                // { text: 'N° Archivo', value: 'NumeroArchivo', align: 'center' },
                { text: 'N° Historia Clínica', value: 'NumeroHistoria', align: 'center' },
                { text: 'Estado Atención', value: 'EstadoCuenta', align: 'center' },
                { text: 'Financiamiento', value: 'Plan', align: 'center' },
                { text: 'Consultorio Actual', value: 'ServicioActual' },
                { text: 'Atención', value: 'Recibido', align: 'center' },
                { text: 'Egreso', value: 'TieneEgreso', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            items: [],
            totalItems: 0,

            meta: { servicios: [] },

            options: {
                page: 1,
                itemsPerPage: 10,
            },
            totalItems: 0,
        }
    },

    watch: {
        'form.IdServicio': (val) => {
            if(val){
                localStorage.setItem('Emergencia.Atenciones.IdServicio', val)
            }else {
                localStorage.removeItem('Emergencia.Atenciones.IdServicio')
            }
        },
    },

    created() {
        if(localStorage.getItem('Emergencia.Atenciones.IdServicio')) {
            this.form.IdServicio = parseInt(localStorage.getItem('Emergencia.Atenciones.IdServicio'))
        }
    },

    computed: {
        ...mapState({
            servicios: state => state.repo.maestras.servicios,
            tiposServicios: state => state.repo.maestras.tiposServicios,
        }),

        /*serviciosEmergencia() {
            return this.servicios.filter(servicio => servicio.IdTipoServicio == 2)
        },*/

        _tiposServicios() {
            return this.tiposServicios.filter( x => [2, 3].includes(x.IdTipoServicio)).map( item => {
                return {
                    value: item.value,
                    text: item.Descripcion
                }
            })
        },

        _servicios() {
            const filtered = this.servicios.filter(servicio => 
                servicio.IdTipoServicio === 2 || servicio.IdTipoServicio === 3
            );
    
            // Agregar numeración al texto
            return filtered.map((servicio, index) => ({
                ...servicio,
                text: `${index + 1}. ${servicio.text}` // Agrega el número antes del texto
            }));
        },
    },

    mounted() {
        this.getData()
    },

    methods: {

        handleRecibirPaciente(data) {
            // console.log('handleRecibirPaciente', data)
            let atencion = this.items.find(x => x.IdAtencion == data.IdAtencion)
            if(atencion) {
                atencion.Recibido = true
                atencion.IdMedicoRecibe  = data.IdMedicoRecibe
                atencion.MedicoRecibe = data.MedicoRecibe
            }
        },

        goAtencion(item) {
            if(item.Recibido) {
                this.$router.push({name: 'emer.atencion.filiacion', params: {id: item.IdAtencion} })
                return
            }
            this.$refs.RecibirPaciente.open(item)
        },

        mostrarAlerta(item) {
            // console.log('mostrarAlerta', item)
            const horasTranscurridas = this.horasTranscurridas(item.FechaHoraIngreso)
            const servicioActual = this.servicios.find(x => x.IdServicio==item.IdServicioActual)
            if(item.EstadoCuenta=='Abierto'){
                if(servicioActual && servicioActual.EsTriaje){
                    return horasTranscurridas >= 6
                }else{
                    return horasTranscurridas >= 12
                }
            }else{
                return false
            }
        },

        colorAlerta(item) {
            const horasTranscurridas = this.horasTranscurridas(item.FechaHoraIngreso)
            const servicioActual = this.servicios.find(x => x.IdServicio==item.IdServicioActual)
            const esTriaje = servicioActual?.EsTriaje || false

            if(esTriaje < 12) {
                return 'orange'
            }else {
                return 'red'
            }
        },

        horasTranscurridas(fecha) {
            let diff = this.$moment().diff(this.$moment(fecha));
            return Math.floor(diff / 3600000);
            dd(diff)
            let hours = Math.floor((diff % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
            return hours
        },

        clickCrud(action='create', item=null, index=null){
            this.$emit('click:crud', {action, item, index})
        },

        clearFiltro() {
            this.form.clear()
            this.form.reset()
            this.getData()
        },

        async getData(resetPage=true) {

            if(resetPage) this.form.page = 1

            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                }
                const {data} = await this.form.get('/emergencia/atenciones', {params})
                this.items = data.data
                this.pageCount = data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            console.log(action, item, index)
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdPaciente==item.IdPaciente)
                this.items.splice(index, 1, item)
            }else{
                this.clearFiltro()
            }
        },

        async getEstancia(IdEstancia) {
            try {
                this.loadingEstancia = true
                const {data} = await this.form.get(`/emergencia/estancias/${IdEstancia}`)
                return data.data
            } catch (error) {
                this.$toast('error', error.message)
                return null
            } finally {
                this.loadingEstancia = false
            }
        },
    }
}
</script>

<style scoped>
    .custom-checkbox >>> .v-label {
        margin-bottom: 0 !important;
    }
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
    @keyframes heartbeat {
        0% {
            transform: scale(1);
            /* background-color: red; */
        }
        50% {
            transform: scale(1.5);
            /* background-color: yellow; */
        }
        100% {
            transform: scale(1);
            /* background-color: blue; */
        }
    }

    .heartbeat-chip {
        animation: heartbeat 1s infinite;
    }



    .shake {
        /* --colorA: #f24983; */
        /* border: 1px solid red; */
        animation: 0.1s linear 0s normal none infinite running shake;
        /* filter: drop-shadow(0 0 2px var(--colorA)) drop-shadow(0 0 5px var(--colorA))
            drop-shadow(0 0 10px var(--colorA)); */
    }

    @keyframes shake {
    25% {
        transform: translateX(4px);
    }

    50% {
        transform: translateX(-4px);
    }

    75% {
        transform: translateX(4px);
    }
    }
</style>


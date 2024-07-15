<template>
    <v-dialog
        v-model="dialog"
        scrollable width="900"
        persistent
        :fullscreen="$vuetify.breakpoint.xsOnly"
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
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-1">
                <v-row>
                    <v-col cols="12" sm="6">
                        <v-select
                            dense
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
                    <v-col cols="12" sm="6">
                        <v-autocomplete
                            dense
                            outlined
                            clearable
                            :items="_servicios"
                            item-value="IdServicio"
                            item-text="Nombre"
                            v-model="form.IdServicio"
                            hide-details="auto"
                            @change="getData()"
                        ></v-autocomplete>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-text-field
                            dense
                            outlined
                            type="search"
                            label="Historia"
                            v-model="form.NumeroHistoria"
                            hide-details="auto"
                            @search="getData()"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="3">
                        <v-text-field
                            dense
                            outlined
                            label="Cuenta"
                            v-model="form.IdCuenta"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="12" sm="6">
                        <v-text-field
                            dense
                            outlined
                            label="Apellidos"
                            v-model="form.Apellidos"
                            hide-details="auto"
                        ></v-text-field>
                    </v-col>
                </v-row>
                <v-row>
                    <v-col cols="12" v-for="(servicio, i) in _serviciosYCamas" :key="i">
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
            form: new Form({
                IdTipoServicio: 2,
                IdServicio: null,
                IdEstado: null,
                IdTipo: null,
                NumeroHistoria: "",
                IdCuenta: "",
                Apellidos: "",
            }),

            items: [],

            meta: {
                tipos: [],
                estados: [],
                servicios: [],
                tiposServicios: [],
            },
            loadedMeta: false,
            loadingMeta: false,
        }
    },

    mounted() {
        this.open()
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
            let IdServicios = this.items.flatMap(cama => cama.IdServicioPropietario);

            let servicios = [...new Set(IdServicios)].map(IdServicio => {
                let servicio =  this.meta.servicios.find(x => x.IdServicio === IdServicio)
                if(servicio) {
                    let camas = this.items.filter(cama => cama.IdServicioPropietario === IdServicio)
                    servicio.Camas = camas
                    return servicio
                }else {
                    return null
                }
            })
            .filter(x => x)
            .sort((a, b) => a.Nombre.localeCompare(b.Nombre))
            ;
                




            // let servicios = [...new Set(IdServicios)].map(IdServicio => {
            //     let servicio =  this.servicios.find(x => x.IdServicio === IdServicio)

            //     if(servicio) {
            //         let camas = this.camas.filter(cama => {
            //             let found = cama.IdServicioPropietario === IdServicio


            //             if(this.form.IdServicio) {
            //                 found = found && cama.IdServicioPropietario === this.form.IdServicio
            //             }

            //             if(this.form.NumeroHistoria) {
            //                 found = found && cama.Paciente.NumeroHistoria && cama.Paciente.NumeroHistoria.startsWith(this.form.NumeroHistoria)
            //             }

            //             return found
            //         })




            //         servicio.Camas = camas
            //         return servicio
            //     }else {
            //         return null
            //     }
            // })
            // .filter(x => x && x.Camas.length > 0)
            // .sort((a, b) => a.Nombre.localeCompare(b.Nombre));
            
            return servicios;
        }


    },

    beforeDestroy() {
        this.finishSocket()
    },

    methods: {

        startSocket() {
            Echo.private('auth').listen('.cama-desocupar', (e) => {
                const data = e.payload
                this.handleEventCama('desocupar', data)
            })
        },

        stopSocket() {
            Echo.private('auth').stopListening('.cama-desocupar')
        },

        handleEventCama(action, item) {
            if(action=='desocupar') {
                const index = this.camas.findIndex(x => x.IdCama === item.IdCama)
                if(index >= 0) {
                    this.camas.splice(index, 1, this.setRelations(item))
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

        },

        async open() {
            this.startSocket()
            this.dialog = true
            if(!this.loadedMeta) await this.getMeta()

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

        setRelations(cama) {
            cama.NumeroHistoria = cama.Paciente.NumeroHistoria || "" 
            cama.ApellidosNombres = (cama.Paciente.ApellidosNombres || "").toUpperCase() 
            cama.Tipo = this.meta.tipos.find(x => x.IdTipo === cama.IdTipo)
            cama.Estado = this.meta.estados.find(x => x.IdEstado === cama.IdEstado)
            return cama;
        }
    }
}
</script>

<style>

</style>

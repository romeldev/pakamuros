<template>
    <v-card>
        <v-card-title class="d-flex pa-3">
            <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <!-- <v-btn small icon color="primary" class="ml-3"
                        @click="clickCrud()">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn> -->
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row>
                <v-col cols="12" sm="6" md="6">
                    <div class="alert alert-info">
                        Para realizar acciones sobre la GESTIÓN DE CAMAS, hacer click en el siguiente BOTÓN.
                    </div>
                </v-col>
                <v-col cols="12" sm="6" md="2">
                    <GestionCama ref="GestionCama"/>
                    <v-btn dark @click="$refs.GestionCama.open()" :block="$vuetify.breakpoint.smAndDown" size="42" color="success" rounded title="Gestión de camas" v-if="$canItem('GestionCama', 'Consultar')">
                        <v-icon color="white">mdi-bed</v-icon>&nbsp;Gestión de CAMAS
                    </v-btn>
                </v-col>
                <!--<v-col cols="12">
                    <v-row>
                        <v-col cols="12" sm="4">
                            <v-select dense outlined
                                :items="tiposServicios"
                                label="Área"
                                v-model="filtro.IdTipoServicio"
                                hide-details="auto"
                                clearable
                                :loading="loadingMeta"
                                @change="handleTipoServicio"
                            ></v-select>
                        </v-col>

                        <v-col cols="12" sm="4">

                            <v-autocomplete dense outlined
                                :items="servicios"
                                item-value="IdServicio"
                                item-text="Nombre" clearable
                                :label="`Consultorio ${filtro.IdServicio?? ''}`"
                                v-model="filtro.IdServicio"
                                hide-details="auto"
                                :disabled="loadingMeta"
                            ></v-autocomplete>
                        </v-col>

                        <v-col cols="12" sm="4">
                            <v-btn @click="getCamas()" :loading="loadingCamas" color="success">Actualizar</v-btn>
                        </v-col>
                        <v-col cols="12" sm="6" md="4" lg="3"
                            v-for="(cama, key) in camasPorServicio"
                            :key="key"
                        >
                            <v-card outlined height="100px"
                                :color="cama.EstadoCama.Color"
                            >

                                <v-card-title class="white--text py-1 pr-1" dark>
                                     <v-icon left dark>mdi-bed</v-icon>
                                    CAMA: {{ cama.Codigo }}
                                    <v-spacer></v-spacer>
                                    <v-btn icon dark
                                        v-if="cama.IdEstadoCama==1"
                                        title="Recibir transferencia"
                                        @click="openRecibirTransferencia(cama)"
                                    >
                                        <v-icon>mdi-hand-extended</v-icon>
                                    </v-btn>
                                </v-card-title>

                                <v-card-text class="white--text">
                                    <v-row no-gutters>
                                        <v-col cols="12">
                                            {{ cama.Paciente }}
                                        </v-col>
                                        <v-col cols="12">
                                            <v-chip small>{{ cama.EstadoCama.Descripcion }}</v-chip>
                                        </v-col>
                                    </v-row>
                                </v-card-text>
                            </v-card>
                        </v-col>
                    </v-row>
                </v-col>

                <RecibirTransferencia ref="RecibirTransferencia" @submited="handleRecibirTransferencia" />-->
            </v-row>
        </v-card-text>
    </v-card>
</template>

<script>

import RecibirTransferencia from '../components/Cama/RecibirTransferencia.vue'
import GestionCama from '@moduleCommon/components/GestionCama/GestionCama.vue';

export default {
    components: {
        RecibirTransferencia,
        GestionCama,
    },
    data() {
        return {
            camas: [],
            icon: 'mdi-bed',
            title: 'Gestión de Camas',
            meta: {
                CondicionesOcupacion: [],
                TiposCama: [],
                EstadosCama: [],
                ServiciosConCamas: [],
            },

            tiposServicios: [
                { value: 2, text: 'EMERGENCIA'},
                { value: 3, text: 'HOSPITALIZACION'},
            ],

            filtro: new Form({
                IdTipoServicio: 2,
                IdServicio: 134,
            }),

            loadingMeta: false,
            loadingCamas: false,
        }
    },

    async mounted() {
        await this.getMeta()
        this.getCamas()

    },

    computed: {
        servicios() {
            return this.meta.ServiciosConCamas.filter(x => x.IdTipoServicio == this.filtro.IdTipoServicio)
        },

        camasPorServicio() {
            return this.camas.filter(x => x.IdServicioPropietario == this.filtro.IdServicio)
        },

        servicioSeleccionado() {
            return this.servicios.find(x => x.IdServicio == this.filtro.IdServicio)
        },
    },

    methods: {

        handleRecibirTransferencia(data){
            // console.log('handleRecibirTransferencia', data)
            let cama = data.cama
            let index = this.camas.findIndex(x => x.IdCama == cama.IdCama)

            cama.EstadoCama = this.meta.EstadosCama.find(x => x.IdEstadoCama == cama.IdEstadoCama) || {}
            cama.TipoCama = this.meta.TiposCama.find(x => x.IdTiposCama == cama.IdTiposCama) || {}
            cama.CondicionOcupacion = this.meta.CondicionesOcupacion.find(x => x.IdCondicionOcupacion == cama.IdCondicionOcupacion) || {}

            this.camas.splice(index, 1, cama)

            this.$refs.RecibirTransferencia.close()
        },

        handleTipoServicio() {
            this.filtro.IdServicio = null
        },

        openRecibirTransferencia(cama){
            this.$refs.RecibirTransferencia.open({
                cama,
                servicio: this.servicioSeleccionado,
            })
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params =  {
                    service: 'getMetaPanelCamas',
                }
                const {data} = await axios.get('/enfermeria/common', {params})
                this.meta = data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo obtener los datos de configuracion de camas')
            } finally {
                this.loadingMeta = false
            }
        },



        async getCamas() {
            try {
                this.loadingCamas = true
                const {data} = await axios.get('/enfermeria/camas')
                this.camas = data.data.map(cama => {
                    return {
                        ...cama,
                        EstadoCama: this.meta.EstadosCama.find(x => x.IdEstadoCama == cama.IdEstadoCama) || {},
                        TipoCama: this.meta.TiposCama.find(x => x.IdTiposCama == cama.IdTiposCama) || {},
                        CondicionOcupacion: this.meta.CondicionesOcupacion.find(x => x.IdCondicionOcupacion == cama.IdCondicionOcupacion) || {},
                    }
                })
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'No se pudo obtener el listado de camas')
            } finally {
                this.loadingCamas = false
            }
        },
    },
}
</script>

<style>

</style>

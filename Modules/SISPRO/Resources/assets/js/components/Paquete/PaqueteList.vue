<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
                    <b class="mt-1">{{ title }}</b>
                    <v-btn small icon color="primary" class="ml-1"
                        @click="clickCrud()">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
            <v-spacer></v-spacer>

            <v-switch dense
                class="ma-0 pl-5 custom-switch"
                v-model="processOpenClinic"
                inset
                label="POC"
                hide-details
                title="Procesamiento OpenClinic"
            ></v-switch>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        label="Paquete" clearable
                        v-model="form.NombrePaquete"
                        hide-details="auto"
                        :error="form.errors.has('NombrePaquete')"
                        :error-messages="form.errors.get('NombrePaquete')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>
                <v-col cols="10" sm="4" md="3">
                    <v-text-field dense outlined clearable
                        type="date"
                        label="F. Registro"
                        v-model="form.FechaRegistro"
                        hide-details="auto"
                        :error="form.errors.has('FechaRegistro')"
                        :error-messages="form.errors.get('FechaRegistro')"
                        @keyup.enter="getData()"
                    ></v-text-field>
                </v-col>

                <v-col cols="2" md="2" sm="2" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
                <v-col cols="12" sm="12" md="12" class="mb-2">
                    <v-data-table dense
                        :headers="_headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded"
                    >

                        <template v-slot:[`item.FechaAtencion`]="{ item }" >
                            {{ item.FechaAtencion? $moment(item.FechaAtencion).format('DD/MM/YYYY HH:mm'): '' }}
                        </template>

                        <template v-slot:[`item.FechaEnvio`]="{ item }" >
                            {{ item.FechaEnvio? $moment(item.FechaEnvio).format('DD/MM/YYYY HH:mm'): '' }}
                        </template>

                        <template v-slot:[`item.FechaConsulta`]="{ item }" >
                            {{ item.FechaConsulta? $moment(item.FechaConsulta).format('DD/MM/YYYY HH:mm'): '' }}
                        </template>

                        <template v-slot:[`item.FechaRegistro`]="{ item }" >
                            {{ item.FechaRegistro? $moment(item.FechaRegistro).format('DD/MM/YYYY HH:mm'): '' }}
                        </template>

                        <template v-slot:[`item.oc_estado`]="{ item }" >
                            <div v-if="item.Trama">
                                <v-btn icon x-small color="info" @click="$refs.InfoTrama.open(item.IdPaquete)">
                                    <v-icon small>mdi-information</v-icon>
                                </v-btn>
                                <v-chip
                                    x-small
                                    label
                                    outlined
                                    :color="sisTramaEstadoColor(item)"
                                >
                                    {{ item.Trama.estado }}
                                </v-chip>

                            </div>
                        </template>
                        <template v-slot:[`item.oc_registros`]="{ item }" >
                            {{ item.Trama?.cantidad_ate }}
                        </template>
                        <template v-slot:[`item.oc_consolidados`]="{ item }" >
                            {{ item.Trama?.cantidad_exito }}
                        </template>
                        <template v-slot:[`item.oc_observados`]="{ item }">
                            <div v-if="item.Trama">
                                {{ item.Trama.cantidad_observado }}
                                <v-btn x-small icon
                                    @click="$refs.ObservacionesOc.open(item.IdPaquete)"
                                    v-if="item.Trama.cantidad_observado>0"
                                >
                                    <v-icon small icon>mdi-eye-outline</v-icon>
                                </v-btn>
                            </div>
                        </template>

                        <template v-slot:[`item.oc_completado`]="{ item }" >
                            <div v-if="item.Trama">
                                <v-progress-linear
                                    :color="item.Trama.progreso==100? '#BAF6AE': 'light-blue'"
                                    height="20"
                                    :value="item.Trama.progreso"
                                >
                                    <span class="font-weight-bold text-caption">{{ item.Trama.progreso }}%</span>
                                </v-progress-linear>
                            </div>
                        </template>

                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-chip x-small :color="`#${item.Estado.Color}`" dark>
                                {{ item.Estado.Descripcion }}
                            </v-chip>
                        </template>

                        <template v-slot:[`item.Info`]="{ item }" >
                            <v-btn @click="$refs.InfoPaquete.open(item)" small icon title="Informacion">
                                <v-icon color="primary">mdi-information-outline</v-icon>
                            </v-btn>
                            <v-btn @click="downloadZip(item)" small icon title="Descargar ZIP" :loading="downloadingZip.includes(item.IdPaquete)">
                                <v-icon color="orange">mdi-folder-zip</v-icon>
                            </v-btn>
                        </template>

                        <template v-slot:[`item.opciones`]="{ item }" >
                            <v-btn-toggle dense>
                                <v-btn @click="enviar(item)" small
                                    title="Enviar"
                                    :loading="sending==item.IdPaquete"
                                    :disabled="item.Estado.IdEstado!=0"
                                    v-if="ArfsisActivo"
                                >
                                    <v-icon small color="primary" class="te">mdi-send</v-icon>
                                </v-btn>
                                <v-btn @click="eliminar(item)" small
                                    title="Eliminar"
                                    :loading="deleting==item.IdPaquete"
                                    :disabled="item.Estado.IdEstado!=0"
                                >
                                    <v-icon small color="error">mdi-delete</v-icon>
                                </v-btn>
                                <!-- <v-btn @click="consultar(item)" small
                                    title="Consultar"
                                    :loading="consulting==item.IdPaquete"
                                >
                                    <v-icon small>mdi-reload</v-icon>
                                </v-btn> -->
                            </v-btn-toggle>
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
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>

        <!-- <v-card-actions>
            <div style="width: 120px;">
                <v-select dense outlined
                    v-model="itemsPerPage"
                    :items="[10, 25, 50, 100]"
                    label="Item por pagina"
                    hide-details="auto"
                    @change="getData()"
                ></v-select>
            </div>
            <v-pagination class="mx-auto"
                v-model="page"
                :length="pageCount"
                total-visible="7"
                @input="getData(false)"
            ></v-pagination>
        </v-card-actions> -->

        <InfoPaquete ref="InfoPaquete" />
        <ObservacionesOc ref="ObservacionesOc" />
        <InfoTrama ref="InfoTrama" />
    </v-card>
</template>

<script>
import { mapGetters, mapState } from 'vuex'
import InfoPaquete from './InfoPaquete.vue'
import ObservacionesOc from './ObservacionesOc.vue'
import InfoTrama from './InfoTrama.vue'

export default {

    components: {
        InfoPaquete,
        ObservacionesOc,
        InfoTrama,
    },

    data() {
        return {
            icon: 'mdi-package',
            title: 'PAQUETES',
            loading: false,
            apiResource: '/sis/paquetes',

            form: new Form({
                FechaRegistro: this.$moment().format('YYYY-MM-DD'),
                NombrePaquete: null,
            }),

            headers: [
                { text: 'ID', value: 'IdPaquete', width: 60 },
                { text: 'PERIODO', value: 'AnioMes', width: 100 },
                { text: 'PAQUETE', value: 'Nombre' },
                { text: 'ATENCIONES', value: 'CantATE', align: 'center'},
                { text: 'OPCIONES', value: 'opciones', align: 'center', width: 150 },
                { text: 'ESTADO', value: 'Estado', align: 'center' },
                { text: 'F. ENVIO', value: 'FechaEnvio' },
                { text: 'F. CONSULTA', value: 'FechaConsulta' },
                { text: 'PROCESO', value: 'PasoDescripcion' },
                { text: 'RECEPCIONADO', value: 'AteCargadas' },
                { text: 'CONSOLIDADO', value: 'AteConsolidadas' },
                { text: 'PRODUCCION', value: 'AteProduccion' },
                { text: 'OBSERVADOS', value: 'AteObservadas' },
                { text: 'DUPLICADOS', value: 'AteDuplicadas' },
                { text: 'F. REGISTRO', value: 'FechaRegistro' },
                { text: 'INFO', value: 'Info', width: '100', align: 'center' },

                { text: 'OC.Estado', value: 'oc_estado', align: 'left', width: '150' },
                { text: 'OC.Registros', value: 'oc_registros', align: 'center' },
                { text: 'OC.Observados', value: 'oc_observados', align: 'right' },
                { text: 'OC.Consolidados', value: 'oc_consolidados', align: 'center' },
                { text: 'OC.Completado', value: 'oc_completado' },
            ],


            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            sending: -1,
            deleting: -1,
            consulting: -1,

            downloadingZip: [],

            processSoasis: false,

            processOpenClinic: false,
        }
    },

    computed: {
        _headers() {

            let items = this.headers

            if(this.processOpenClinic===false) {
                items = items.filter(x => ![
                    'oc_estado',
                    'oc_registros',
                    'oc_observados',
                    'oc_consolidados',
                    'oc_completado',
                ].includes(x.value))
            }

            if(!this.processSoasis) {
                items = items.filter(x => ![
                    // 'Estado',
                    'FechaEnvio',
                    'FechaConsulta',
                    'PasoDescripcion',
                    'AteCargadas',
                    'AteConsolidadas',
                    'AteProduccion',
                    'AteObservadas',
                    'AteDuplicadas'
                ].includes(x.value))
            }



            return items
        },

        ...mapState({
            ArfsisActivo: state => state.system.config?.ArfsisActivo || false,
        })
    },

    mounted() {
        this.getData()
    },

    methods: {
        sisTramaProgress(item) {

            const cantTotal = item.SisTrama.SIS_CANTIDAD_ATE || 0
            const cantExito = item.SisTrama.SIS_CANTIDAD_EXITO || 0
            const cantObs = item.SisTrama.SIS_CANTIDAD_OBSERVADO || 0

            let porcentaje = 0;

            if(cantTotal>0) {
                porcentaje = (cantExito + cantObs) * 100 / cantTotal
            }

            return porcentaje.toFixed(1)
        },

        sisTramaEstadoColor(item) {
            const estado = item.Trama.estado
            if(estado=='completado') {
                return 'success'
            } else if(estado=='anulado') {
                return 'error'
            } else {
                return 'info'
            }
        },

        async downloadZip(item) {
            try {
                this.downloadingZip.push(item.IdPaquete)
                const res = await axios.post(`${this.apiResource}/${item.IdPaquete}/download-zip`, {}, {responseType: 'blob'})

                // Obtiene el nombre del archivo desde el header Content-Disposition
                const contentDisposition = res.headers['content-disposition']
                const nombreArchivo = contentDisposition.split(';')[1].split('=')[1].replace(/"/g, '')

                // Crea un enlace temporal y simula un clic para iniciar la descarga
                const url = window.URL.createObjectURL(new Blob([res.data]));
                const enlace = document.createElement('a');
                enlace.href = url;
                enlace.setAttribute('download', nombreArchivo);
                document.body.appendChild(enlace);
                enlace.click();
                document.body.removeChild(enlace);

                // Libera el objeto URL creado para evitar pérdidas de memoria
                window.URL.revokeObjectURL(url);
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al descargar el paquete')
            } finally {
                this.downloadingZip.splice(this.downloadingZip.indexOf(item.IdPaquete), 1)
            }
        },

        clickCrud(action='create', item=null, index=null) {
            this.$emit('click:crud', { action, item, index })
        },

        updateItem({action, item, index}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdFuaAtencion == item.IdFuaAtencion)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdFuaAtencion == item.IdFuaAtencion)
                this.items.splice(foundIndex, 1, item)
            }
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    page: this.page,
                    itemsPerPage: this.itemsPerPage,
                }

                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async enviar(paquete) {
            if( !confirm(`¿Desea enviar el paquete ${paquete.Nombre}?`) ) return
            try {
                this.sending = paquete.IdPaquete
                const {data} = await this.form.post(`${this.apiResource}/${paquete.IdPaquete}/enviar`)
                const res = data.data

                if(res.envio.success==false){
                    this.$toast('error', res.envio.message )
                }else {
                    this.$toast('success', res.envio.message )
                    const paqueteTmp = res.paquete
                    let index = this.items.findIndex(x => x.IdPaquete == paqueteTmp.IdPaquete)
                    this.items.splice(index, 1, paqueteTmp)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al enviar el paquete')
            } finally {
                this.sending = -1
            }
        },

        async consultar(paquete) {
            try {
                this.consulting = paquete.IdPaquete
                const {data} = await this.form.post(`${this.apiResource}/${paquete.IdPaquete}/consultar`)
                const res = data.data

                if(res.consulta.status==false){
                    this.$toast('error', res.consulta.message )
                }else {
                    this.$toast('success', res.consulta.message )
                    const paqueteTmp = res.paquete
                    let index = this.items.findIndex(x => x.IdPaquete == paqueteTmp.IdPaquete)
                    this.items.splice(index, 1, paqueteTmp)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al consultar el paquete')
            } finally {
                this.consulting = -1
            }
        },

        async eliminar(paquete) {
            if( !confirm(`¿Desea elimnar el paquete ${paquete.Nombre}?`) ) return
            try {
                this.deleting = paquete.IdPaquete
                const {data} = await this.form.delete(`${this.apiResource}/${paquete.IdPaquete}`)
                const index = this.items.findIndex(x => x.IdPaquete == paquete.IdPaquete)
                this.items.splice(index, 1);
                this.$toast('warning', 'Paquete eliminado')
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al eliminar el paquete')
            } finally {
                this.deleting = -1
            }
        },
    }
}
</script>

<style scoped>

.custom-switch >>> .v-label {
    margin-bottom: 0px !important;
}

</style>

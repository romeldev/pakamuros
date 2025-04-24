<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-spacer></v-spacer>


            <ConsultaHistoria />
        </v-card-title>
        <v-divider class="ma-0"></v-divider>

        <v-row class="ma-0">
            <v-col cols="12" sm="6">
                <v-select dense outlined
                    :items="_tiposServicios"
                    label="Tipo de servicio"
                    v-model="form.IdTipoServicio"
                    hide-details="auto"
                    :error="form.errors.has('IdTipoServicio')"
                    :error-messages="form.errors.get('IdTipoServicio')"
                    @change="() => {
                        this.form.IdServicios = null
                    }"
                    @keyup.enter="getData()"
                ></v-select>
            </v-col>
            <v-col cols="12" sm="6">
                <v-autocomplete dense outlined clearable
                    :items="_servicios"
                    label="Servicio"
                    v-model="form.IdServicioEgreso"
                    hide-details="auto"
                    :error="form.errors.has('IdServicioEgreso')"
                    :error-messages="form.errors.get('IdServicioEgreso')"
                    @keyup.enter="getData()"
                ></v-autocomplete>
            </v-col>
            <v-col cols="12" sm="6">
                <v-text-field dense outlined clearable
                    label="Fecha"
                    type="date"
                    v-model="form.FechaEgreso"
                    hide-details="auto"
                    :error="form.errors.has('FechaEgreso')"
                    :error-messages="form.errors.get('FechaEgreso')"
                    @keyup.enter="getData()"
                ></v-text-field>
            </v-col>

            <v-col cols="12" sm="6">
                    <v-text-field dense outlined
                        type="search" clearable
                        label="Buscar"
                        v-model="form.BuscarTexto"
                        hide-details="auto"
                        :error="form.errors.has('BuscarTexto')"
                        :error-messages="form.errors.get('BuscarTexto')"
                        @keyup.enter="getData()"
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
                        <template #append>
                            <v-btn icon small @click="getData" :loading="loading" color="primary" title="Aplicar filtro">
                                <v-icon>mdi-magnify</v-icon>
                            </v-btn>
                        </template>
                    </v-text-field>
                </v-col>
        </v-row>

        <v-card-text>
            <v-row dense>
                <v-col cols="12">
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-filtering
                        disable-pagination
                        disable-sort
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded mb-2 mt-2"
                    >
                        <template v-slot:[`item.SyncStatus`]="{ item }" >
                            <sync-status :text="item.SyncStatus" />
                        </template>
                        <template v-slot:[`item.FechaHoraEgreso`]="{ item }" >
                            {{ item.FechaHoraEgreso? $moment(item.FechaHoraEgreso).format('DD/MM/YYYY HH:mm'): '' }}
                        </template>
                        <template v-slot:[`item.actions`]="{ item }" >
                            <v-btn icon @click="$refs.AtencionTrama.open(item)" color="default"
                                title="Generar trama"
                            >
                                <v-icon small>mdi-code-json</v-icon>
                            </v-btn>

                            <v-btn @click="onRegister(item.IdAtencion)" color="primary" icon text small
                                :loading="saving.includes(item.IdAtencion)"
                                title="Registrar envio"
                                :disabled="!!item.IdFhirEntity"
                            >
                                <v-icon small>mdi-content-save</v-icon>
                            </v-btn>
                            <v-btn @click="onSend(item.IdAtencion)" color="orange" icon text small
                                :loading="sending.includes(item.IdAtencion)"
                                title="Enviar"
                                :disabled="!item.IdFhirEntity || item.SyncStatus == 'SENT'"
                            >
                                <v-icon small>mdi-send</v-icon>
                            </v-btn>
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
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>

        <AtencionTrama ref="AtencionTrama" />
    </v-card>
</template>

<script>
import AtencionTrama from './AtencionTrama.vue'
import SyncStatus from './SyncStatus.vue'
import ConsultaHistoria from '../ConsultaHistoria/Index.vue'
import { mapState } from 'vuex'
export default {
    components: {
        AtencionTrama,
        SyncStatus,
        ConsultaHistoria,
    },
    data() {
        return {
            icon: 'mdi-file-document-multiple',
            title: 'ATENCIONES',
            apiResource: '/fhir/renhice/atenciones',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdAtencion', align: 'center' },
                { text: 'F.Atención', value: 'FechaHoraEgreso', align: 'center' },
                { text: 'Historia ', value: 'NroHistoria', width: 100, align: 'center' },
                { text: 'Paciente', value: 'ApellidosNombres' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Estado', value: 'SyncStatus', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 200, align: 'center' },
            ],

            form: new Form({
                BuscarPor: 'NumeroHistoria',
                BuscarTexto: null,
                IdTipoServicio: 1,
                IdServicioEgreso: null,
                FechaEgreso: null,
            }),


            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
            ],

            sending: [],
            saving: [],

            meta: {
                estados: []
            },
            loadedMeta: false,
            loadingMeta: false,
        }
    },

    mounted() {
        this.getMeta()
        this.getData()
    },

    computed: {
        ...mapState({
            tiposServicios: state => state.repo.maestras.tiposServicios || [],
            servicios: state => state.repo.maestras.servicios || [],
        }),

        _tiposServicios() {
            return this.tiposServicios.filter(x => [1,2,3].includes(x.IdTipoServicio))
        },

        _servicios() {
            return this.servicios.filter(x => x.IdTipoServicio == this.form.IdTipoServicio)
        },
    },

    methods: {

        randomStatus() {
            const statuses = ['PENDING', 'PROCESSING', 'SENT', 'ERROR']
            return statuses[Math.floor(Math.random() * statuses.length)]
        },

        clickCrud(action='create', item=null){
            this.$emit('click:crud',{action, item})
        },

        async getData(resetPage=true) {
            if(resetPage) this.page = 1
            try {
                this.loading = true
                const params = {
                    ...this.form.data(),
                    itemsPerPage: this.itemsPerPage,
                    page: this.page,
                }
                const {data} = await axios.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onRegister(idAtencion) {
            try {
                this.saving.push(idAtencion)
                const {data} = await axios.post(`${this.apiResource}/${idAtencion}/register`)
                if(data.data) {
                    const fhirEntity = data.data
                    let item = this.items.find(x => x.IdAtencion == idAtencion)
                    if(item) {
                        item.IdFhirEntity = fhirEntity.id
                        item.SyncStatus = fhirEntity.syncStatus
                        this.$toast('success', 'Registro de envio exitoso')
                    }
                }else {
                    this.$toast('error', 'Ocurrió un error al registrar el envio')
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al registrar el envio')
            } finally {
                this.saving = this.saving.filter(x => x != idAtencion)
            }
        },

        async onSend(idAtencion) {
            try {
                this.sending.push(idAtencion)
                const {data} = await axios.post(`${this.apiResource}/${idAtencion}/send`)
                const response = data.data
                if(response.success) {
                    const fhirEntity = response.fhirEntity
                    let item = this.items.find(x => x.IdAtencion == idAtencion)
                    if(item) {
                        item.IdFhirEntity = fhirEntity.id
                        item.SyncStatus = fhirEntity.syncStatus
                        this.$toast('success', 'Atención enviada!')
                    }
                }else {
                    this.$toast('error', 'Ocurrió un error al enviar la atención')
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al enviar la atención')
            } finally {
                this.sending = this.sending.filter(x => x != idAtencion)
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaContrareferenciaList',
                }
                const {data} = await this.form.get('/refcon/common', {params})
                this.meta = data.data
                this.loadedMeta = true

                //agregar un estado al inicio
                this.meta.estados.unshift({IdEstado: null, Descripcion: 'TODOS'})
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al obtener los meta datos')
            } finally {
                this.loadingMeta = false
            }
        },

        onReport(id) {
            window.open(`/reporte/hoja-contrareferencia/${id}`, '_blank')
        },
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>

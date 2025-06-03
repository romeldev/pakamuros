<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left color="refcon">{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('Contrareferencias', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
            <v-btn small color="primary"
                @click="$refs.RecibirReferenciaPaciente.open()"
            >
                <v-icon left>mdi-hand-extended</v-icon>
                Recibir Referencia Paciente
            </v-btn>
            <v-btn small color="primary" class="ml-2"
                @click="$refs.RecibirCita.open()"
            >
                <v-icon left>mdi-calendar-clock-outline</v-icon>
                Registra Cita
            </v-btn>
            <v-btn small color="primary" class="ml-2"
                @click="$refs.ReferidosEnviados.open()"
            >
                <v-icon left>mdi-inbox-arrow-up</v-icon>
                Referidos Enviados
            </v-btn>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="5" lg="4">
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
                            <div style="width: 140px;">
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
                <v-col cols="10" sm="5" md="4" lg="3">
                    <v-select dense outlined clearable
                        :items="meta.estados"
                        item-value="IdEstado"
                        item-text="Descripcion"
                        label="Estado"
                        v-model="form.IdEstado"
                        hide-details="auto"
                        :error="form.errors.has('IdEstado')"
                        :error-messages="form.errors.get('IdEstado')"
                        @change="getData()"
                    >
                        <template v-slot:selection="{item}">
                            <v-chip small :color="`${item.Color}`" dark>
                                {{ item.Descripcion }}
                            </v-chip>
                        </template>

                        <template v-slot:item="{item}">
                            <v-list-item-content>
                                <v-list-item-title>
                                    <v-chip small :color="`${item.Color}`" dark>
                                        {{ item.Descripcion }}
                                    </v-chip>
                                </v-list-item-title>
                            </v-list-item-content>
                        </template>
                    </v-select>
                </v-col>
                <v-col cols="2" sm="1" md="1" class="text-left">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
                </v-col>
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
                        <template v-slot:[`item.Estado`]="{ item }" >
                            <v-chip x-small :color="item.Estado.Color" dark>{{ item.Estado.Descripcion }}</v-chip>
                        </template>

                        <template v-slot:[`item.EsEmergencia`]="{ item }" >
                            <v-icon small v-if="item.EsEmergencia" color="success">mdi-check</v-icon>
                        </template>

                        <template v-slot:[`item.actions`]="{ item, index }" >

                            <v-btn @click="enviar(item.IdSolicitud)" color="orange" dark icon small
                                :loading="sending.includes(item.IdSolicitud)"
                                v-if="item.Estado.IdEstado==1"
                                title="Enviar"
                            >
                                <v-icon small>mdi-send</v-icon>
                            </v-btn>

                            <v-btn @click="$showDoc(item.IdDocumento)" color="#B51308" dark icon small
                                v-if="item.IdDocumento"
                                title="Hoja de contrareferencia"
                            >
                                <v-icon>mdi-file-pdf-box</v-icon>
                            </v-btn>

                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                        v-if="$canItem('Contrareferencias', 'Consultar') || $canItem('Contrareferencias', 'Modificar') || $canItem('Contrareferencias', 'Eliminar')"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="onReport(item.IdSolicitud)" v-if="$canItem('Contrareferencias', 'Consultar')">
                                        <v-list-item-title class="primary--text">
                                                    <v-icon small class="primary--text" left>mdi-file</v-icon>
                                                    Reporte
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Contrareferencias', 'Consultar')">
                                        <v-list-item-title>
                                                    <v-icon small left>mdi-eye</v-icon>
                                                    Ver
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Contrareferencias', 'Modificar') && !item.IsSent">
                                        <v-list-item-title class="success--text">
                                                    <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                                    Editar
                                                </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Contrareferencias', 'Eliminar') && !item.IsSent">
                                        <v-list-item-title class="error--text">
                                                    <v-icon small class="error--text" left>mdi-delete</v-icon>
                                                    Eliminar
                                                </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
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
        <ReferidosEnviados ref="ReferidosEnviados" />
        <RecibirCita ref="RecibirCita" />
        <RecibirReferenciaPaciente ref="RecibirReferenciaPaciente" />
    </v-card>
</template>

<script>
import ReferidosEnviados from '../Bandeja/ReferidosEnviados.vue'
import RecibirCita from '../RecibirCita/RecibirCita.vue'
import RecibirReferenciaPaciente from '../RecibirReferenciaPaciente/RecibirReferenciaPaciente.vue'

export default {
    components:{
        ReferidosEnviados,
        RecibirCita,
        RecibirReferenciaPaciente
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'REFERENCIAS',
            apiResource: '/refcon/referencias',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdSolicitud', align: 'center' },
                { text: 'N°', value: 'Numero', align: 'center' },
                { text: 'N° Cuenta', value: 'IdCuenta', align: 'center' },
                { text: 'F. Registro', value: 'Registro', align: 'center' },
                // { text: 'Enviado', value: 'Enviado' },
                { text: 'IPRESS Destino', value: 'IpressDestino' },
                { text: 'UPSS Destino', value: 'UpssDestino' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Edad', value: 'Edad', width: 100, align: 'center' },
                { text: 'Responsable', value: 'Responsable' },
                { text: 'Condición', value: 'Condicion' },
                { text: 'Tipo Servicio', value: 'TipoServicio.text', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Acciones', value: 'actions', width: 80, align: 'center' },
            ],

            form: new Form({
                BuscarPor: 'Numero',
                BuscarTexto: null,
                IdEstado: null,
            }),


            items: [],
            itemsPerPage: 10,
            pageCount: 0,
            page: 1,

            filtros: [
                { text: 'Número', value: 'Numero' },
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
                // { text: 'N° Archivo', value: 'NumeroArchivo' },
            ],

            sending: [],
            querying: [],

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

    methods: {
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

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
                //this.getData()
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdSolicitud == item.IdSolicitud)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdSolicitud == item.IdSolicitud)
                this.items.splice(foundIndex, 1, item)
            } else if(action=='send'){
                const foundIndex = this.items.findIndex(x => x.IdSolicitud == item.IdSolicitud)
                this.items.splice(foundIndex, 1, item)
                //if(index >= 0)this.items[index]['Estado'] = item.Estado;
            }
        },

        async enviar(IdSolicitud) {
            try {
                this.sending.push(IdSolicitud)
                const {data} = await axios.post(`${this.apiResource}/${IdSolicitud}/send`)
                const envio = data.send
                const referencia = data.referencia
                if(envio.success) {
                    this.$toast('success', envio.message ?? 'Registro satisfactorio')
                    const index = this.items.findIndex(x => x.IdSolicitud == referencia.IdSolicitud)
                    this.items.splice(index, 1, referencia)
                }else {
                    const error = this.getErrors(envio.data ?? '')
                    this.$toast('warning', envio.message+'<br>'+error)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al enviar la referencia')
            } finally {
                this.sending = this.sending.filter(x => x != IdSolicitud)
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
            window.open(`/reporte/hoja-referencia/${id}`, '_blank')
        },

        getErrors(data){
            if(Array.isArray(data) &&
                data.every(e => typeof e === 'object' && e !== null)){
                    const items = data.map(e => `<li>${e.error}</li>`).join('')
                    return `<ul>${items}</ul>`
            }
            return data
        }
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>

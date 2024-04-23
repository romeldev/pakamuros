<template>
    <v-card outlined>
        <v-card-title class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small icon color="primary" class="ml-3"
                @click="clickCrud()"
                v-if="$canItem('Contrareferencias', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="pa-0">

            <v-row class="pa-3">
                <v-col cols="12" sm="6" md="4">
                    <v-text-field dense outlined
                        type="search"
                        placeholder="Buscar filtro"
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
                                    placeholder="Filtro"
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
                <v-col cols="12" sm="6" md="4">
                    <v-select dense outlined clearable
                        :items="meta.estados"
                        item-value="IdEstado"
                        item-text="Descripcion"
                        placeholder="Estado"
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
            </v-row>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-filtering
                disable-pagination
                disable-sort
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip x-small :color="item.Estado.Color" dark>{{ item.Estado.Descripcion }}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >

                    <v-btn icon small color="warning" @click="onSignature(item.IdDocumento)">
                        <v-icon small>mdi-draw</v-icon>
                    </v-btn>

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
                        <v-list class="py-0" dense>
                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Contrareferencias', 'Consultar')">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Contrareferencias', 'Modificar')">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <!-- <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Contrareferencias', 'Eliminar') && item.Estado.IdEstado==1"> -->
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Contrareferencias', 'Eliminar')">
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                        </v-list>
                    </v-menu>
                </template>
            </v-data-table>
        </v-card-text>
        <v-card-actions>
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
        </v-card-actions>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-table',
            title: 'CONTRAREFERENCIAS',
            apiResource: '/refcon/contrareferencias',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdSolicitud' },
                { text: 'N°', value: 'NroContrareferencia' },
                { text: 'Registro', value: 'Registro' },
                { text: 'Enviado', value: 'Enviado' },
                { text: 'Estab. Destino', value: 'EstabDestino' },
                { text: 'Servicio Destino', value: 'ServicioDestino' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Edad', value: 'Edad' },
                { text: 'Responsable', value: 'Responsable' },
                { text: 'Condición', value: 'Condicion' },
                { text: 'Calificación', value: 'Calificacion' },
                { text: 'Estado', value: 'Estado' },
                { text: '', value: 'actions', width: 160, align: 'right' },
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
                { text: 'Numero', value: 'Numero' },
                { text: 'Cuenta', value: 'NroCuenta' },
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
        async onSignature(IdDocumento) {
            // generar orden para firmar
            const params = {
                docs: [IdDocumento],
            }
            const data = await axios.post('/api/firma/order-to-sign', params)


            console.log(data);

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

        updateItem({action, item}){
            if(action=='create'){
                this.items.unshift(item)
            } else if(action=='delete'){
                const foundIndex = this.items.findIndex(x => x.IdSolicitud == item.IdSolicitud)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdSolicitud == item.IdSolicitud)
                this.items.splice(foundIndex, 1, item)
            }
        },

        async enviar(IdSolicitud) {
            try {
                this.sending.push(IdSolicitud)
                const {data} = await axios.put(`${this.apiResource}/${IdSolicitud}/enviar`)
                const envio = data.data
                if(envio.success) {
                    this.$toast('success', envio.message)
                    const index = this.items.findIndex(x => x.IdSolicitud == envio.solicitud.IdSolicitud)
                    this.items.splice(index, 1, envio.solicitud)
                }else {
                    this.$toast('error', envio.message)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al enviar la contrareferencia')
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
    }
}
</script>

<style scoped>
    .input-prepend >>> .v-input__prepend-outer {
        margin-top: 0px !important;
    }
</style>

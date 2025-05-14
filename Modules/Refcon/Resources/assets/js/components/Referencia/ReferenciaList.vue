<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{icon}}</v-icon>
            <b>{{ title }}</b>
            <v-btn small icon color="primary" class="ml-1"
                @click="clickCrud()"
                v-if="$canItem('Referencias', 'Agregar')"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>

            <v-spacer></v-spacer>
        </v-card-title>
        <v-divider class="ma-0"></v-divider>
        <v-card-text>
            <v-row dense>
                <v-col cols="12" sm="6" md="5" lg="4">
                    <v-text-field dense outlined
                        type="search"
                        label="Buscar filtro"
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
                <v-col cols="2" sm="1" md="1">
                    <v-btn fab small class="primary" @click="getData()"><v-icon>mdi-magnify</v-icon></v-btn>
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
                    
                    <v-btn @click="estadoReferencia(item.IdReferencia)" color="info" dark icon small
                        :loading="querying.includes(item.IdReferencia)"
                        v-if="item.IdReferenciaRefcon"
                        title="Consulta estado"
                    >
                        <v-icon small>mdi-reload</v-icon>
                    </v-btn>

                    <v-btn @click="enviar(item.IdReferencia)" color="orange" dark icon small
                        :loading="sending.includes(item.IdReferencia)"
                        v-if="!item.IdReferenciaRefcon"
                        title="Enviar"
                    >
                        <v-icon small>mdi-send</v-icon>
                    </v-btn>

                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small
                                v-bind="attrs"
                                v-on="on"
                                v-if="$canItem('Referencias', 'Consultar') || $canItem('Referencias', 'Modificar') || $canItem('Referencias', 'Eliminar')"
                            >
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list class="py-0" dense>
                            <v-list-item @click="clickCrud('show', item, index )" v-if="$canItem('Referencias', 'Consultar')">
                                <v-list-item-title>Ver</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('edit', item, index )" v-if="$canItem('Referencias', 'Modificar')">
                                <v-list-item-title>Editar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="clickCrud('delete', item, index )" v-if="$canItem('Referencias', 'Eliminar') && !item.IdReferenciaRefcon">
                                <v-list-item-title>Eliminar</v-list-item-title>
                            </v-list-item>
                            <v-list-item @click="verReporte(item)" v-if="$canItem('Referencias', 'Consultar')">
                                <v-list-item-title>Reporte</v-list-item-title>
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
            title: 'REFERENCIAS',
            apiResource: '/refcon/referencias',
            loading: false,

            headers: [
                { text: 'ID', value: 'IdReferencia' },
                { text: 'N° Cuenta', value: 'IdCuenta' },
                { text: 'Fecha', value: 'FechaHora' },
                { text: 'N° Historia Clínica', value: 'NroHistoria' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'E.Origen', value: 'EstabOrigen' },
                { text: 'E.Destino', value: 'EstabDestino' },
                { text: 'Servicio', value: 'DescServicioDestino' },
                { text: 'Especialidad', value: 'Especialidad' },
                { text: 'Estado', value: 'Estado', width: 100, align: 'center'  },
                { text: 'Numero', value: 'Numero' },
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
        verReporte(item) {
            window.open(`/refcon/referencias/${item.IdReferencia}/reporte`, '_blank')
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
                const foundIndex = this.items.findIndex(x => x.IdReferencia == item.IdReferencia)
                this.items.splice(foundIndex, 1)
            } else if(action=='edit'){
                const foundIndex = this.items.findIndex(x => x.IdReferencia == item.IdReferencia)
                this.items.splice(foundIndex, 1, item)
            }
        },

        async enviar(IdReferencia) {
            try {
                this.sending.push(IdReferencia)

                const {data} = await axios.post(`${this.apiResource}/${IdReferencia}/enviar`)

                if(data.success) {
                    this.$toast('success', data.message)
                    const index = this.items.findIndex(x => x.IdReferencia == data.referencia.IdReferencia)
                    this.items.splice(index, 1, data.referencia)
                }else {
                    this.$toast('error', data.message)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al enviar la referencia')
            } finally {
                this.sending = this.sending.filter(x => x != IdReferencia)
            }
        },

        async estadoReferencia(IdReferencia) {
            try {
                this.querying.push(IdReferencia)
                const {data} = await axios.post(`${this.apiResource}/${IdReferencia}/estado-referencia`)
                if(data.success) {
                    this.$toast('success', data.message)
                    const index = this.items.findIndex(x => x.IdReferencia == data.referencia.IdReferencia)
                    this.items.splice(index, 1, data.referencia)
                }else {
                    this.$toast('error', data.message)
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al consultar el estado de la referencia')
            } finally {
                this.querying = this.querying.filter(x => x != IdReferencia)
            }
        },

        async getMeta() {
            try {
                this.loadingMeta = true
                const params = {
                    service: 'getMetaReferenciaList',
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

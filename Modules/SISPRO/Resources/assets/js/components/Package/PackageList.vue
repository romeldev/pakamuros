<template>
    <v-card class="elevation-0">
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
                    <b>{{ title }}</b>
                    <v-btn small icon color="primary" class="ml-1"
                        @click="clickCrud()">
                        <v-icon>mdi-plus</v-icon>
                    </v-btn>
            <v-spacer></v-spacer>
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
                        label="Fecha Registro"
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
                    <v-data-table
                        :headers="headers"
                        :items="items"
                        disable-sort
                        disable-filtering
                        disable-pagination
                        hide-default-footer
                        :loading="loading"
                        class="elevation-2 rounded mt-2"
                    >
                        <template v-slot:[`item.FechaRegistro`]="{ item }" >
                            {{ $moment(item.FechaRegistro).format('DD/MM/YYYY HH:mm') }}
                        </template>
                        <template v-slot:[`item.CheckStatus`]="{ item }" >
                            <CheckStatus :value="item.CheckStatus" />
                        </template>

                        <template v-slot:[`item.Proceso`]="{ item }" >
                            <PackageProcessStatus :code="item.CheckResponse?.data?.proceso?.codigo || ''" />
                        </template>

                        <template v-slot:[`item.Observados`]="{ item }" >
                            {{ item.CheckResponse?.data?.carga?.observada || ''}}
                        </template>

                        <template v-slot:[`item.opciones`]="{ item }" >
                            <v-btn @click="onSend(item)" small
                                icon
                                title="Enviar"
                                :loading="sending.includes(item.IdPaquete)"
                                v-if="item.SentStatus!=='OK'"
                            >
                                <v-icon small color="#00609A">mdi-send</v-icon>
                            </v-btn>

                            <v-btn @click="onCheck(item)" small
                                icon
                                title="Consultar"
                                :loading="checking.includes(item.IdPaquete)"
                                v-if="item.SentStatus==='OK'"
                            >
                                <v-icon small>mdi-reload</v-icon>
                            </v-btn>

                            <v-btn @click="onDownloadFrames(item)" small
                                icon
                                title="Tramas"
                                color="yellow darken-4"
                                :loading="donwloading.includes(item.IdPaquete)"
                            >
                                <v-icon small>mdi-zip-box</v-icon>
                            </v-btn>
                            <v-btn @click="$refs.PackageInfo.open(item.IdPaquete)" small
                                icon
                                title="Detalle"
                                color="info"
                            >
                                <v-icon small>mdi-information-outline</v-icon>
                            </v-btn>

                            <v-menu offset-y v-if="$canItem('SisPaquetes', 'Consultar') || $canItem('SisPaquetes', 'Modificar') || $canItem('SisPaquetes', 'Eliminar')">
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list dense>
                                    <v-list-item @click="clickCrud('show', item)" v-if="$canItem('SisPaquetes', 'Consultar')">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item)" v-if="$canItem('SisPaquetes', 'Modificar') && item.SentStatus!=='OK'">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item)" v-if="$canItem('SisPaquetes', 'Eliminar') && item.SentStatus!=='OK'">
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
                    <v-pagination
                        v-model="page"
                        :length="pageCount"
                        total-visible="7"
                        @input="getData(false)"
                    ></v-pagination>
                </v-col>
            </v-row>
        </v-card-text>


        <PackageInfo ref="PackageInfo" />
    </v-card>
</template>

<script>
import CheckStatus from './CheckStatus.vue'
import PackageInfo from './PackageInfo.vue'
import PackageProcessStatus from './PackageProcessStatus.vue'
export default {
    components: {
        PackageInfo,
        CheckStatus,
        PackageProcessStatus,
    },
    data() {
        return {
            icon: 'mdi-package',
            title: 'PAQUETES',
            loading: false,
            apiResource: '/sis/v2/packages',

            form: new Form({
                FechaRegistro: this.$moment().format('YYYY-MM-DD'),
                NombrePaquete: null,
            }),

            headers: [
                { text: 'ID', value: 'IdPaquete', width: 60, align: 'center' },
                { text: 'REGISTRO', value: 'FechaRegistro', align: 'center', width: 150  },
                { text: 'PERIODO', value: 'Periodo', width: 100, align: 'center' },
                { text: 'PAQUETE', value: 'Nombre', align: 'center' },
                { text: 'ATENCIONES', value: 'Atenciones', align: 'center'},
                { text: 'ENVÍO', value: 'SentStatus', align: 'center', width: 150 },
                { text: 'CONSULTA', value: 'CheckStatus', align: 'center', width: 150 },
                { text: 'PROCESO', value: 'Proceso', align: 'center', width: 150 },
                { text: 'OBS', value: 'Observados', align: 'center' },
                { text: 'DIGITADOR', value: 'Digitador' },
                { text: 'Acciones', value: 'opciones', align: 'center', width: 200 },
            ],


            items: [],
            page: 1,
            pageCount: 0,
            itemsPerPage: 10,

            sending: [],
            deleting: [],
            checking: [],
            donwloading: [],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async onDownloadFrames(item) {
            try {
                this.donwloading.push(item.IdPaquete)
                const res = await axios.post(`${this.apiResource}/${item.IdPaquete}/download`, {}, {responseType: 'blob'})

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
                this.donwloading.splice(this.donwloading.indexOf(item.IdPaquete), 1)
            }
        },

        clickCrud(action='create', item=null) {
            this.$emit('click:crud', { action, item})
        },

        updateItem({action, item}){
            if(action=='create'){
                this.getData()
            } else if(action=='delete'){
                this.getData()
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

        async onSend(paquete) {
            if( !confirm(`¿Desea enviar el paquete ${paquete.Nombre}?`) ) return
            try {
                this.sending.push(paquete.IdPaquete)
                const {data} = await this.form.post(`${this.apiResource}/${paquete.IdPaquete}/send`)

                if(data.SentStatus == 'OK'){
                    var item = this.items.find(x => x.IdPaquete == paquete.IdPaquete)
                    item.SentStatus = data.SentStatus
                    this.$toast('success', 'Paquete enviado')
                } else {
                    this.$toast('error', 'Error al enviar el paquete')
                }
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Error al enviar el paquete')
            } finally {
                this.sending.splice(this.sending.indexOf(paquete.IdPaquete), 1)
            }
        },

        async onCheck(paquete) {
            try {
                this.checking.push(paquete.IdPaquete)
                const {data} = await axios.post(`${this.apiResource}/${paquete.IdPaquete}/check`)
                var item = this.items.find(x => x.IdPaquete == paquete.IdPaquete)
                item.Finished = data.Finished
                item.CheckStatus = data.CheckStatus
                item.CheckResponse = data.CheckResponse
            } catch (error) {
                this.$toast('error', 'Error al consultar el paquete')
            } finally {
                this.checking.splice(this.checking.indexOf(paquete.IdPaquete), 1)
            }
        },

        async onDelete(paquete) {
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

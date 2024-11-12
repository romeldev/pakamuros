<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-title>
        <v-card-text>

            <v-row>
                <!-- Fecha -->
                <v-col cols="12" sm="4" md="3">
                    <v-text-field
                        type="date"
                        v-model="form.Fecha"
                        label="Fecha"
                        outlined
                        dense
                        @keyup.enter="getData"
                        hide-details="auto"
                    ></v-text-field>
                </v-col>
                <!-- IdTipoServicio -->
                <v-col cols="12" sm="4" md="3">
                    <v-select
                        dense
                        outlined
                        clearable
                        :items="_tiposServicios"
                        v-model="form.IdTipoServicio"
                        label="Tipo de servicio"
                        hide-details="auto"
                        @change="changeTipoServicio"
                    ></v-select>
                </v-col>
                <!-- IdServicio -->
                <v-col cols="12" sm="4" md="3">
                    <v-select
                        dense
                        outlined
                        clearable
                        :items="_servicios"
                        v-model="form.IdServicio"
                        label="Servicio"
                        hide-details="auto"
                        @change="getData"
                    ></v-select>
                </v-col>
                <!-- BuscarPor -->
                <v-col cols="12" sm="4" md="3">
                    <v-select
                        dense
                        outlined
                        clearable
                        :items="buscarPorOpciones"
                        v-model="form.BuscarPor"
                        label="Buscar por"
                        hide-details="auto"
                        @change="changeBuscarPor"
                    ></v-select>
                </v-col>
                <!-- BuscarTexto -->
                <v-col cols="12" sm="4" md="3">
                    <v-text-field
                        dense
                        outlined
                        clearable
                        type="search"
                        v-model="form.BuscarTexto"
                        :placeholder="_labelBuscarTexto"
                        hide-details="auto"
                        @search="getData"
                    ></v-text-field>
                </v-col>
                <!-- Estado -->
                <v-col cols="12" sm="4" md="3">
                    <v-select
                        dense
                        outlined
                        clearable
                        :items="estados"
                        v-model="form.Estado"
                        label="Estado"
                        @change="getData"
                    ></v-select>
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-btn color="info" @click="getData()" :loading="loading">
                        <v-icon left>mdi-magnify</v-icon>
                        Buscar
                    </v-btn>
                </v-col>
            </v-row>

            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.FechaAtencion`]="{ item }" >
                    {{ item.FechaAtencion?  $moment(item.FechaAtencion).format('DD/MM/YYYY HH:mm'): '' }}
                </template>
                <template v-slot:[`item.Paciente`]="{ item }" >
                    <label class="block">{{ `${item.NumeroHistoria} - ${item.ApellidosNombres}` }}</label>
                </template
                >
                <template v-slot:[`item.Estado`]="{ item }" >
                    <v-chip
                        :color="item.Estado.Color"
                        small
                        label
                        dark
                    >{{ item.Estado.Nombre }}</v-chip>
                </template>
     
                <template v-slot:[`item.Trama`]="{ item }" >
                    <v-btn
                        icon
                        @click="$emit('click:show-trama', item)"
                        title="Consultar trama"
                    >
                        <v-icon>mdi-code-json</v-icon>
                    </v-btn>
                </template>

                <template v-slot:[`item.actions`]="{ item }" >
                    
                    <v-btn v-if="!item.FuaJson"
                        @click="onSend(item)" icon
                        :loading="sending.includes(item.IdAtencion)"
                        title="Enviar Atención"
                        color="orange"
                    >
                        <v-icon>mdi-send</v-icon>
                    </v-btn>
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
import {mapState} from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-table',
            title: 'TRAMAS JSON',
            apiResource: '/center/tramas-json',
            loading: false,
            sending: [],
            checking: [],

            form: new Form({
                Fecha: null,
                IdTipoServicio: 1,
                IdServicio: null,
                BuscarPor: null,
                BuscarTexto: null,
            }),

            headers: [
                { text: 'Fecha', value: 'FechaAtencion' },
                { text: 'Cuenta', value: 'IdCuenta' },
                // { text: 'Historia', value: 'NumeroHistoria' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Estado', value: 'Estado' },
                { text: 'Trama', value: 'Trama' },
                { text: 'Procesar', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            itemsPerPage: 10,
            pageCount: 0,
            page: 1,


            estados: [
                { value: '0', text: '0 = No procesado' },
                { value: '1', text: '1 = Registrado' },
                { value: '2', text: '2 = Procesando' },
                { value: '3', text: '3 = Completado' },
                { value: '4', text: '4 = Fallido' },
            ],

            buscarPorOpciones: [
                { text: 'N° Cuenta', value: 'NroCuenta' },
                { text: 'N° Historia', value: 'NumeroHistoria' },
                // { text: 'N° Archivo', value: 'NumeroArchivo' },
                { text: 'Apellidos', value: 'ApellidosNombres' },
            ],

        }
    },

    computed: {
        ...mapState({
            tiposServicios: state => state.repo.maestras.tiposServicios,
            servicios: state => state.repo.maestras.servicios,
        }),

        _tiposServicios() {
            return this.tiposServicios.filter(x => [1, 2, 3].includes(x.IdTipoServicio))
        },

        _servicios() {
            if(!this.form.IdTipoServicio) return []
            return this.servicios.filter(x => x.IdTipoServicio === this.form.IdTipoServicio)
        },

        _labelBuscarTexto() {
            return this.buscarPorOpciones.find(x => x.value === this.form.BuscarPor)?.text || 'Buscar texto'
        },
    },

    mounted() {
        this.getData()
    },

    methods: {
        changeTipoServicio() {
            this.form.IdServicio = null
            this.getData()
        },

        changeBuscarPor() {
            this.form.BuscarTexto = null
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
                const {data} = await this.form.get(`${this.apiResource}/atenciones`, {params})
                this.items = data.data
                this.pageCount = data.data.length==0? 0: data.meta.last_page
                this.loading = true
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async onSend(item) {
            try {
                this.sending.push(item.IdAtencion)
                const {data} = await this.form.post(`${this.apiResource}/${item.IdAtencion}/send`)
                const newItem = data.data




                const index = this.items.findIndex(x => x.IdAtencion === newItem.IdAtencion)
                this.items.splice(index, 1, newItem)
            } catch (error) {
                this.$toast('error', error.response?.data.message || error.message)
            } finally {
                this.sending = this.sending.filter(x => x != item.IdAtencion)
            }
        },

        async onCheckStatus(item) {
            try {
                this.checking.push(item.IdFua)
                const {data} = await this.form.post(`${this.apiResource}/${item.IdFua}/check-status`)

                const result = data.responsePayload.data[0] || null;

                if(item.FuaJson?.Guid === result?.guid) {
                    this.$toast('success', `El estado del FUA <b>${item.Formato}</b> es <b>${result.idEstado}</b>`)
                    const index = this.items.findIndex(x => x.IdFua === data.item.IdFua)
                    this.items.splice(index, 1, data.item)
                } else {
                    this.$toast('error', `No se puedo consultar el estado del fua <b>${item.Formato}</b>`)
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.checking = this.checking.filter(x => x != item.IdFua)
            }
        },
    }
}
</script>

<style>

</style>
<template>
    <v-card outlined>
        <v-card-title>
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
        </v-card-title>
        <v-card-text>

            <v-row>
                <v-col cols="12" sm="4" md="3">
                    <v-text-field
                        type="date"
                        v-model="form.Fecha"
                        label="Fecha"
                        outlined
                        dense
                        @keyup.enter="getData"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-text-field
                        type="search"
                        v-model="form.Servicio"
                        label="Servicio"
                        outlined
                        dense
                        @search="getData"
                    ></v-text-field>
                </v-col>
                <v-col cols="12" sm="4" md="3">
                    <v-select
                        clearable
                        :items="estados"
                        v-model="form.Estado"
                        label="Estado"
                        outlined
                        dense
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
                <template v-slot:[`item.Filiacion`]="{ item }" >
                    <label class="block">{{ item.Filiacion }}</label>
                </template>
                <template v-slot:[`item.FuaJson`]="{ item }" >
                    <div v-if="item.FuaJson">
                        {{ item.FuaJson.Guid }}
                    </div>
                </template>
                <template v-slot:[`item.FuaJson.Status`]="{ item }" >
                    {{ item.FuaJson?.Status || 'N' }}
                </template>
                <template v-slot:[`item.Trama`]="{ item }" >
                    <v-btn
                        icon
                        @click="$refs.ConsultaTrama.open(item)"
                        title="Consultar trama"
                    >
                        <v-icon>mdi-code-json</v-icon>
                    </v-btn>
                </template>

                <template v-slot:[`item.actions`]="{ item }" >
                    
                    <v-btn v-if="!item.FuaJson"
                        @click="onSend(item)" icon
                        :loading="sending.includes(item.IdFua)"
                        title="Enviar FUA"
                        color="orange"
                    >
                        <v-icon>mdi-send</v-icon>
                    </v-btn>
                    <v-btn v-else
                        @click="onCheckStatus(item)" icon
                        :loading="checking.includes(item.IdFua)"
                        title="Verificar estado"
                        color="green"
                    >
                        <v-icon>mdi-progress-download</v-icon>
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

        <ConsultaTrama ref="ConsultaTrama" />
    </v-card>
</template>

<script>
import ConsultaTrama from './ConsultaTrama.vue';
export default {
    components: {
        ConsultaTrama,
    },

    data() {
        return {
            icon: 'mdi-table',
            title: 'FUA - ATENCIONES',
            apiResource: '/api/center/fuas-json',
            loading: false,
            sending: [],
            checking: [],

            form: new Form({
                Fecha: null,
                Servicio: null,
                IdFua: null,
            }),

            headers: [
                { text: 'ID', value: 'IdFua' },
                { text: 'Fecha', value: 'FechaAtencion' },
                { text: 'Formato', value: 'Formato' },
                { text: 'Trama', value: 'Trama' },
                { text: 'Servicio', value: 'CodigoPrestacion' },
                { text: 'Filiacion', value: 'Filiacion' },
                { text: 'Envio', value: 'FuaJson' },
                { text: 'Estado', value: 'FuaJson.Status' },
                { text: 'Procesar', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            itemsPerPage: 25,
            pageCount: 0,
            page: 1,


            estados: [
                { value: 'N', text: 'N = No procesado' },
                { value: 'E', text: 'E = Enviado' },
                { value: 'R', text: 'R = Recibido' },
            ],

        }
    },

    mounted() {
        this.getData()
    },

    methods: {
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
                this.sending.push(item.IdFua)
                const {data} = await this.form.post(`${this.apiResource}/${item.IdFua}/send`)

                const result = data.responsePayload || null;

                if(data.responseCode===200 && result.success === true && result.data?.guid) {
                    this.$toast('success', result.mensaje[0])
                    const index = this.items.findIndex(x => x.IdFua === data.item.IdFua)
                    this.items.splice(index, 1, data.item)
                } else {
                    if(result?.mensaje) {
                        if(result?.data?.errores) {
                            this.$toast('error', result.data.errores)
                        }else {
                            this.$toast('error', result.mensaje)
                        }
                    }else {
                        this.$toast('error', `No se puedo enviar el FUA <b>${item.Formato}</b>`)
                    }
                }
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.sending = this.sending.filter(x => x != item.IdFua)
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
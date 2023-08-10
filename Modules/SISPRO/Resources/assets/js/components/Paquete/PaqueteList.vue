<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>

            <v-btn x-small color="primary" rounded @click="clickCrud()">
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0">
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
                    {{ item.FechaAtencion | moment('DD/MM/YYYY HH:mm') }}
                </template>
                <template v-slot:[`item.FechaRegistro`]="{ item }" >
                    {{ item.FechaRegistro | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.EstadoEnvio`]="{ item }" >
                    <v-chip x-small dark
                        :color="`#${item.EstadoEnvio.Color}`"
                    >{{item.EstadoEnvio.Descripcion}}</v-chip>

                </template>

                <template v-slot:[`item.opciones`]="{ item }" >
                    <v-btn @click="enviar(item)" small icon color="orange" title="Enviar">
                        <v-icon small>mdi-send</v-icon>
                    </v-btn>
                    <v-btn @click="eliminar(item)" small icon color="error" title="Eliminar">
                        <v-icon small>mdi-delete-outline</v-icon>
                    </v-btn>
                    <v-btn @click="consultar(item)" small icon color="success" title="Consultar">
                        <v-icon small>mdi-reload</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    data() {
        return {
            icon: 'mdi-package',
            title: 'PAQUETES',
            loading: false,
            apiResource: '/sis/paquetes',

            form: new Form({

            }),

            headers: [
                { text: 'NRO', value: 'IdPaquete' },
                { text: 'PERIODO', value: 'Periodo' },
                { text: 'PAQUETE', value: 'Nombre' },
                { text: 'F.ENVIO', value: 'FechaEnvio' },
                { text: 'ENVIADOS', value: 'CantATE' },
                { text: 'OPCIONES', value: 'opciones', align: 'center'  },
                { text: 'ESTADO', value: 'EstadoEnvio' },
                { text: 'F.RPTA', value: 'FechaConsulta' },
                { text: 'PROCESO', value: 'PasoEstado' },
                { text: 'RECEPCIONADO', value: 'AteCargadas' },
                { text: 'CONSOLIDADO', value: 'AteConsolidadas' },
                { text: 'PRODUCCION', value: 'AteProduccion' },
                { text: 'OBSERVADOS', value: 'AteObservadas' },
                { text: 'DUPLICADOS', value: 'AteDuplicadas' },
            ],

            items: [],
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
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

        async getData() {
            try {
                this.loading = true
                const params = {

                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                this.items = data.data
                this.loading = true
            } catch (error) {
                console.log(error)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async enviar(paquete) {
            try {
                this.sending = paquete.IdPaquete
                const {data} = await this.form.post(`${this.apiResource}/${paquete.IdPaquete}/enviar`)
                this.items = data.data
                this.loading = true
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al enviar el paquete')
            } finally {
                this.sending = -1
            }
        },

        async consultar(paquete) {
            try {
                this.sending = paquete.IdPaquete
                const {data} = await this.form.post(`${this.apiResource}/${paquete.IdPaquete}/consultar`)
                this.items = data.data
                this.loading = true
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al enviar el paquete')
            } finally {
                this.sending = -1
            }
        },

        async eliminar(paquete) {
            try {
                this.sending = paquete.IdPaquete
                const {data} = await this.form.delete(`${this.apiResource}/${paquete.IdPaquete}`)
                this.items = data.data
                this.loading = true
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al enviar el paquete')
            } finally {
                this.sending = -1
            }
        },
    }
}
</script>

<style>

</style>

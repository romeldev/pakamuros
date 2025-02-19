<template>
    <div>
        <v-card outlined class="ma-3">
            <v-card-subtitle class="d-flex py-1">
                <span style="padding-top: 5px;">
                    {{ title }}
                </span>
                <v-spacer></v-spacer>
            </v-card-subtitle>
            <v-divider class="ma-0"></v-divider>
            <v-card-text class="pa-0">
                <v-data-table dense
                    :headers="headers"
                    :items="items"
                    :loading="loading"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    class="elevation-2 rounded"
                >
                    <template v-slot:[`item.Fecha`]="{ item }" >
                        {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                    </template>
                    <template v-slot:[`item.Paciente`]="{ item }" >
                        {{ item.Paciente | capitalize }}
                    </template>

                    <template v-slot:[`item.Servicio`]="{ item }" >
                        {{ item.Servicio | capitalize }}
                    </template>

                    <template v-slot:[`item.Medico`]="{ item }" >
                        {{ item.Medico | capitalize }}
                    </template>

                    <template v-slot:[`item.Estado`]="{ item }" >
                        <v-chip x-small dark
                            :color="item.Estado.Color"
                        >{{item.Estado.Descripcion}}</v-chip>
                    </template>

                    <template v-slot:[`item.actions`]="{ item }" >
                        <v-btn icon color="error" @click="openConfirm(item)">
                            <v-icon>mdi-delete</v-icon>
                        </v-btn>

                        <v-btn icon @click="generaReporte(item)">
                            <v-icon>mdi-printer</v-icon>
                        </v-btn>
                    </template>
                </v-data-table>
            </v-card-text>
        </v-card>

        <!-- Dialog -->
        <v-dialog v-model="confirm.dialog" scrollable :width="confirm.width" persistent>
            <v-card outlined>
                <v-card-title>
                    <v-icon left color="warning">{{ confirm.icon}}</v-icon>
                    {{ confirm.title }}
                    <v-spacer></v-spacer>
                    <v-btn icon @click="closeConfirm()" :disabled="deleting">
                        <v-icon>mdi-close</v-icon>
                    </v-btn>
                </v-card-title>
                <v-card-text class="pb-0">
                    <div v-html="confirm.message">
                    </div>
                </v-card-text>

                <v-card-actions>
                    <v-spacer />
                    <v-btn text color="default" @click="closeConfirm()" :disabled="deleting">
                        Cancelar
                    </v-btn>
                    <v-btn text color="primary" @click="acceptConfirm()" :loading="deleting">
                        Aceptar
                    </v-btn>
                </v-card-actions>
            </v-card>
        </v-dialog>
    </div>
</template>

<script>
import { data } from 'jquery'

export default {
    props: {
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
    },

    data() {
        return {
            deleting: false,
            title: 'GENERADOS',
            headers: [
                { text: 'Cuenta', value: 'IdCuenta', align: 'center' },
                { text: 'Fecha', value: 'Fecha', align: 'center' },
                { text: 'Paciente', value: 'Paciente' },
                { text: 'Archivo', value: 'NroArchivo', align: 'center' },
                { text: 'Historia', value: 'NroHistoria', align: 'center' },
                { text: 'Estado', value: 'Estado', align: 'center' },
                { text: 'Servicio', value: 'Servicio' },
                { text: 'Atiende', value: 'Medico' },
                { text: 'Responsable', value: 'Responsable' },
                { text: 'FUA', value: 'IdFua', align: 'center' },
                { text: 'Acciones', value: 'actions', align: 'center' },
            ],

            confirm: {
                width: 360,
                dialog: false,
                title: 'Alerta',
                icon: 'mdi-alert-outline',
                message: '¿Está seguro de eliminar el registro seleccionado?',
                action: 'delete',
                data: null,
            },

        }
    },

    methods: {
        openConfirm(item) {
            this.confirm.data = JSON.parse(JSON.stringify(item))
            this.confirm.dialog = true
            this.confirm.message = `¿Está seguro de eliminar el fua seleccionado <b>(Código: ${this.confirm.data.IdFua})</b>?`
        },

        closeConfirm() {
            this.confirm.data = null
            this.confirm.dialog = false
            this.confirm.message = null
        },

        async acceptConfirm() {
            try {
                this.deleting = true
                const {data} = await axios.delete(`/sis/fuas/${this.confirm.data.IdFua}`)
                this.$emit('confirm:delete', JSON.parse(JSON.stringify(this.confirm.data)))
                this.confirm.data = null
                this.confirm.dialog = false
                this.confirm.message = null
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrió un error al eliminar el FUA')
            } finally {
                this.deleting = false
            }
        },

        generaReporte(item) {
            window.open(`/sis/fuas/${item.IdFua}/pdf`,'_blank');
        },
    }
}
</script>

<style>

</style>

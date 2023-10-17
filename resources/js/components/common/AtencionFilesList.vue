<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{ icon }}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
            <!-- Evo: {{IdEvolucion}} -->

            <v-btn x-small color="primary" rounded @click="$emit('click:crud', 'create')" v-if="$can(permissions,'Agregar')">
                <v-icon left>mdi-cloud-upload-outline</v-icon>
                Nuevo
            </v-btn>
        </v-card-subtitle>

        <v-card-text class="px-0 py-0" v-if="items.length">
            <v-data-table dense :headers="headers" :items="items" disable-sort disable-filtering disable-pagination
                hide-default-footer :loading="loading">
                <template v-slot:[`item.Fecha`]="{ item }">
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Estado`]="{ item }">
                    <v-chip x-small outlined :color="item.EstadoColor">{{ item.Estado }}</v-chip>
                </template>

                <template v-slot:[`item.actions`]="{ item, index }">
                    <v-menu offset-y>
                        <template v-slot:activator="{ on, attrs }">
                            <v-btn icon small v-bind="attrs" v-on="on">
                                <v-icon small>mdi-cog</v-icon>
                            </v-btn>
                        </template>
                        <v-list>
                            <slot name="actions" :item="item" :index="index">
                                <v-list-item @click="show(item)" v-if="$can(permissions,'Consultar')">
                                    <v-list-item-title>
                                        <v-icon left>mdi-eye</v-icon>
                                        Ver
                                    </v-list-item-title>
                                </v-list-item>
                                <v-list-item @click="clickCrud('delete', item, index)" v-if="$can(permissions,'Eliminar')">
                                    <v-list-item-title class="error--text">
                                        <v-icon left color="error">mdi-delete</v-icon>
                                        Eliminar
                                    </v-list-item-title>
                                </v-list-item>
                            </slot>
                        </v-list>
                    </v-menu>

                </template>
            </v-data-table>
            <PDFDialog ref="pdfView"></PDFDialog>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        permissions: { type: String, required: true },
        loading: { type: Boolean, default: false },
        items: { type: Array, default: () => [] },
        title: { type: String, required: true },
        icon: { type: String, required: true },
        idCuenta: {type: String/Number, required: false},
        idPuntoCarga: {type: String/Number, required: false}
    },
    data: () => ({
        apiResource: '/common/atencion-file',
        headers: [
            { text: 'Nombre', value: 'Nombre' },
            { text: 'Fecha Carga', value: 'Fecha', width: 200, align: 'center' },
            { text: '', value: 'actions', width: 50, align: 'center' },
        ],
    }),
    methods: {
        async getData() {
            try {
                this.loading = true
                const params = {
                    IdCuenta: this.idCuenta,
                    IdPuntoCarga: this.idPuntoCarga,
                }
                const { data } = await axios.get(`${this.apiResource}`, { params })
                this.items = data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },
        show(item) {
            let url = `${this.apiResource}/${item.id}`
            this.$refs.pdfView.openForm(url)
        },
        async clickCrud(event, item, index) {
            try {
                this.loading = true
                const { data } = await axios.delete(`${this.apiResource}/${item.id}`);
                this.$emit("submited");
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    },
}
</script>

<style></style>

<template>
    <v-card outlined>
        <v-card-subtitle>
            <v-icon left v-if="icon">{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>

        <v-data-table dense
            :headers="headers"
            :items="items"
            disable-sort
            disable-filtering
            disable-pagination
            hide-default-footer
            :loading="loading"
        >
            <template v-slot:[`item.Prorenata`]="{ item }" >
                <input type="number"
                    v-model="item.Prorenata"
                    :class="{
                        'input-cell': true,
                        'input-invalid': form.errors.has(`detalles.${index}.Prorenata`)
                    }"
                    :title="form.errors.get(`detalles.${index}.Prorenata`) || '' "
                    :disabled="item.IdEstadoRecetaDetalle!=2"
                >
            </template>
        </v-data-table>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-pill',
            title: 'ADMINISTRACION DE MEDICAMENTOS',
            loading: false,
            headers: [
                { text: 'Nombre', value: 'Item' },
                { text: 'Prorenata', value: 'Prorenata', width: 120 },
                { text: 'Estado', value: 'EstadoRecetaDetalle' },
            ],

            form: new Form(),

            items: []
        }
    },

    methods: {
        async getData(IdCuenta, IdVisita){
            try {
                this.loading = true
                const params = {
                    IdVisita: IdVisita
                }
                const {data} = await this.form.get(`/emergencia/atenciones/${IdCuenta}/visitas-enfermeria/admin/medicamentos`, {params})
                this.items = data.data
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        }
    }
}
</script>

<style scoped>
    .input-cell {
        width: 100% !important;
        outline: 0 !important;

        text-align-last:center !important;
    }

    .input-cell:focus {
        border: solid;
        border-width: 1px !important;
        border-color: #2B81D6 !important
    }

    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>

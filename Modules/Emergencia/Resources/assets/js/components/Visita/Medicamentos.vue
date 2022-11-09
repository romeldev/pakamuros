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
        ></v-data-table>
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
                { text: 'Código', value: 'Codigo' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Médico', value: 'Empleado' },
                { text: 'Cantidad', value: 'CantidadPedida', align: 'center' },
            ],

            form: new Form(),

            items: []
        }
    },

    mounted() {
        this.getData()
    },

    methods: {
        async getData(IdCuenta, IdVisita){
            try {
                this.loading = true
                const params = {
                    IdCuenta,
                    IdVisita
                }
                const {data} = await this.form.get(`/emergencia/atenciones/1/visitas/admin/medicamentos`, {params})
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

<style>

</style>

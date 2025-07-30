<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon size="20" left>{{icon}}</v-icon>
            {{ title }}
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
                height="300px"
            >
                <template v-slot:[`item.Sort`]="{ item, index }" >
                    <v-icon @click="moveItem('up', item, index)" :disabled="index==0">mdi-arrow-up-thin</v-icon>
                    <v-icon @click="moveItem('down', item, index)" :disabled="index+1>=items.length">mdi-arrow-down-thin</v-icon>
                </template>

                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm') }}
                </template>

                <template v-slot:[`item.Actions`]="{ item, index }">
                    <v-btn small icon :disabled="readonly">
                        <v-icon color="error" @click="removeItem(item, index)" small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>

            <error-message :message="form.errors.get('Diagnosticos')" class="ml-2" />
        </v-card-text>
    </v-card>
</template>

<script>
export default {

    props: {
        items: { type: Array, default: () => [] },
        loading: { type: Boolean, default: false },
        form: { type: Object },
        readonly: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-loupe',
            title: 'DIAGNÓSTICOS',

            headers: [
                { text: 'Ordenar', value: 'Sort', width: 100, align: 'center' },
                { text: 'Número', value: 'NumeroDx', width: 100, align: 'center' },
                { text: 'Código', value: 'CodigoDx', width: 100, align: 'center' },
                { text: 'Descripción', value: 'Descripcion' },
                { text: 'Tipo', value: 'TipoDPR', width: 100, align: 'center' },
                { text: 'I/E', value: 'TipoIE', width: 100, align: 'center' },
                { text: 'Acciones', value: 'Actions', width: 60, align: 'center' },
            ],
        }
    },

    methods: {
        removeItem(item, index) {
            // const index = this.items.findIndex(x => x.CodigoDx == item.CodigoDx)
            this.items.splice(index, 1)
        },

        moveItem(action, item, index) {
            // action: up | down
            // console.log('moveItem', action, item, index, this.items)

            if (action === 'up' && index > 0) {
                // Move item up
                this.form.Diagnosticos.splice(index - 1, 0, item)
                this.form.Diagnosticos.splice(index + 1, 1)
            } else if (action === 'down' && index < this.items.length - 1) {
                // Move item down
                this.form.Diagnosticos.splice(index + 2, 0, item)
                this.form.Diagnosticos.splice(index, 1)
            }

            // calcular nuevo orden dx
            this.form.Diagnosticos.forEach((dx, key) => {
                dx.NumeroDx = key + 1
            })
        }
    }
}
</script>

<style>

</style>

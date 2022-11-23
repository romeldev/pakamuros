<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            <v-spacer></v-spacer>
            <v-btn color="primary"
                small text
                @click="clickCrud('create', {IdAtencion: form.IdAtencion}, null)"
            >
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

                <template v-slot:[`item.Fecha`]="{ item }" >
                    {{ item.Fecha | moment('DD/MM/YYYY HH:mm')}}
                </template>

                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small>
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn>

                    <v-btn @click="clickCrud('delete', item, index )" icon small>
                        <v-icon small>mdi-delete</v-icon>
                    </v-btn>
                </template>
            </v-data-table>
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    props: {
        IdAtencion: { type: Number },
        IdServicio: { type: Number },
        IdMedico: { type: Number },
        IdTipoFinanciamiento: { type: Number },
        IdCuenta: { type: Number },
    },

    data() {
        return {
            icon: 'mdi-bed',
            title: 'VISITAS MEDICAS',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'ID', value: 'IdVisitaMedica' },
                { text: 'Fecha', value: 'Fecha' },
                { text: 'Medico', value: 'Medico' },
                { text: 'Servicio', value: 'Servicio' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            items: [],

            meta: {},
        }
    },

    methods: {
        clickCrud(action='create', item=null, index=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion
                }
            }
            this.$emit('click:crud', {action, item, index})
        },

        async getData() {
            try {
                this.loading = true
                const params = {
                    IdAtencion: this.IdAtencion,
                }
                const {data} = await this.form.get('/emergencia/visitas-medicas', {params})
                this.items = data.data
                this.$emit('refresh:items', this.items)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdVisitaMedica==item.IdVisitaMedica)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdVisitaMedica==item.IdVisitaMedica)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }
        },
    }
}
</script>

<style>

</style>

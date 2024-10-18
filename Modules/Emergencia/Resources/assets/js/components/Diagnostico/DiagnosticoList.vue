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
                <template v-slot:[`item.actions`]="{ item, index }" >
                    <v-btn @click="clickCrud('edit', item, index )" icon small>
                        <v-icon small color="success">mdi-pencil</v-icon>
                    </v-btn>

                    <v-btn @click="clickCrud('delete', item, index )" icon small>
                        <v-icon small color="error">mdi-delete</v-icon>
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
        diagnosticos: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'DIAGNOSTICOS',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo', value: 'SubClasificacionDx' },
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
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
                const {data} = await this.form.get('/emergencia/atencion-diagnosticos', {params})
                this.items = data.data
                // this.$emit('update:diagnosticos', this.items)
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        updateItem({action, item, index}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }

            // this.$emit('refresh:diagnosticos', this.items)
        },
    }
}
</script>

<style>

</style>

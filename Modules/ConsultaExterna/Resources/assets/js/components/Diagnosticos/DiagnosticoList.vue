<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
        <v-card-text class="px-0 py-0">
            <slot name="form"></slot>
            <v-data-table dense
                :headers="headers"
                :items="items"
                disable-sort
                disable-filtering
                disable-pagination
                hide-default-footer
                :loading="loading"
            >
                <template v-slot:[`item.Codigo`]="{ item }" >
                    <v-chip x-small class="success" oulined>{{ item.Codigo }}</v-chip>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <v-btn @click="onDelete(item)" icon small
                        :disabled="deleting!=-1"
                        :loading="deleting==item.IdAtencionDiagnostico"
                        tabindex="-1"
                        v-if="!readonly"
                    >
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
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        items: { type: Array, default: () => [] },
        SubClasificacionesDx: { type: Array, default: () => [] },
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'DIAGNÓSTICOS',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'Codigo', value: 'Codigo' },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo', value: 'SubClasificacionDx' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            deleting: -1,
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

        updateItem({action, item}){
            if(action=='edit'){
                const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1, item)
            } else if(action=='delete'){
                const index = this.items.findIndex(x => x.IdAtencionDiagnostico==item.IdAtencionDiagnostico)
                this.items.splice(index, 1)
            }else{
                this.items.push(item)
            }
        },

        async onDelete(item) {
            if( !confirm(`¿Desea eliminar el diagnóstico ${item.Codigo} - ${item.Diagnostico} ?`) ) return

            try {
                this.form.clear()
                this.deleting = item.IdAtencionDiagnostico
                const {data} = await this.form.delete(`/externa/atencion-diagnosticos/${item.IdAtencionDiagnostico}`)
                this.updateItem({action: 'delete', item})
            } catch (error) {
                if( error.response?.status==422 ){
                    if(this.form.errors.has('IdDiagnostico')){
                        this.$toast('error', this.form.errors.get('IdDiagnostico'))
                    }
                }else{
                    console.error(error.message)
                    this.$toast('error', 'Ocurrio un error al eliminar el diganóstico')
                }
            } finally {
                this.deleting = -1
            }
        }
    }
}
</script>

<style>

</style>

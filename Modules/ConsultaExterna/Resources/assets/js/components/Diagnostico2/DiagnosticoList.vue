<template>
    <v-card outlined>
        <v-card-subtitle class="d-flex py-2">
            <v-icon left>{{icon}}</v-icon>
            <b class="mt-1">{{ title }}</b>
            <v-btn small color="primary" class="ml-3"
                icon
                @click="clickCrud('create', null)"
                v-if="!readonly"
                title="Nuevo Diagnóstico"
            >
                <v-icon>mdi-plus</v-icon>
            </v-btn>
            <v-spacer></v-spacer>
        </v-card-subtitle>
        <v-divider class="ma-0"></v-divider>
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
                <template v-slot:[`item.Codigo`]="{ item }" >
                    <v-chip x-small class="success" oulined>{{ item.Codigo }}</v-chip>
                </template>
                <template v-slot:[`item.IdSubClasificacionDx`]="{ item, index }" >
                    <select
                        v-model="item.IdSubClasificacionDx"
                        :class="{
                            'input-cell': true,
                            'input-invalid': form.errors.has(`Detalles.${index}.IdSubClasificacionDx`)
                        }"
                        :title="form.errors.get(`Detalles.${index}.IdSubClasificacionDx`) || '' "
                        :disabled="readonly || updating.includes(item.IdAtencionDiagnostico)"
                        @change="changeSubClasificacionDx(item)"
                    >
                        <option
                            v-for="(x, key) in SubClasificacionesDx.filter(x => x.IdClasificacionDx==IdClasificacionDx)"
                            :key="key"
                            :value="x.value"
                        >
                            {{ x.text }}
                        </option>
                    </select>
                    <v-progress-linear
                        indeterminate
                        color="yellow darken-2"
                        v-if="updating.includes(item.IdAtencionDiagnostico)"
                    ></v-progress-linear>
                </template>
                <template v-slot:[`item.actions`]="{ item }" >
                    <!-- <v-btn icon small
                        v-if="!readonly"
                        @click="clickCrud('edit', item)"
                    >
                        <v-icon small>mdi-pencil</v-icon>
                    </v-btn> -->
                    <v-btn icon small
                        v-if="!readonly"
                        @click="clickCrud('delete', item)"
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
        IdClasificacionDx: { type: Number },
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
                { text: 'Tipo', value: 'IdSubClasificacionDx', width: 120, align: 'center' },
                { text: '', value: 'actions', width: 100, align: 'center' },
            ],

            deleting: -1,

            updating: [],
        }
    },

    methods: {
        clickCrud(action='create', item=null) {
            if(action=='create'){
                item = {
                    IdAtencion: this.IdAtencion
                }
            }
            this.$emit('click:crud', {action, item})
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
        },

        async changeSubClasificacionDx(item) {
            try {
                this.updating.push(item.IdAtencionDiagnostico)
                this.form.clear()
                const params = { IdSubClasificacionDx: item.IdSubClasificacionDx }
                const {data} = await axios.put(`/externa/atencion-diagnosticos/${item.IdAtencionDiagnostico}/sub-clasificacion`, params)
                // this.updateItem({action: 'edit', item})
            } catch (error) {
                if( error.response?.status!==422 ){
                    console.error(error.message)
                    this.$toast('error', 'Ocurrio un error al eliminar el diganóstico')
                }
            } finally {
                this.updating.splice(this.updating.indexOf(item.IdAtencionDiagnostico), 1)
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

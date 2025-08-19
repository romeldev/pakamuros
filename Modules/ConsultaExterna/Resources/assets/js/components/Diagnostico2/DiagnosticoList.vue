<template>
    <div>
        <v-card outlined>
            <v-card-subtitle class="d-flex py-2">
                <v-icon size="20" left>{{icon}}</v-icon>
                <b class="mt-1">{{ title }}</b>
                <v-btn small color="primary" class="ml-1"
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
                    :headers="headers.filter(h => !h.value.includes('HisLab') || items.some(i => i[h.value]))"
                    :items="items"
                    disable-sort
                    disable-filtering
                    disable-pagination
                    hide-default-footer
                    :loading="loading"
                >
                    <template v-slot:[`item.Codigo`]="{ item }" >
                        <v-chip x-small class="success" >{{ item.Codigo }}</v-chip>
                    </template>

                    <template v-slot:[`item.CodigoSis`]="{ item }" >
                        <v-chip x-small class="info" >{{ item.CodigoSis }}</v-chip>
                    </template>

                    <template v-slot:[`item.CodigoHis`]="{ item }" >
                        <v-chip x-small color="indigo" text-color="white">{{ item.CodigoHis }}</v-chip>
                    </template>

                    <template v-slot:[`item.HisLab`]="{ item }" >
                        {{ (item.HisLab?.Codigo == LAB_NUMERIC && item.HisLab?.Estado == '1')  ? item.LabNumeric : item.HisLab?.Valor}}
                    </template>

                    <template v-slot:[`item.HisLab2`]="{ item }" >
                        {{ (item.HisLab2?.Codigo == LAB_NUMERIC && item.HisLab2?.Estado == '1')  ? item.Lab2Numeric : item.HisLab2?.Valor}}
                    </template>

                    <template v-slot:[`item.HisLab3`]="{ item }" >
                        {{ (item.HisLab3?.Codigo == LAB_NUMERIC && item.HisLab3?.Estado == '1')  ? item.Lab3Numeric : item.HisLab3?.Valor}}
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
                    <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-menu offset-y>
                                <template v-slot:activator="{ on, attrs }">
                                    <v-btn icon small
                                        v-bind="attrs"
                                        v-on="on"
                                    >
                                        <v-icon small>mdi-cog</v-icon>
                                    </v-btn>
                                </template>
                                <v-list class="py-0" dense>
                                    <v-list-item @click="clickCrud('show', item, index )">
                                        <v-list-item-title>
                                            <v-icon small left>mdi-eye</v-icon>
                                            Ver
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('edit', item, index )" v-if="!readonly && HisProgramas">
                                        <v-list-item-title class="success--text">
                                            <v-icon small class="success--text" left>mdi-pencil</v-icon>
                                            Editar
                                        </v-list-item-title>
                                    </v-list-item>
                                    <v-list-item @click="clickCrud('delete', item, index )" v-if="!readonly">
                                        <v-list-item-title class="error--text">
                                            <v-icon small class="error--text" left>mdi-delete</v-icon>
                                            Eliminar
                                        </v-list-item-title>
                                    </v-list-item>
                                </v-list>
                            </v-menu>
                    </template>
                </v-data-table> 
            </v-card-text>
        </v-card>

        <v-alert dense outlined type="error" class="mt-5" v-if="diagnosticosSisDuplicados.length">
            Duplicidad de codigo SIS <strong>({{ diagnosticosSisDuplicados.map(x => x.CodigoSis).join(',')}})</strong>
        </v-alert>
    </div>
</template>

<script>
export default {
    props: {
        readonly: { type: Boolean },
        IdAtencion: { type: Number },
        items: { type: Array, default: () => [] },
        IdClasificacionDx: { type: Number },
        SubClasificacionesDx: { type: Array, default: () => [] },
        HisProgramas: { type: Boolean },
    },

    data() {
        return {
            icon: 'mdi-file-eye-outline',
            title: 'DIAGNÓSTICOS',
            loading: false,

            form: new Form({

            }),

            headers: [
                { text: 'Codigo', value: 'Codigo', align: 'center', width: 100 },
                { text: 'Codigo SIS', value: 'CodigoSis', align: 'center', width: 100 },
                { text: 'Código HIS', value: 'CodigoHis', align: 'center', width: 100 },
                { text: 'Descripcion', value: 'Diagnostico' },
                { text: 'Tipo Dx', value: 'IdSubClasificacionDx', width: 120, align: 'center' },
                { text: 'Lab 1', value: 'HisLab', width: 80, align: 'center' },
                { text: 'Lab 2', value: 'HisLab2', width: 80, align: 'center' },
                { text: 'Lab 3', value: 'HisLab3', width: 80, align: 'center' },
                
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' },
            ],
            

            deleting: -1,

            updating: [],
            LAB_NUMERIC:999999,
        }
    },

    computed: {
        diagnosticosSisDuplicados() {
            // obtener los diagnosticos que se duplique por CodigoSis del listado de items
            const duplicados = this.items.filter(x => x.CodigoSis!==null)
                .filter((x, index, self) => self.findIndex(y => y.CodigoSis==x.CodigoSis) !== index)
                .map(x => {
                    return {
                        CodigoSis: x.CodigoSis,
                        Diagnostico: x.Diagnostico,
                    }
                })

            // retornar solo registros unicos por CodigoSIS
            return duplicados.filter((x, index, self) => self.findIndex(y => y.CodigoSis==x.CodigoSis) === index)
        },

        /*headers() {
            const headers = [
                { text: 'Código CIE10', value: 'Codigo', align: 'center', width: 120 },
                { text: 'Código SIS', value: 'CodigoSis', align: 'center', width: 100 },
                { text: 'Código HIS', value: 'CodigoHis', align: 'center', width: 100 },
                { text: 'Descripción', value: 'Diagnostico' },
                { text: 'Tipo Dx', value: 'IdSubClasificacionDx', width: 120, align: 'center' },
            ];
            if (this.HisProgramas) {
                headers.push(
                    { text: 'Lab 1', value: 'HisLab', width: 80, align: 'center' },
                    { text: 'Lab 2', value: 'HisLab2', width: 80, align: 'center' },
                    { text: 'Lab 3', value: 'HisLab3', width: 80, align: 'center' }
                );
            }
            headers.push(
                { text: 'Acciones', value: 'actions', width: 100, align: 'center' }
            );
            return headers;
        }*/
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
            
            //console.log('action:'+action);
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

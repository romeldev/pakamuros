<template>
    <v-card-text class="px-0 py-0">
        <v-card-subtitle class="d-flex py-2" v-if="form.ItemsDelete.length > 0">
            <v-icon left>{{ icon }}</v-icon>
            {{ title }}
        </v-card-subtitle>
        <v-data-table dense v-if="form.ItemsDelete.length > 0"
            :headers="headers"
            :items="form.ItemsDelete"
            disable-sort
            disable-filtering
            disable-pagination
            hide-default-footer
        >

            <template v-slot:[`item.IdHisLab`]="{ item }" >
                {{ getValorHis(item.IdHisLab) }}
            </template>

            <template v-slot:[`item.IdHisLab2`]="{ item }" >
                {{ getValorHis(item.IdHisLab2) }}
            </template>

            <template v-slot:[`item.IdHisLab3`]="{ item }" >
                {{ getValorHis(item.IdHisLab3) }}
            </template>


            <template v-slot:[`item.Actions`]="{ item, index }">
                <v-btn small icon>
                    <v-icon @click="removeItemDelete(item, index)" small>mdi-delete-outline</v-icon>
                </v-btn>
            </template>
        </v-data-table>
    </v-card-text>
</template>

<script>
import ActividadForm from '../Common/ActividadForm.vue';
import { mapState } from 'vuex'
export default {

    components:{
        ActividadForm
    },

    props: {
        meta: { type: Object },
        form: { type: Object,  },
    },

    data() {
        return {
            icon: 'mdi-folder-remove',
            title: 'ACTIVIDADES A ELIMINAR',


            headers: [
                { text: 'Tipo', value: 'TipoItem', width: 100, align: 'center' },
                { text: 'Codigo', value: 'Codigo', width: 100, align: 'center' },
                { text: 'Actividad', value: 'Descripcion' },
                { text: 'Tipo Dx', value: 'TipoDx', width: 100, align: 'center' },
                { text: 'Lab 01', value: 'IdHisLab', width: 100, align: 'center' },
                { text: 'Lab 02', value: 'IdHisLab2', width: 100, align: 'center' },
                { text: 'Lab 03', value: 'IdHisLab3', width: 100, align: 'center' },
                { text: '', value: 'Actions', width: 60, align: 'center' },
            ],

        }
    },

    mounted(){
        //console.log('form::'+JSON.stringify(this.form.ItemsDelete));
        
    },

    computed:{
        ...mapState({
            SubClasificacionesDx: state => state.repo.maestras.subclasificacionesDx,
        }),

        tiposDx(){
            return this.SubClasificacionesDx.filter( sub => sub.IdClasificacionDx == 1 ).map(sub =>{
                return {
                    value: sub.Codigo,
                    text: sub.Descripcion
                }
                    
            })
        },

    },

    methods: {
        addItem(data){

            const actividad = this.form.ItemsDelete.find(item => item.Codigo === data.Codigo)
            if(actividad) {
                this.$toast('warning', `La actividad ${actividad.Descripcion} ya esta agregada.`)
                return
            }
            this.form.ItemsDelete.push({
                TipoItem: data.TipoItem,
                Codigo: data.Codigo,
                Descripcion: data.Descripcion,
                TipoDx: data.TipoDx,
                IdHisLab: data.IdHisLab,
                IdHisLab2: data.IdHisLab2,
                IdHisLab3: data.IdHisLab3,
            })
        },

        removeItemDelete(item, index){
            this.form.ItemsDelete.splice(index, 1)
        },

        getValorHis(Id){
            const lab =  this.meta.hisLab.find(lab => lab.value == Id);
            if(lab){
                return lab.valor
            }
            return ''
        },

    }
}
</script>

<style scoped>
    .input-invalid {
        border: solid;
        border-width: 1px !important;
        border-color: red !important
    }
</style>

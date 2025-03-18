<template>
    <div>
        <v-card-subtitle class="py-2">
            <v-icon left>mdi-heart-pulse</v-icon>
            <span>FUNCIONES BIOLÓGICAS</span>

            <!--v-btn icon small @click="$refs.BuscarFB.open(form.IdAtencion)"  v-if="!readMode">
                <v-icon small>mdi-magnify</v-icon>
            </v-btn-->
            <v-btn icon small @click="openFuncionBiologicaForm()"  v-if="!readMode">
                <v-icon small>mdi-magnify</v-icon>
            </v-btn>
            <!--BuscarFB ref="BuscarFB" @select="handleSelectFB"/-->
        </v-card-subtitle>
        <v-row class="m-2">
            <table width="100%" class="table-grey">
                <tr class="text-center">
                    <th width="80px" v-for="(item, index) in funcionesBiologicas" :key="index">{{ item.Descripcion }}</th>
                </tr>
                <tr class="text-center"  style="height: 30px;">
                    <td v-for="(item, index) in funcionesBiologicas" :key="index" v-html="getByFuncion(item.Value)">
                    </td>
                </tr>
            </table>

            <!--ErrorMessage :message="form.errors.get('IdSignoVital')" /-->
        </v-row>
        <FuncionBiologicaForm ref="FuncionBiologicaForm" @submited="handleFuncionBiologicaForm" />
    </div>
</template>

<script>
import { mapState, mapGetters } from 'vuex'
import BuscarFB from './BuscarFB.vue';
import FuncionBiologicaForm from './FuncionBiologicaForm.vue';
export default {
    props: {
        form: {
            type: Object,
        },
        readMode: {
            type: Boolean,
            default: false
        }
    },

    components: {
        BuscarFB,
        FuncionBiologicaForm
    },
    mounted(){
        //.log('from::'+JSON.stringify(this.form.data()));
        
    },

    computed: {
        ...mapState({
            funcionesBiologicas: state => state.repo.maestras.funcionesBiologicas,
        }),

        valores(){
            return this.funcionesBiologicas.flatMap(item => item.Valores)
        }
    },

    methods: {

        openFuncionBiologicaForm(action='create', item=null){
            /*if(action=='create'){
                const tomaAnterior = null //this.items[0]
                item = {
                    IdEvolucion: this.form.IdEvolucion, //this.atencion.IdAtencion,
                    Apetito: tomaAnterior? tomaAnterior.Apetito: null,
                    Sed: tomaAnterior? tomaAnterior.Sed: null,
                    Orina: tomaAnterior? tomaAnterior.Orina: null,
                    Deposicion: tomaAnterior ? tomaAnterior.Deposicion : null, 
                }
            }*/

            this.$refs.FuncionBiologicaForm.open({
                action: action,
                item: this.form.FuncionesBiologicas 
            })
        },

        handleFuncionBiologicaForm({action, item}) {           
            this.form.FuncionesBiologicas = item
        },

        getByFuncion(descripcion){
            const value = this.form.FuncionesBiologicas[descripcion]
            if(!value) return 
            if(Array.isArray(value)){
                return `<ul>${value.map(f => {
                const data = this.valores.find(item => item.value == f);
                return `<li>${data?.categoria ? data.categoria + ': ' : ''}${data?.text || ''}</li>`;
            }).join('')}</ul>`;
                
            }else{
                const valor = this.valores.find(item => item.value == value )
                return valor ? valor?.text : value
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


    /* .table-grey {
        border: '#E0E0E0';
    } */

    table,th,td
    {
      border:1px solid #E0E0E0;
    }
</style>

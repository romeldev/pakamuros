<template>
    <div>
        <v-card-subtitle class="py-2">
            <v-icon size="20" left>mdi-recycle</v-icon>
            <span>FUNCIONES BIOLÓGICAS</span>
            <v-btn icon small @click="openFuncionBiologicaForm()"  v-if="!readMode">
                <v-icon size="20" color="primary">mdi-plus</v-icon>
            </v-btn>

        </v-card-subtitle>
        <v-card-text class="pt-0">
            <v-row class="ma-n1">
                <table width="100%" class="table-grey">
                    <tr class="text-center">
                        <th width="80px" v-for="(item, index) in funcionesBiologicas" :key="index">{{ item.Descripcion }}</th>
                    </tr>
                    <tr class="text-center"  style="height: 30px;">
                        <td v-for="(item, index) in funcionesBiologicas" :key="index">
                            <span v-html="getByFuncion(item.Value)"></span>
                            <ErrorMessage style="margin: 5px;" :message="form.errors.get('FuncionesBiologicas.'+item.Value)" />
                        </td>
                    </tr>
                </table>
            </v-row>
        </v-card-text>
        <FuncionBiologicaForm ref="FuncionBiologicaForm" @submited="handleFuncionBiologicaForm" />
    </div>
</template>

<script>
import { mapState } from 'vuex'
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
        FuncionBiologicaForm
    },
    mounted(){
        //console.log('fn::'+JSON.stringify(this.funcionesBiologicas));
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
            this.$refs.FuncionBiologicaForm.open({
                action: action,
                item: this.form.FuncionesBiologicas 
            })
        },

        handleFuncionBiologicaForm({action, item}) {           
            this.form.FuncionesBiologicas = item
        },

        getByFuncion(descripcion){
            const value = this.form.FuncionesBiologicas?.[descripcion]
            
            const fn = this.funcionesBiologicas.find(item => item.Value == descripcion)
            const tieneValores = fn.Valores.length > 0
            if(!value) return 
            if(Array.isArray(value)){
                return `${value.map(f => {
                    if(tieneValores){
                        const data = this.valores.find(item => item.value == f);
                        return `${data?.categoria ? data.categoria + ': ' : ''}${data?.text || ''}<br>`;
                    }else {
                        return `${value}<br>`;
                    }
                
            }).join('')}`;
                
            }else{  
                const valor = tieneValores ?  this.valores.find(item => item.value == value ) : null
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

    table,th,td
    {
      border:1px solid #E0E0E0;
    }
</style>

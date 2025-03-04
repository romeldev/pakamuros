<template>
    <v-row>
        <!-- DATOS HISTORIA -->
        <v-col cols="12" sm="12">
            <v-card outlined>
                <v-card-subtitle class="pb-1 d-flex align-items-center">
                    VÍNCULO DEL PACIENTE
                    <v-btn icon @click="$refs.PacienteVinculoForm.open({})">
                        <v-icon>mdi-account-plus</v-icon>
                    </v-btn>
                    <error-message class="ml-2" :message="this.form.errors.get('Vinculos')"></error-message>
                </v-card-subtitle>
                <v-card-text>
                    <v-data-table dense
                        :headers="headers"
                        :items="items"
                        hide-default-footer
                        disable-pagination
                        disable-filtering
                        disable-sort
                    >
                        <template v-slot:[`item.Rol`]="{ item }">
                            {{ item.Rol }}
                            <v-icon x-small color="green" v-if="item.Activo">mdi-check-circle</v-icon>
                            <v-icon x-small color="red" v-if="!item.Activo">mdi-minus-circle</v-icon>
                        </template>
                        <template v-slot:[`item.actions`]="{ item, index }" >
                            <v-btn icon x-small @click="removeItem(index, item)">
                                <v-icon>mdi-delete</v-icon>
                            </v-btn>
                            <v-btn icon x-small @click="$refs.PacienteVinculoForm.open({action: 'edit', item, index})">
                                <v-icon>mdi-pencil</v-icon>
                            </v-btn>
                        </template>
                    </v-data-table>
                </v-card-text>
            </v-card>
        </v-col>
        <PacienteVinculoForm ref="PacienteVinculoForm" :form="form" :documentos="documentos" :vinculos="items" />
    </v-row>
</template>

<script>
import PacienteVinculoForm from './PacienteVinculoForm.vue';
export default {
    props: {
        form: { type: Object },
        documentos: { type: Array, default: () => [] },
    },

    components:{
        PacienteVinculoForm
    },

    data() {
        return{
            
            loadingPersona: null,

            headers: [
                { text: 'Apellidos y Nombres', value: 'ApellidosNombres'/*,width: '100'*/ },
                { text: 'Parentesco', value: 'Parentesco' },
                { text: 'Rol', value: 'Rol' },
                { text: '', value: 'actions', align: 'center'/*, width: '80'*/ },
            ],
            
            //items: [],
        }
    },

    computed:{
        items(){
           return this.form.Vinculos.filter(item =>  !item.hasOwnProperty('Action') || item.Action !== 'delete')
        }
    },

    methods: {

        removeItem(index, item){
            if(this.form.Vinculos[index].hasOwnProperty('IdPacienteVinculo')){
                //this.form.Vinculos[index].Action = 'delete'
                this.$set(this.form.Vinculos[index], 'Action', 'delete');
            }else{
                this.form.Vinculos.splice(index, 1)
            }
        }
    }
}
</script>

<style>

</style>

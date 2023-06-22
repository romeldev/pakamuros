<template>
    <v-card outlined class="mt-2">
        <v-card-title>
            
            <v-icon left>{{icon}}</v-icon>
            {{ title }}
            
            <!--
             <v-btn icon class="ml-3" :loading="loading">
                <v-icon @click="getData()">mdi-magnify</v-icon>
            </v-btn> 
            -->

            <v-spacer></v-spacer>
            <!-- <v-btn color="info" small @click="consultaSIS()" class="mr-3"> Consulta SIS</v-btn> -->
            <v-btn color="primary" small @click="clickCrud()" rounded>
                <v-icon left>mdi-plus</v-icon>
                Nuevo
            </v-btn>
        </v-card-title>
        
        <GestionForm ref="GestionForm"></GestionForm>


    </v-card>
</template>

<script>
    import {mapState} from 'vuex'
    import GestionForm from './gestionForm.vue'


    export default {
        components:{ 
            GestionForm,
        },

        data() {
            return {
                icon: 'mdi-clipboard-file-outline',
                title: 'DEMANDA INSATISFECHA',
            }
        },
        methods : {


            clickCrud(action='create', item=null, index=null) 
            {
                this.$refs.GestionForm.openForm(action, item, index)
            },
        }

    }
</script>

<style>

</style>
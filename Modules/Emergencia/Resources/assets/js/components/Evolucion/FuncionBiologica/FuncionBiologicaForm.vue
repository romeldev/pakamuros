<template>
    <v-dialog v-model="dialog" width="650" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row justify="center">
                    <!-- PresionSistolica -->
                    <!--v-col v-for="(item, index) in funcionesBiologicas" :key="item.Id" cols="6" sm="6">
                        <v-select dense outlined
                            :multiple="item.Multiple"
                            :label="item.Descripcion"
                            v-model="item.Id"
                            :items="valores(item.Valores)"
                            hide-details="auto"
                            :error="form.errors.has(item.Id)"
                            :error-messages="form.errors.get(item.Id)"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-select>
                    </v-col-->
                    <!-- APETITO -->
                    <v-col cols="6" sm="6">
                        <v-select dense outlined
                            label="Apetito"
                            v-model="form.Apetito"
                            :items="getFuncion(1)" 
                            hide-details="auto"
                            :error="form.errors.has(form.Apetito)"
                            :error-messages="form.errors.get(form.Apetito)"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- SED -->
                    <v-col cols="6" sm="6">
                        <v-select dense outlined
                            label="Sed"
                            v-model="form.Sed"
                            :items="getFuncion(2)" 
                            hide-details="auto"
                            :error="form.errors.has(form.Sed)"
                            :error-messages="form.errors.get(form.Sed)"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- ORINA -->
                    <v-col cols="6" sm="6">
                        <v-select dense outlined multiple
                            label="Orina"
                            v-model="form.Orina"
                            :items="getFuncion(3)" 
                            hide-details="auto"
                            :error="form.errors.has(form.Orina)"
                            :error-messages="form.errors.get(form.Orina)"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- DEPOSICION -->
                    <v-col cols="6" sm="6">
                        <v-select dense outlined multiple
                            label="Deposición"
                            v-model="form.Deposicion"
                            :items="getFuncion(4)" 
                            hide-details="auto"
                            :error="form.errors.has(form.Deposicion)"
                            :error-messages="form.errors.get(form.Deposicion)"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>

                    <!-- DEPOSICION -->
                    <!--v-col cols="6" sm="6">
                        <v-text-field dense outlined multiple
                            label="Deposición"
                            v-model="form.Extra"
                            hide-details="auto"
                            :error="form.errors.has(form.Extra)"
                            :error-messages="form.errors.get(form.Extra)"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-text-field>
                    </v-col-->
                   
                </v-row>
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn color="primary"
                    @click="onSubmit()"
                    v-if="action=='create'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Guardar</v-btn>
                <!--v-btn color="success"
                    @click="onSubmit()"
                    v-if="action=='edit'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Actualizar</v-btn>
                <v-btn color="error"
                    @click="onSubmit()"
                    v-if="action=='delete'"
                    :loading="saving"
                    :disabled="loadingForm"
                >Eliminar</v-btn-->
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

import {mapState} from 'vuex'

export default {
    data() {
        return {
            icon: 'mdi-heart-pulse',
            title: 'FUNCIONES BIOLÓGICAS',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/emergencia/evolucion-funcion-biologica',

            form: new Form({
                Apetito: null,
                Sed: null,
                Orina: null,
                Deposicion: null,
                Extra: null,
            }),

            index: null,
            action: null,

            ingreso: {},
            loadingForm: false,

        }
    },

    mounted(){
        //console.log('fn::'+JSON.stringify(this.funcionesBiologicas))
        
    },

    computed: {
        ...mapState({
            triajeValoresNormales: state => state.repo.maestras.triajeValoresNormales,
            funcionesBiologicas: state => state.repo.maestras.funcionesBiologicas,
        }),
        readonly() {
            return ['delete', 'show'].includes(this.action);
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
        },

    },

    methods: {

        async open({action='create', item=null, index=null, ingreso}){
            this.form.clear()
            this.form.reset()
            this.dialog = true
            this.action = action
            this.ingreso = ingreso
            console.log('item:::'+JSON.stringify(item));
            this.form.fill(JSON.parse(JSON.stringify(item)));
            //console.log('form:::'+JSON.stringify(this.form.data()))
            
            
            if(action==='create'){
                /*this.form.IdAtencion = item.IdAtencion
                this.form.Peso = item.Peso
                this.form.Talla = item.Talla
                this.form.Sato2 = item.Sato2*/
            }else{
                /*const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)*/
            }
        },

        close(){
            this.form.clear()
            this.form.reset()
            this.action = null
            this.item = null
            this.index = null
            this.dialog = false
            this.ingreso = {}
        },

        async onSubmit() {
            try {
                this.saving = true
                this.form.clear()
                /*item = {
                    IdEvolucion: this.form.IdEvolucion,
                    IdFuncionBiologica: ''

                }*/
                /*const valores = Object.values(this.form.data()).flat()

                this.$emit('submited', { item: valores })*/
                this.$emit('submited', { item: this.form.data() })
                this.close()

            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
        },

        getFuncionByValor(IdValor)
        {   
            return this.funcionesBiologicas
                        .flatMap(funcion => funcion.Valores.map(v => ({ ...v, Descripcion: funcion.Descripcion })))
                        .find(item => item.value === valor) || null;
            //const data = this.funcionesBiologicas.find(e => e.Id == Id)
        },

        getFuncion(Id)
        {
            const data = this.funcionesBiologicas.find(e => e.Id == Id)
            return this.valores(data.Valores)
        },

        valores(data) {
            const uniqueGroupNames = new Set()
            data.forEach(item => {
                if (item.categoria) uniqueGroupNames.add(item.categoria)
            })
            const categorias = Array.from(uniqueGroupNames);

            let items = []
            if(categorias.length == 0) return data
            for (const categoria of categorias) {
                items.push({ header: categoria?.toUpperCase() })
                data.forEach(item => {
                    if(item.categoria){
                        if (item.categoria == categoria) {
                        items.push({
                            ...item,
                            name: item.text,
                            group: item.categoria,
                        })
                    }
                    }
                    
                })
                items.push({ divider: true })
            }
            return items
        },
    }
}
</script>

<style>

</style>

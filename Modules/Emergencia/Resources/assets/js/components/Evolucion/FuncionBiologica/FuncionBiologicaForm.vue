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
                    <v-col v-for="(item, index) in funcionesBiologicas" :key="index" cols="6" sm="6">
                        <v-select dense outlined
                            :label="item.Descripcion"
                            v-model="form.PresionSistolica"
                            :items="valores(item.Valores)"
                            hide-details="auto"
                            :error="form.errors.has('PresionSistolica')"
                            :error-messages="form.errors.get('PresionSistolica')"
                            :clearable="clearable"
                            :readonly="readonly"
                        ></v-select>
                    </v-col>
                   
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
                <v-btn color="success"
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
                >Eliminar</v-btn>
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
            apiResource: '/enfermeria/signos-vitales',

            form: new Form({
                IdSignoVital: null,
                IdAtencion: null,
                Temp: null,
                Peso: null,
                Talla: null,
                Pulso: null,
                Sato2: null,
                Fc: null,
                Fr: null,
            }),

            index: null,
            action: null,

            ingreso: {},

        }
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
            if(action==='create'){
                this.form.IdAtencion = item.IdAtencion
                this.form.Peso = item.Peso
                this.form.Talla = item.Talla
                this.form.Sato2 = item.Sato2
                this.form.Fecha = this.$moment().format('YYYY-MM-DDTHH:mm')
            }else{
                const itemTmp = JSON.parse(JSON.stringify(item))
                itemTmp.Fecha = this.$moment(itemTmp.Fecha).format('YYYY-MM-DDTHH:mm')
                this.form.fill(itemTmp)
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

                const method = this.action=='edit'? 'PUT': (this.action=='delete'? 'DELETE': 'POST')
                const url = method=='POST'? `${this.apiResource}`: `${this.apiResource}/${this.form.IdSignoVital}`
                const { data } = await this.form.submit(method, url)
                // return
                if( this.action== 'create'){
                    this.$toast('success', 'Signos Vitales Registrados!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'edit'){
                    this.$toast('success', 'Signos Vitales Actualizados!')
                    this.$emit('submited', {action: this.action, item: data.data, index: this.index })
                }else if( this.action== 'delete'){
                    this.$toast('info', 'Signos Vitales Eliminados!')
                    this.$emit('submited', {action: this.action, item: this.form.data(), index: this.index })
                }

                this.$emit('submited', { item: data.data })

                this.close()
            } catch (error) {
                this.$toast('error', error.message)
            } finally {
                this.saving = false
            }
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

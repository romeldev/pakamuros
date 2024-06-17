<template>
    <v-dialog v-model="dialog" width="750" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn icon @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-tabs
                  v-model="tab"
                  align-tabs="center"
                  >
                  <v-tab>INGRESOS</v-tab>
                  <v-tab>EGRESOS</v-tab>
                </v-tabs>
                <v-tabs-items v-model="tab">
                    <v-tab-item class="mt-3">
                        <Ingreso v-if="info"
                        ref="ingreso"
                            @historial="$refs.historial.open($event)"
                            :detalle="detalleIngreso"
                            :IdAtencion="IdAtencion" 
                            :IdBalanceHidrico="balance?.IdBalanceHidrico" />
                    </v-tab-item>
                    <v-tab-item class="mt-3">
                        <Egreso v-if="info"
                            @historial="$refs.historial.open($event)"
                            :detalle="detalleEgreso"
                            :IdAtencion="IdAtencion" 
                            :IdBalanceHidrico="balance?.IdBalanceHidrico" />
                    </v-tab-item>
                </v-tabs-items>
            </v-card-text>
        </v-card>
        <Historial ref="historial" @detalle="detalle" />
    </v-dialog>
</template>

<script>
import Ingreso from '../BalanceHidrico/Ingreso.vue'
import Egreso from '../BalanceHidrico/Egreso.vue'
import Historial from '../BalanceHidrico/Historial.vue'
export default {
    components: {
        Ingreso,
        Egreso,
        Historial
    },
    props: {
        IdAtencion: { type: Number },
    },
    data() {
        return {
            icon: 'mdi-scale-balance',
            title: 'Hoja de Balance',
            dialog: false,
            saving: false,
            loading: false,
            apiResource: '/enfermeria/signos-vitales',
            items: [],
            balance : null,
            detalleIngreso: [],
            detalleEgreso: [],
            action: null,

            form:  new Form({
                Transfusiones: null,
            }),

            meta:{
                ParametrosIngreso: [],
                ParametrosEgreso: []
            },
            tab: 0,
            info: false

        }
    },

    methods: {
        async open({action, item=null}){

            this.info = false
            this.$set(this, 'detalleIngreso', [])
            this.$set(this, 'detalleEgreso', [])
            this.dialog = true
            this.balance = item
            this.action = action

            if(action != 'create'){
                await this.getData()
            }
            this.info = true
        
        },

        close(){
            this.dialog = false
        },

        async getMeta() {
            try {
                this.loading = true
                const params = {
                    service: 'getMetaBalanceHidrico', 
                }
                const {data} = await this.form.get('/enfermeria/common', {params})
                this.meta = data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

        async getData() {

            try {
                this.loading = true
                const params = {
                    IdBalanceHidrico: this.balance.IdBalanceHidrico, 
                }
                const {data} = await this.form.get('/enfermeria/balance-hidrico/detalle', {params})
                this.detalleIngreso = data.Ingreso
                this.detalleEgreso  = data.Egreso
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.info = true
                this.loading = false
            }
        },

        detalle(detalle, tipo){

            if (tipo == 'I') {
                this.$set(this, 'detalleIngreso', detalle)
            }
            else{
                this.$set(this, 'detalleEgreso', detalle)
            } 
        }

    }
}
</script>

<style scoped>
    
</style>

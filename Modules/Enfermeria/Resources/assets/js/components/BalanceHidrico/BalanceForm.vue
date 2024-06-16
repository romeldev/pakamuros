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
                        <Ingreso 
                            :detalle="detalle"
                            :IdAtencion="IdAtencion" 
                            :IdBalanceHidrico="IdBalanceHidrico" />
                    </v-tab-item>
                    <v-tab-item class="mt-3">
                        <Egreso 
                            :IdAtencion="IdAtencion" />
                    </v-tab-item>
                </v-tabs-items>
                <!--v-row>
                    <v-col cols="12" sm="6">
                        <Ingreso v-if="meta.ParametrosIngreso.length > 0" :parametros="meta.ParametrosIngreso" />
                    </v-col>
                    <v-col cols="12" sm="6">
                        <Egreso v-if="meta.ParametrosEgreso.length > 0" :parametros="meta.ParametrosEgreso" />
                    </v-col>
                    <v-col v-if="meta.ParametrosEgreso.length > 0" class="text-center" cols="12" sm="6">
                        <strong>BALANCE =</strong> 
                    </v-col>
                </v-row-->
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
import Ingreso from '../BalanceHidrico/Ingreso.vue'
import Egreso from '../BalanceHidrico/Egreso.vue'
export default {
    components: {
        Ingreso,
        Egreso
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
            detalle: [],
            action: null,

            form:  new Form({
                Transfusiones: null,
            }),

            meta:{
                ParametrosIngreso: [],
                ParametrosEgreso: []
            },
            tab: 0,
            IdBalanceHidrico : null

        }
    },

    methods: {
        async open({action, item}){
            
            this.balance = item
            this.action = action
            this.IdBalanceHidrico = this.balance.IdBalanceHidrico
            if(action != 'create'){
                await this.getData()
            }
            
            this.dialog = true
            //this.getMeta()        
        },

        close(){
            this.dialog = false
            this.items = []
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
                this.detalle = data.data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loading = false
            }
        },

    }
}
</script>

<style scoped>
    
</style>

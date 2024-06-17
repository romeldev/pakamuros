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
                            :detalle="detalle"
                            :IdAtencion="IdAtencion" 
                            :IdBalanceHidrico="balance?.IdBalanceHidrico" />
                    </v-tab-item>
                    <v-tab-item class="mt-3">
                        <Egreso v-if="info" 
                            :IdAtencion="IdAtencion" />
                    </v-tab-item>
                </v-tabs-items>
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
            info: false

        }
    },

    methods: {
        async open({action, item=null}){

            console.log('action::'+action);
            this.info = false
            //this.detalle = []
            this.$set(this, 'detalle', [])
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
            //this.detalle = []
            this.$set(this, 'detalle', [])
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
            console.log('getdata');
            try {
                this.loading = true
                const params = {
                    IdBalanceHidrico: this.balance.IdBalanceHidrico, 
                }
                const {data} = await this.form.get('/enfermeria/balance-hidrico/detalle', {params})
                this.detalle = data.data
                //this.$set(this, 'detalle', [...data.data]);
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.info = true
                this.loading = false
            }
        },

    }
}
</script>

<style scoped>
    
</style>

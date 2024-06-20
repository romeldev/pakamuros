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
                <v-row>
                    <v-col cols="6" class="pb-0">
                        <label><strong>Paciente:</strong></label>
                        {{ Atencion.Paciente.ApellidosNombres }}
                    </v-col>
                    <v-col cols="6" class="pb-0">
                        <label><strong>Estancia:</strong></label>
                        {{ balance?.Estancia }}
                    </v-col>
                    <v-col cols="5" class="pt-0">
                        <v-text-field dense outlined
                            type="number"
                            label="Peso"
                            v-model="form.Peso"
                            hide-details="auto"
                            :readonly="!!balance?.IdBalanceHidrico"
                            :error="form.errors.has('Peso')"
                            :error-messages="form.errors.get('Peso')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="5" class="pt-0">
                        <v-text-field dense outlined
                            type="number"
                            label="Superficie Corporal"
                            :readonly="!!balance?.IdBalanceHidrico"
                            v-model="form.Sc"
                            hide-details="auto"
                            :error="form.errors.has('Sc')"
                            :error-messages="form.errors.get('Sc')"
                        ></v-text-field>
                    </v-col>
                    <v-col cols="2" class="pt-0">
                        <v-btn
                            small
                            color="primary"
                            @click="aperturarBalance()"
                            :loading="saving"
                            v-if="(action == 'create' )"
                        >Aperturar</v-btn>
                    </v-col>
                </v-row>
                <template v-if="action != 'create' ">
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
                                @update:detalle="updateDetalle"
                                :detalle="detalleIngreso"
                                :IdAtencion="IdAtencion" 
                                :balance="balance" 
                                :action="action"/>
                        </v-tab-item>
                        <v-tab-item class="mt-3">
                            <Egreso v-if="info"
                                @historial="$refs.historial.open($event)"
                                @update:detalle="updateDetalle"
                                :detalle="detalleEgreso"
                                :IdAtencion="IdAtencion"
                                :balance="balance"
                                :action="action" />
                        </v-tab-item>
                    </v-tabs-items>
                </template>
                
            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn
                    color="primary"
                    @click="cerrarBalance()"
                    :loading="saving"
                    v-if="(action == 'edit' /*|| action == 'create'*/) && info"
                >Cerrar Balance</v-btn>

                <v-btn
                color="error"
                @click="onSubmit()"
                :loading="saving"
                v-if="action == 'delete' && info"
                >Eliminar</v-btn>
            </v-card-actions>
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
        Atencion: { type: Object },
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
                Peso: null,
                Sc: null,
                IdAtencion: null,
                IdBalanceHidrico: null,
            }),

            

            meta:{
                ParametrosIngreso: [],
                ParametrosEgreso: []
            },
            tab: 0,
            info: false

        }
    },

    mounted(){
        //console.log('atencion::'+JSON.stringify(this.Atencion));
    },

    computed: {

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
                //console.log('item:'+JSON.stringify(item));
                this.form.fill(item)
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
        },

        updateDetalle(newBalance, tipo) {

            if(tipo == 'I') this.$set(this, 'detalleIngreso', newBalance)
            else this.$set(this, 'detalleEgreso', newBalance)
            /*this.balance = newBalance;
            this.$emit("submited", {
                action: 'create',
                item: newBalance,
            });*/
            //console.log('detalle ingreso::'+JSON.stringify(this.detalleIngreso))
            //this.$set(this, 'detalleIngreso', [])
            //console.log('ba::'+JSON.stringify(newBalance))
            //this.$set(this, 'detalleIngreso', [newBalance])

            //console.log('detalle ingreso22::'+JSON.stringify(this.detalleIngreso));
            //console.log('detalle ingreso::'+JSON.stringify(this.detalleIngreso));
        },

        async onSubmit(){

            try {
                this.saving = true
                this.form.clear()

                if (this.action == 'delete') {
                    const {data} = await axios.delete(`/enfermeria/balance-hidrico/${this.balance.IdBalanceHidrico}`)
                    this.$toast("info", "Balance eliminado");
                    this.$emit("submited", {
                        action: this.action,
                        IdBalanceHidrico: this.balance.IdBalanceHidrico,
                    });
                    this.dialog = false
                }
            } catch (error) {
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
            } finally {
                this.saving = false;
            }

        },

        async aperturarBalance(){

            try {
                this.saving = true
                this.form.IdAtencion = this.IdAtencion
                const { data } = await this.form.post("/enfermeria/balance-hidrico",)
                this.balance = data.data
                this.$emit("submited", {
                    action: 'create',
                    item: data.data,
                });
                this.action = 'edit'
                this.$toast('success','Balance aperturado')
                
            } catch (error) {
                
                if (error.response && error.response.status != 422) {
                    this.$toast("error", error.message);
                }
            } finally{
                this.saving = false
            }
        },

        async cerrarBalance(){

            try {

                this.saving = true
                this.form.IdBalanceHidrico = this.balance.IdBalanceHidrico
                const { data } = await this.form.post("/enfermeria/balance-hidrico/cerrar",)
                this.balance = data.data
                this.$emit("submited", {
                    action: 'edit',
                    item: data.data,
                });
                this.$toast('success','Balance cerrado.')
            } catch (error) {
                this.$toast("error", error.message);
            } finally{
                this.dialog = false
                this.saving = false
            }
        },

    }
}
</script>

<style scoped>
    
</style>

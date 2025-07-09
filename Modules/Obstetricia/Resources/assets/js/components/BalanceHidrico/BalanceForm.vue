<template>
    <v-dialog v-model="dialog" width="750" scrollable persistent :fullscreen="$vuetify.breakpoint.xsOnly">
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left v-if="icon">{{icon}}</v-icon>
                {{ title }}
                <v-chip
                    v-if="balance"
                    small
                    class="ma-2"
                    color="primary"
                    >
                    {{ balance.FechaApertura}}
                </v-chip>
                <v-chip
                    v-if="paciente.EsPediatrico || paciente.EsAdulto"
                    class="ma-2"
                    small
                    color="cyan"
                    text-color="white"
                    >
                    {{ paciente.EsPediatrico ? 'Paciente Pediátrico' : 'Paciente Adulto' }}
                </v-chip>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="close()">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row dense class="mb-2">
                    <v-col cols="12" sm="6">
                        <label><strong>Paciente:</strong></label>
                        {{ paciente.ApellidosNombres }}

                    </v-col>
                    <v-col cols="12" sm="6">
                        <label v-if="balance"><strong>Estancia:</strong></label>
                        {{ balance?.Estancia }}
                    </v-col>
                    <v-col cols="4" sm="5">
                        <v-text-field dense outlined
                            type="number"
                            label="Peso" :clearable="clearable"
                            v-model="form.Peso"
                            hide-details="auto"
                            :readonly="!!balance?.IdBalanceHidrico"
                            :error="form.errors.has('Peso')"
                            :error-messages="form.errors.get('Peso')"
                        ></v-text-field>
                        <!--error-message class="ml-2" :message="this.form.errors.get('message')"></error-message-->
                    </v-col>
                    <v-col cols="4" v-if="paciente.EsPediatrico" sm="4">
                        <v-text-field dense outlined
                            type="number"
                            label="Superficie Corporal"
                            :readonly="true"
                            v-model="form.Sc"
                            hide-details="auto"
                            :error="form.errors.has('Sc')"
                            :error-messages="form.errors.get('Sc')"
                        ></v-text-field>
                    </v-col>

                    <v-col cols="4" sm="3">
                        <v-btn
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
                        background-color="#0c3d5b" dark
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
                                :atencion="Atencion"
                                :balance="balance"
                                :turnos="meta.Turnos"
                                :action="action"/>
                        </v-tab-item>
                        <v-tab-item class="mt-3">
                            <Egreso v-if="info"
                                ref="egreso"
                                @historial="$refs.historial.open($event)"
                                @update:detalle="updateDetalle"
                                :detalle="detalleEgreso"
                                :atencion="Atencion"
                                :balance="balance"
                                :turnos="meta.Turnos"
                                :action="action" />
                        </v-tab-item>
                    </v-tabs-items>
                    <v-col class="text-center" v-if="info">
                        <strong>Balance: </strong> <span v-if="totalBalance >= 0">+</span>{{ totalBalance }}
                    </v-col>
                </template>

                <v-alert dense outlined 
                    type="error"
                    class="m-0" 
                    v-if="this.form.errors.has('message')" 
                    icon="mdi-alert">
                    {{ this.form.errors.get('message') }}
                </v-alert>

            </v-card-text>
            <v-card-actions>
                <v-spacer></v-spacer>
                <v-btn
                    color="primary"
                    @click="confirmar()"
                    :loading="saving"
                    v-if="action == 'edit' && info"
                >Cerrar Balance</v-btn>

                <v-btn
                color="error"
                @click="onSubmit()"
                :loading="saving"
                v-if="action == 'delete' && info"
                >Eliminar</v-btn>
            </v-card-actions>
        </v-card>
        <Historial
            ref="historial"
            :action="action"
            @update:detalle="updateDetalle"
         />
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
            apiResource: '/obstetricia/signos-vitales',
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
                message: null,
            }),

            meta:{
                //ParametrosIngreso: [],
                //ParametrosEgreso: [],
                Turnos: [],
            },
            tab: 0,
            info: false

        }
    },

    mounted(){

    },

    computed: {
        totalI() {
            return this.detalleIngreso.reduce((acc, item) => {
                return acc + parseFloat(item.Total);
                }, 0);
        },
        totalE() {
            return this.detalleEgreso.reduce((acc, item) => {
                return acc + parseFloat(item.Total);
                }, 0);
        },

        totalBalance(){
            return (this.totalI - this.totalE).toFixed(2)
        },

        paciente(){
            return this.Atencion.Paciente
        },
        clearable() {
            return ['create', 'edit'].includes(this.action);
        },

    },

    methods: {
        async open({action, item=null}){

            if(!this.loadedMeta) this.getMeta()
            this.form.reset()
            this.info = false
            this.$set(this, 'detalleIngreso', [])
            this.$set(this, 'detalleEgreso', [])
            this.dialog = true
            this.balance = item
            this.action = action

            if(action != 'create'){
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
                this.loadingMeta = true;
                const params = {
                    service: 'getMetaBalanceHidrico',
                }
                const {data} = await this.form.get('/obstetricia/common', {params})
                this.meta = data
            } catch (error) {
                console.error(error.message)
                this.$toast('error', error.message)
            } finally {
                this.loadingMeta = false;
            }
        },

        async getData() {

            try {
                this.loading = true
                const params = {
                    IdBalanceHidrico: this.balance.IdBalanceHidrico,
                }
                const {data} = await this.form.get('/obstetricia/bHDetalle', {params})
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

        updateDetalle(newDetalle, tipo) {

            if(tipo == 'I') this.$set(this, 'detalleIngreso', newDetalle)
            else this.$set(this, 'detalleEgreso', newDetalle)

        },

        async onSubmit(){

            try {
                this.saving = true
                this.form.clear()

                if (this.action == 'delete') {
                    const {data} = await this.form.delete(`/obstetricia/bHidrico/${this.balance.IdBalanceHidrico}`)
                    this.$toast("info", "Balance eliminado");
                    this.$emit("submited", {
                        action: this.action,
                        item: this.balance.IdBalanceHidrico,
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
                const { data } = await this.form.post("/obstetricia/bHidrico")
                this.balance = data.data
                this.form.Sc = data.data.Sc//?.toFixed(2)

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

        confirmar(){
            const message = `Una vez cerrado el balance, ya no podrá registrar datos ¿Desea continuar?`
                this.$store.dispatch("SHOW_CONFIRM", {
                    title: "",
                    message: message,
                    callback: () => {
                        this.cerrarBalance();
                    },
                });
        },

        async cerrarBalance(){

            try {
                this.saving = true
                this.form.IdBalanceHidrico = this.balance.IdBalanceHidrico
                const { data } = await this.form.post(`/obstetricia/bHidrico/${this.balance.IdBalanceHidrico}/cerrar`,)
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

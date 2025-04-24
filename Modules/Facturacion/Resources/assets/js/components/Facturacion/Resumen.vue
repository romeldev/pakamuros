<template>
    <v-row class="d-flex mt-2">
        <v-col cols="12" md="8">
            <v-card outlined>
              <v-card-subtitle class="d-flex py-2">
                  <b>ALTA ADMINISTRATIVA</b>
                  <v-spacer></v-spacer>
                  <!--v-icon small @click="$emit('click:search')">mdi-reload</v-icon-->
              </v-card-subtitle>
              <v-divider class="ma-0"></v-divider>
              <v-card-text class="pt-3">
                <v-row class="mx-1">
                    <v-col cols="12" md="4" class="d-flex justify-center align-center"> 
                        <v-btn depressed
                        @click="accionCuenta('1')"
                        >
                        Cuenta Pagada 
                        </v-btn>
                    </v-col>
                    <v-col cols="12" md="8"> 
                        <div>
                            Es usado cuando el Paciente ya Pagó sus Boletas (Farmacia y/o Servicio). El Sistema pone FECHA ALTA ADMINISTRATIVA y desocupa CAMA.
                        </div>
                    </v-col>
                </v-row>
                <v-row class="mx-1">
                    <v-col cols="12" md="4" class="d-flex justify-center align-center"> 
                        <div>
                            <v-btn depressed x-small
                            @click="accionCuenta('2')"
                            >
                            Pendiente Pago
                            Seguros
                            </v-btn>
                        </div>
                    </v-col>
                    <v-col cols="12" md="8"> 
                        <div>
                            Es usado cuando el Paciente tiene algún SERGURO (Sis, Soat, etc). Cuando aún el seguro no reembolsa lo gastado por el Paciente.
                            El Sistema pone FECHA ALTA ADMINISTRATIVA, deuda del SEGURO y desocupa CAMA
                        </div>
                    </v-col>
                </v-row>
                <v-row class="mx-1">
                    <v-col cols="12" md="4" class="d-flex justify-center align-center"> 
                        <v-btn depressed
                        @click="accionCuenta('3')"
                        >
                        Abrir Cuenta 
                        </v-btn>
                    </v-col>
                    <v-col cols="12" md="8"> 
                        <div>
                            Es usado se requiere agregar un Consumo más o para que el Paciente FUGADO pueda cancelar su deuda. 
                            Elimina las FECHA DE ALTA ADMINISTRATIVA.
                        </div>
                    </v-col>
                </v-row>
                <v-row class="mx-1">
                    <v-col cols="12" md="4" class="d-flex justify-center align-center"> 
                        <v-btn depressed
                        @click="accionCuenta('4')"
                        >
                        Cerrar Cuenta 
                        </v-btn>
                    </v-col>
                    <v-col cols="12" md="8"> 
                        <div>
                            Es usado cuando el Paciente FUGA, sin cancelar. Se usará como ALERTA cuando el Paciente regrese. 
                            El Sistema pone FECHA ALTA ADMINISTRATIVA, deuda Pendiente y desocupa CAMA.
                        </div>
                    </v-col>
                </v-row>

                <v-row class="mx-1">
                    <v-col cols="12" md="4" class="d-flex justify-center align-center"> 
                        <v-btn depressed
                        @click="accionCuenta('5')"
                        >
                        Cuenta Anulada 
                        </v-btn>
                    </v-col>
                    <v-col cols="12" md="8"> 
                        <div>
                            Es usado cuando el Paciente FUGÓ, pasado el tiempo justificó en Economía. O también cunado se Apertura 
                            una Cuenta por ERROR. EL Sistema pone FECHA ALTA ADMINISTRATIVA Y desocupa.
                        </div>
                    </v-col>
                </v-row>

                <v-row class="mx-1">
                    <v-col cols="12" md="4" class="d-flex justify-center align-center"> 
                        <v-btn depressed
                        @click="accionCuenta('6')"
                        >
                        Cuenta con Garante 
                        </v-btn>
                    </v-col>
                    <v-col cols="12" md="8"> 
                        <div>
                            Es usado cuando un GARANTE se compromete a PAGAR la deuda del Paciente. El Sistema pone FECHA ALTA ADMINISTRATIVA y desocupa CAMA.
                        </div>
                    </v-col>
                </v-row>
              </v-card-text>
            </v-card>
        </v-col>
        <v-col cols="12" md="4">
            <v-card outlined>
              <v-card-subtitle class="d-flex py-2">
                  <b>RECALCULO DE CUENTA DE ATENCIÓN</b>
                  <v-spacer></v-spacer>
                  <!--v-icon small @click="$emit('click:search')">mdi-reload</v-icon-->
              </v-card-subtitle>
              <v-divider class="ma-0"></v-divider>
              <v-card-text>
                <v-row>
                    <v-col cols="12"> 
                    <div>
                        Es usado cuando se cambia el "Plan de Atención" a un Paciente.
                    </div>
                </v-col>
                <v-col cols="12" sm="6" md="12"> 
                    <v-autocomplete 
                        :items="fuenteFinanciamiento"
                        label="Nueva Fuente Financiamineto" 
                        hide-details="auto" 
                        clearable
                        v-model="form.fuenteFinanciamientoId"
                        :error="form.errors.has('fuenteFinanciamientoId')"
                        :error-messages="form.errors.get('fuenteFinanciamientoId')"
                        dense outlined>
                    </v-autocomplete>
                </v-col>
                <v-col cols="12" sm="6" md="12"> 
                  <v-autocomplete
                    label="Nuevo Tipo Financiamiento"
                    hide-details="auto"
                    dense
                    outlined
                    :items="productoPlan"
                    v-model="form.productoPlanId"
                    :error="form.errors.has('productoPlanId')"
                    :error-messages="form.errors.get('productoPlanId')"
                  >
                  </v-autocomplete>
                </v-col>
                <v-col cols="12" class="d-flex justify-center align-center">
                    <!--v-btn small color="primary">
                        Cambia a otra "Fuente Financiamiento/IAFA"
                    </v-btn-->
                    <button type="button" 
                        style="color: #ffffff; background-color: #fb8c00" 
                        class="btn btn-warning"
                        :disabled="saving"
                        @click="accionCambiarFuente()"
                    >Cambia a otra "Fuente Financiamiento/IAFA"</button>
                </v-col>
                </v-row>
              </v-card-text>
            </v-card>
          </v-col>
    </v-row>
    


</template>

<script>

export default {
    props: {
        
        fuenteFinanciamiento: { type: Array, default: () => [] },
        cabecera: { type: Object, default: null }

    },

    data() {
        return {
            headers: [
                { text: 'Puntos de Carga', value:'PuntoCarga'},
                { text: 'Fecha', value:'Fecha'},
                { text: 'N°Documnento', value:'NroDocumento'},
                { text: 'NombreServicio', value:'NombreServicio', width: '250px'}, //
                { text: 'Importe', value:'Importe'},
                { text: 'Receta', value:'Receta'},

            ],

            form: new Form({
                fuenteFinanciamientoId: null,
                productoPlanId: null,
                cuenta: null,
                opcion: null,
            }),

            messageAlert: {
                '1' : "¿Está seguro que la cuenta pase a estado PAGADA?",
                '2' : "¿Está seguro que la cuenta pase a estado PENDIENTE PAGO SEGURO?",
                '3' : "¿Está seguro que desea ABRIR la cuenta?",
                '4' : "¿Está seguro que desea CERRAR la cuenta?",
                '5' : "¿Está seguro que la cuenta pase a estado ANULADA? ",
                '6' : "¿Está seguro que desea CERRAR la cuenta del paciente que tiene un GARANTE Y DEUDA PENDIENTE?"
            },
            messageRsp: {
                '1' : "La cuenta pasó a estado PAGADA",
                '2' : "La cuenta se ha CERRADO correctamente",
                '3' : "La cuenta se ABRIÓ correctamente",
                '4' : "La cuenta se ha cerrado correctamente",
                '5' : "La cuenta pasó a estado ANULADA",
                '6' : "La cuenta pasó a estado CUENTA CERRADA, PENDIENTE DE PAGO CON GARANTE"
            },

            saving: false,

        }
    },

    computed:{

        cuenta(){
            return this.cabecera.Cuenta
        },

        productoPlan(){
            const elemento = this.fuenteFinanciamiento.find(item => item.value == this.form.fuenteFinanciamientoId);
            return elemento ? elemento.tarifas : [];

        },

        puedeModificar(){
            return this.$canItem('EstadoCuenta', 'Modificar')
        }
    },

    methods: {
        async accionCuenta(tipo){

            if(!this.puedeModificar)return

            const message = this.messageAlert[tipo]
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "",
                message: message,
                callback: () => {
                    this.altaAdministrativa(tipo);
                },
            });

        },

        async altaAdministrativa(tipo){

            try {
                this.form.opcion = tipo
                this.form.cuenta = this.cuenta
                const params = {
                    ...this.form.data(),
                };
                const {data} = await this.form.post('/facturacion/alta-administrativa', { params})
                this.$toast("success", this.messageRsp[tipo])
                this.$emit('closeModal')

            } catch (error) {
                this.$toast("error", error.message);
            }

        },

        accionCambiarFuente(){

            if(!this.puedeModificar)return

            const message = 'Esta seguro de realizar el cambio de fuente de financiamiento?'
            this.$store.dispatch("SHOW_CONFIRM", {
                title: "",
                message: message,
                callback: () => {
                    this.cambiaFuente();
                },
            });
        },

        async cambiaFuente(){

            try {
                //this.form.opcion = tipo
                this.saving = true
                this.form.cuenta = this.cuenta
                const params = {
                    ...this.form.data(),
                };
                const {data} = await this.form.post('/facturacion/cambio-financiamiento', { params})
                if(data.status == 'ERROR'){
                    this.$toast("info", data.message)
                    return
                }
                this.$toast("success", 'Se realizó el cambio de fuente de financiamiento')
                this.$emit('closeModal')
                } catch (error) {
                    this.$toast("error", error.message)
                }
                finally{
                    this.saving = false
                }
                
        },

    }
}
</script>

<style scoped>
    .v-list-item__content {
        padding: 0px 0px 0px 0px !important;
    }
    .v-data-table .v-data-table__wrapper .v-data-table__body .v-data-table__cell.descripción {
        vertical-align: top;
    }
</style>
<template>
    <v-dialog
        v-model="dialog"
        scrollable width="520"
        persistent
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn icon @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text>
                <v-row class="mt-2">
                    <v-col cols="12">
                        <v-text-field dense outlined clearable
                            ref="FechaField"
                            type="date"
                            label="Fecha"
                            v-model="form.Fecha"
                            hide-details="auto"
                            :error="form.errors.has('Fecha')"
                            :error-messages="form.errors.get('Fecha')"
                            @keyup.enter="consultarFecha"
                        >
                            <template #append><!-- append : final  prepend:inicio -->
                                <div style="width: 35px;">
                                    <v-btn class="mb-1" fab dark x-small color="primary" @click="consultarFecha">
                                        <v-icon dark>
                                            mdi-magnify
                                        </v-icon>
                                    </v-btn>
                                </div>
                            </template>
                        </v-text-field>
                    </v-col>
                    <v-col>
                        <v-alert
                        
                        v-if="message.Descripcion"
                        outlined
                        :type="message.Tipo"
                        text
                        >
                       {{ message.Descripcion }}
                        </v-alert>
                    </v-col>
                </v-row>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>

export default {

    props:{
        error: { type: Boolean },
        errorMessages: { type: String },
    },

    data() {
        return {
            title: 'Consultar Periodo',
            icon: 'mdi-calendar-blank-multiple',
            apiResource: '/his/HISMINSA/consultar-periodo',

            form: new Form({
                Fecha: this.$moment().format('YYYY-MM-DD'),
            }),
            
            message: {
                Descripcion: null,
                Tipo: null,
            },
            dialog: false,
            loading: false,
            loadingMeta: false,
        }
    },

    methods: {

       async open(){
        //this.message = {}
        this.dialog = true
        //await this.consultarFecha()
       },

        async consultarFecha(){

            try {
                this.loading = true
                this.message = {}
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                
                if (data.message == '1') {
                    this.message.Descripcion = 'Peridodo Habilitado'
                    this.message.Tipo = 'success'
                }
                else if(data.message == '0'){
                    this.message.Descripcion = 'Periodo no se encuentra habilitado'
                    this.message.Tipo = 'warning'
                }
                
            } catch (error) {
                this.$toast('error', error)
            }finally{
                this.loading = false
            }
       },

    }
}
</script>

<style>

</style>

<template>
    <v-dialog
        v-model="dialog"
        scrollable width="600"
        persistent
    >
        <v-card :loading="loading">
            <v-card-title>
                <v-icon left>{{ icon }}</v-icon>
                <span>{{ title }}</span>
                <v-spacer></v-spacer>
                <v-btn dark fab x-small color="error" @click="dialog=false">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-divider class="ma-0 mb-2"></v-divider>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="10" sm="10">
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
                        </v-text-field>
                    </v-col>
                    <v-col cols="2" sm="1">
                        <v-btn class="primary right" fab small @click="consultarFecha"><v-icon>mdi-magnify</v-icon></v-btn>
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
            title: 'CONSULTAR PERIODO',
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
        this.message = {}
        this.dialog = true
       },

        async consultarFecha(){

            try {
                this.loading = true
                this.message = {}
                const params = {
                    ...this.form.data(),
                }
                const {data} = await this.form.get(`${this.apiResource}`, {params})
                
                if (data.success) {
                    this.message.Descripcion = data.message
                    this.message.Tipo = 'success'
                }
                else{
                    this.message.Descripcion = data.message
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

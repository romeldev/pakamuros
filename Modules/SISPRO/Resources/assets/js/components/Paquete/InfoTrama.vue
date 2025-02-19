<template>
    <v-dialog v-model="dialog" width="900" scrollable persistent :fullscreen="$vuetify.breakpoint.smAndDown">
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
                <v-card outlined v-if="trama">
                    <v-card-subtitle class="d-flex py-2">
                        <b>PAQUETE - {{ trama.nombre }}</b>
                        <v-spacer></v-spacer>
                        <v-chip small label dense :color="trama.estado=='completado'? 'success': 'info'">{{  trama.estado }}</v-chip>
                    </v-card-subtitle>
                    <v-divider class="ma-0"></v-divider>
                    <v-card-text>

                        <v-row>
                            <v-col cols="12" sm="4">
                                <v-row no-gutters>
                                    <v-col cols="12">
                                        <b>Registros:</b> {{ trama.cantidad_ate }}
                                    </v-col>
                                    <v-col cols="12">
                                        <b>Observados:</b> {{ trama.cantidad_observado }}
                                        <v-icon small color="error" v-if="trama.cantidad_observado>0">mdi-close</v-icon>
                                    </v-col>
                                    <v-col cols="12">
                                        <b>Consolidados:</b> {{ trama.cantidad_exito }}
                                        <v-icon small color="success" v-if="trama.cantidad_exito>0">mdi-check</v-icon>
                                    </v-col>
                                    <v-col cols="12">
                                        <b>Progreso:</b> {{ trama.progreso }}%
                                    </v-col>
                                </v-row>
                            </v-col>
                            <v-col cols="12" sm="8">
                                <v-row no-gutters>
                                    <v-col cols="12" sm="6">
                                        <b>Atenciones:</b> {{ trama.cantidad_ate }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Diagnósticos:</b> {{ trama.cantidad_dia }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Insumos:</b> {{ trama.cantidad_ins }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Medicamentos:</b> {{ trama.cantidad_med }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Procedimientos:</b> {{ trama.cantidad_pro }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Materno infantil:</b> {{ trama.cantidad_smi }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Recién nacido:</b> {{ trama.cantidad_rn }}
                                    </v-col>
                                    <v-col cols="12" sm="6">
                                        <b>Otros servicios:</b> {{ trama.cantidad_ser }}
                                    </v-col>
                                </v-row>
                            </v-col>
                        </v-row>

                    </v-card-text>
                </v-card>

                <v-card outlined v-if="trama" class="mt-3">
                    <v-card-subtitle class="d-flex py-1" style="padding-top: 3px;">
                        <b>OBSERVACIONES</b>
                    </v-card-subtitle>
                    <v-divider class="ma-0"></v-divider>
                    <v-card-text class="pa-0">
                        <v-data-table dense
                            :headers="headers"
                            :items="trama.atenciones||[]"
                            disable-sort
                        >
                        <template v-slot:[`item.correlativo`]="{ item }" >
                            {{ `${item.lote}-${item.correlativo}` }}
                        </template>
                        <template v-slot:[`item.observacion`]="{ item }" >
                            <div v-for="(observacion, key) in formatObservacion(item.observacion)" :key="key">
                                <b>{{ observacion.title }}:</b>
                                <ul class="mb-0">
                                    <li v-for="(message, j) in observacion.details" :key="j">
                                        {{  message }}
                                    </li>
                                </ul>
                            </div>
                        </template>
                        </v-data-table>
                    </v-card-text>
                </v-card>


                <v-alert v-if="error"
                    text
                    prominent
                    type="error"
                >
                    {{ error }}
                </v-alert>
            </v-card-text>
        </v-card>
    </v-dialog>
</template>

<script>
export default {
    data() {
        return {
            icon: 'mdi-package',
            title: 'INFORMACIÓN DE LA TRAMA',
            dialog: false,
            loading: false,
            apiResource: '/sis/paquetes',

            headers: [
                { text: 'FUA', value: 'correlativo', width: 120, align: 'center' },
                { text: 'OBSERVACIÓN', value: 'observacion' },
            ],

            error: null,

            trama: null,

            IdPaquete: null,
        }
    },

    methods: {
        async open(IdPaquete){
            this.dialog = true
            this.IdPaquete = IdPaquete
            this.getData()
        },

        close(){
            this.dialog = false
            this.error = null
            this.trama = null
            this.IdPaquete = null
        },

        async getData() {
            try {
                this.error = null
                this.loading = true
                const {data} = await axios.get(`${this.apiResource}/${this.IdPaquete}/observaciones-trama`)
                const res = data.data
                if(res.status) {
                    this.trama = res.data
                }else {
                    this.error = res.message
                }
            } catch (error) {
                this.error = error.message
            } finally {
                this.loading = false
            }
        },

        formatObservacion(data){
            const messages = []

            if( typeof data !== 'object') return []

            //recorrer objecto
            Object.keys(data).forEach(key => {
                const value = data[key]
                let message = null

                if(typeof value === 'string' && value.trim() !== '') {
                    message = {
                        title: key,
                        details: [ value ]
                    }
                }

                // if(typeof value === 'string') {
                //     message = {
                //         title: 'message',
                //         details: ['Mensaje demo string']
                //     }
                // }

                if(Array.isArray(value) && value.length > 0) {
                    message = {
                        title: key,
                        details: value
                    }
                }else if(typeof value === 'object' && Object.keys(value).length > 0){
                    message = {
                        title: key,
                        details: Object.keys(value).map(k => value[k])
                    }
                }


                if(message) {
                    messages.push(message)
                }
            })


            return messages
        }
    }
}
</script>

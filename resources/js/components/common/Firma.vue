<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="500"
    >
        <v-card :loading="loading">
            <v-card-title class="info white--text">
                <v-icon v-if="icon" left>{{ icon }}</v-icon>
                {{ title }}
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon dark>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="pt-3">
                <v-row>
                    <v-col cols="12" class="text-center" v-if="firmaImage">
                        <img :src="firmaImage" alt="" width="80px">
                    </v-col>
                    <v-col cols="12" class="text-center">
                        <span class="font-weight-bold text-h6">{{ firma.message }}</span>
                    </v-col>
                </v-row>

                <iframe :src="url" frameborder="0" style="display: none;"></iframe>
            </v-card-text>
            <v-card-actions>
                <span class="text-caption font-weight-bold">{{ appFirma }}</span>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { mapState } from 'vuex'
export default {
    data() {
        return {
            icon: null,
            title: 'Firma',
            dialog: false,
            loading: false,

            url: null,

            message: null,

            firma: {
                status: null, // signing , error, success
                message: null,
                image: null,
            },
            loadingOrden: false,
            loadingConfig: false,
        }
    },

    mounted() {
        // this.open()
    },

    computed: {
        userId() {
            return this.$user().IdEmpleado
        },

        ...mapState({
            appFirma: state => state.system.config.AppFirma,
        }),


        firmaImage() {
            if( this.firma.status === 'signing') {
                return 'https://mad3.hospitaljaen.gob.pe/static/images/icono_firmagrc.png'
            }

            if( this.firma.status === 'error') {
                return 'https://mad3.hospitaljaen.gob.pe/static/images/icono_error.png'
            }

            if( this.firma.status === 'success') {
                return 'https://mad3.hospitaljaen.gob.pe/static/images/icono_check.png'
            }

            return null
        }
    },

    methods: {

        async open(config) {
            this.dialog = true

            this.firma.status = 'signing'
            this.firma.message = 'Firmando su documento...'


            // Generar orden de firma simple
            const ordenResponse = await axios.post(`/api/firma/orden`, config)

            // Generar orden de firma multiple
            // const ordenResponse = await axios.post(`/api/firma/orden`, {
            //     "user_id": this.$user().IdEmpleado,
            //     "docs": [ "1", "19" ],
            //     "config": {
            //         modo: "FTauto",
            //         firmamasiva: true,
            //         stampposxy: true,
            //         firmax: 200,
            //         firmay: 400,
            //         firmaw: 140,
            //         firmah: 34,
            //     }
            // })

            const orden = ordenResponse.data
            
            this.url = `${this.appFirma}?data=${orden.data}`

            this.startSocket()

            // console.log('orden', orden);
            console.log('url', this.url);
        },

        close() {
            this.dialog = false
            this.url = null
            this.finishSocket()
        },

        startSocket() {
            Echo.private(`private-channel.${this.userId}`)
            .listen('.firma-error', (e) => {
                // console.error('firma error', e)
                this.firma.status = 'error'
                this.firma.message = 'Documento no firmado'
                this.$emit('error', e)
            })
            .listen('.firma-success', (e) => {
                // console.warn('firma success', e)
                this.firma.status = 'success'
                this.firma.message = 'Documento firmado'
                this.$emit('success', e)
            });
        },


        finishSocket() {
            Echo.leave(`private-channel.${this.userId}`);
        },


        
    }
}
</script>

<style>

</style>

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
export default {
    data() {
        return {
            icon: null,
            title: 'Firma',
            dialog: false,
            loading: false,

            url: null,

            // appFirma: 'https://sar.regioncajamarca.gob.pe/firmagrc/FirmaGRC.application',
            appFirma: 'https://sar.regioncajamarca.gob.pe/FirmaGRCdesarrollo/FirmaGRC.application',
            // appFirma: 'https://sar.regioncajamarca.gob.pe/firmagrcdesarrollo/FirmaGRC.application?data=https://sar.regioncajamarca.gob.pe/firmagrcdesarrollo/FirmaGRC.application',

            message: null,

            firma: {
                status: null, // signing , error, success
                message: null,
                image: null,
            },

            IdOrden: '4d326143-f3e4-4caa-8533-30ab84a2b74a',
        }
    },

    mounted() {
        console.log('usuario', this.userId)
        this.open()
    },

    computed: {
        userId() {
            return this.$user().IdEmpleado
        },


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
        open() {
            this.dialog = true
            this.getData()
        },

        close() {
            this.dialog = false
            this.url = null
            this.finishSocket()
        },

        startSocket() {
            Echo.private(`private-channel.${this.userId}`)
            .listen('.firma-error', (e) => {
                // console.log('firma error', e)
                this.firma.status = 'error'
                this.firma.message = 'Documento no firmado'
            })
            .listen('.firma-success', (e) => {
                // console.log('firma success', e)
                this.firma.status = 'success'
                this.firma.message = 'Documento firmado'
            });
        },


        finishSocket() {
            Echo.leave(`private-channel.${this.userId}`);
        },


        async getData() {
            this.firma.status = 'signing'
            this.firma.message = 'Firmando su documento...'
            try {
                this.loading = true
                const {data} = await axios.get(`/api/firma/ordenes/${this.IdOrden}`)
                const url = `${this.appFirma}?data=${data.dataB64}`
                this.url = url
                this.startSocket()
            } catch (error) {
                // console.error(error.message)
                // this.$toast('error', 'Ocurrio un error al obtener los datos para firmar')
                this.firma.status = 'error'
                this.firma.message = 'Ocurrio un error al obtener los datos para firmar'
            } finally {
                this.loading = false;
            }
        },
    }
}
</script>

<style>

</style>

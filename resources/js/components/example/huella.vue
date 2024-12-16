<template>
    <v-card>
        <v-card-title>
            <h1>Test</h1>
            <v-spacer></v-spacer>
        </v-card-title>
        <v-card-text>
            <v-btn
                small
                class="info" 
                @click="getInfo()"
                :loading="loadingInfo"
            >Info</v-btn>

            <v-btn small class="info ml-3" @click="beginOperation('capture')">capturar</v-btn>
            asdfasd
        </v-card-text>
    </v-card>
</template>

<script>
export default {
    data() {
        return {
            fpServerOp: 'http://127.0.0.1:15270/fpoperation',

            showing: false,

            loadingCapture: false,
            loadingInfo: false,
        }
    },

    methods: {
        async showImage() {
            try {
                const { data } = await axios.post('/common/fingerprint/view-wsq')
            } catch (error) {
                this.$toast('error', 'Error al mostrar la imagen')
            } finally {

            }
        },

        async getInfo() {
            try {
                this.loadingInfo = true
                const data = await axios.post(this.fpServerOp, {
                    "operation": "capture",
                    "lfd": "no",
                    "invert": "no"
                }, {
                    headers: {
                        'Content-Type': 'application/json',
                        'Access-Control-Allow-Origin': 'http://pakamuros.test',
                        'Access-Control-Allow-Credentials': true 
                    }
                })
            } catch (error) {
                this.$toast('error', 'Error al obtener la información')
            } finally {
                this.loadingInfo = false
            }

            // var req = new XMLHttpRequest();
            // req.open("POST", fpHTTSrvOpEP);
            // req.setRequestHeader('Content-type', 'application/json; charset=utf-8');

        },


        deleteOperation() {

        }
    }
}
</script>

<style>

</style>
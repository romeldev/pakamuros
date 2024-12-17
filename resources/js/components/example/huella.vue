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
window.axios2 = require('axios');
export default {
    data() {
        return {
            fpServerOp: 'http://127.0.0.1:81/ft/fpoperation',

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

        async $fetch(method, url, body) {
            return fetch(url, {
                method: method,
                headers: {
                    'Content-Type': 'application/json; charset=UTF-8',
                },
                body: JSON.stringify(body),
            })

            // return new Promise((resolve, reject) => {
            //     fetch(url, {
            //         method: method,
            //         headers: {
            //             'Content-Type': 'application/json; charset=UTF-8',
            //         },
            //         body: JSON.stringify(body),
            //     })
            //     .then(res => {
            //         const contentType = res.headers.get("content-type")
            //         if(contentType && contentType.includes("application/json")) {
            //             return res.json()
            //         }else {
            //             return res.text()
            //         }
            //     })
            //     .catch(error => {

                    
            //         this.$toast('error', 'Error al obtener la información')
            //     })
            // })
        },


        async getInfo() {
            this.loadingInfo = true
            fetch(`http://127.0.0.1:15270/fpoperation`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json; charset=UTF-8',
                },
                body: JSON.stringify({
                    "operation": "getinfo",
                    "lfd": "no",
                    "invert": "no"
                }),
            })
            .then(res => {
                const data = res.json().then(data => {
                    return data
                })
                console.log(data)
            })
            .catch(error => {
                this.$toast('error', 'Error al obtener la información del dispositivo')
            })
            .finally(() => {
                this.loadingInfo = false
            })


            // this.loadingInfo = true
            // const data = await this.$fetch('POST', "http://127.0.0.1:15270/fpoperations", {
            //     "operation": "getinfo",
            //     "lfd": "no",
            //     "invert": "no"
            // })
            // console.log(data)
            // this.loadingInfo = false

            // try {
            //     this.loadingInfo = true
            //     const res = await fetch("http://127.0.0.1:15270/fpoperation", {
            //         method: 'POST',
            //         headers: {
            //             'Content-Type': 'application/json; charset=UTF-8',
            //         },
            //         body: JSON.stringify({
            //             "operation": "getinfo",
            //             "lfd": "no",
            //             "invert": "no"
            //         }),
            //     })

            //     if(res.status === 200) {
            //         const data = await res.json()

            //         if(data.state === 'ok') {
                        
            //         }
            //     }else {
            //         this.$toast('error', 'HTTP_ERROR: ' + res.status)
            //     }

            // } catch (error) {
            //     this.$toast('error', 'Error al obtener la información')
            // } finally {
            //     this.loadingInfo = false
            // }
        },

        async showOperation(id) {
            try {
                this.loadingInfo = true
                const res = await fetch(`http://127.0.0.1:15270/fpoperation/${id}`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json; charset=UTF-8',
                    },
                })

                

            } catch (error) {
                this.$toast('error', 'Error al obtener la información')
            } finally {
                this.loadingInfo = false
            }

        }
    }
}
</script>

<style>

</style>
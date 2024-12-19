<template>
    <v-dialog
        v-model="dialog"
        persistent
        scrollable
        width="420"
    >
        <v-card>
            <v-card-title>
                <span>HUELLA DIGITAL</span>
                <v-spacer></v-spacer>
                <v-btn @click="close()" icon>
                    <v-icon>mdi-close</v-icon>
                </v-btn>
            </v-card-title>
            <v-card-text class="d-flex justify-center">
                <!-- <v-card width="200" height="200" outlined class="d-flex justify-center">
                    <img src="/build/img/finger/put-finger.gif">
                </v-card> -->

                <v-card width="200" height="200" outlined class="d-flex justify-center black" v-if="loadingCapture">
                    <img src="/build/img/finger/build-finger.gif">
                </v-card>

                <v-card width="200" height="200" outlined class="d-flex justify-center black" v-if="loadingImage">
                    <img src="/build/img/finger/make-finger.gif">
                </v-card>

                <v-card width="200" height="200" outlined class="d-flex justify-center black" v-if="imagePng">
                    <img :src="`data:image/png;base64,${imagePng}`">
                </v-card>
            </v-card-text>
            <v-card-actions>
                <v-btn
                    class="primary"
                    @click="initCapture()"
                    :loading="loadingCapture"
                >
                    <v-icon class="mr-2">mdi-fingerprint</v-icon>
                    Capturar
                </v-btn>

                <v-spacer></v-spacer>

                <v-btn
                    class="success ml-3"
                    @click="onSelect()"
                    v-if="imagePng"
                >
                    <v-icon class="mr-2">mdi-check-bold</v-icon>
                    Seleccionar
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>

export default {

    props: {
        closeAfterSelect: {
            type: Boolean,
            default: true
        },
        nfiq: {
            type: Number,
            default: 3
        }
    },

    data() {
        return {
            dialog: false,

            fpServerOp: 'http://127.0.0.1:15270/fpoperation',

            loadingCapture: false,
            loadingInfo: false,
            loadingImage: false,

            captureId: null,
            imageWsq: null,
            imagePng: null,
            
            imgTmp: null,
        }
    },

    methods: {

        open(capture=true) {
            this.dialog = true

            if(capture) {
                this.initCapture()
            }
        },

        async close() {
            if(this.captureId){
                await this.cancelOperation(this.captureId)
            }
            this.clearProcess()
            this.dialog = false
        },
        
        onSelect() {
            this.$emit('capture', {
                wsq: this.imageWsq,
                png: this.imagePng
            })

            if(this.closeAfterSelect) {
                this.close();
            }
        },

        clearProcess() {
            this.captureId = null
            this.imagePng = null
            this.imageWsq = null
            this.loadingCapture = false
            this.loadingImage = false
        },

        async wsqToImage(input){
            try {
                const {data} = await axios.post('/common/fingerprint/wsq-to-image', {input})
                return data.output
            } catch (error) {
                this.$toast('error', 'Error al obtener la imagen PNG')
                return null;
            }
        },

        async blobToBase64(blob) {
            return new Promise((resolve, reject) => {
                const reader = new FileReader();
                reader.onerror = reject;
                reader.onload = () => {
                    resolve(reader.result);
                };
                reader.readAsDataURL(blob);
            });
        },

        async getImage(id) {
            const urlWsq = `${this.fpServerOp}/${id}/+0.75+wsq`
            this.loadingImage = true

            const response = await fetch(urlWsq);
            if (response.ok) {
                const blob = await response.blob();  // Convertir la respuesta en blob
                var base64 = await this.blobToBase64(blob);
                this.imageWsq = base64.split(',')[1];
                this.imagePng = await this.wsqToImage(this.imageWsq)

                
            } else {
                this.$toast('error', 'Error al obtener la imagen WSQ')
            }

            this.loadingImage = false


            // const urlImage = `${this.fpServerOp}/${id}/image`
            // var vm = this
            // var req = new XMLHttpRequest();
            // req.open('GET', urlImage);
            // req.onload = function () {
            //     // console.log({
            //     //     status: req.status,
            //     //     response: req.response
            //     // })
            //     var arrayBufferView = new Uint8Array( req.response );
            //     var blob = new Blob( [ arrayBufferView ], { type: "image/jpeg" } );
            //     var urlCreator = window.URL || window.webkitURL;
            //     var imageUrl = urlCreator.createObjectURL( blob );
            //     vm.imgTmp = imageUrl
            // };
            // req.send();
            // req.responseType = "arraybuffer";
        },

        async watchCapture(id){
            const res = await this.getOperationState(id)
            if(res.status === 200) {
                const {state, status, nfiq} = JSON.parse(res.response)
                if(state === 'init' || state === 'inprogress' ){
                    setTimeout(this.watchCapture, 500, id)
                }else if(state === 'done') {
                    if(nfiq <= this.nfiq) {
                        this.loadingCapture = false
                        if(status === 'success') {
                            this.getImage(id)
                        }else {
                            this.clearProcess()
                        }
                    }else {
                        this.clearProcess()
                        this.$toast('error', 'Calidad de la huella no es suficiente')
                    }
                }
            } else {
                this.$toast('error', 'Error al esperar la huella')
            }
        },

        async cancelOperation(id) {
            return new Promise((resolve, reject) => {
                var req = new XMLHttpRequest();
                req.open("PUT", `${this.fpServerOp}/${id}/cancel`);
                req.setRequestHeader('Content-type', 'application/json; charset=utf-8');
                req.onload = function () {
                    resolve(req)
                };
                req.onerror = function () {
                    reject(req)
                };
                req.send();
            })
        },

        async getOperationState(id) {
            return new Promise((resolve, reject) => {
                var req2 = new XMLHttpRequest();
                req2.open("GET", `${this.fpServerOp}/${id}`);
                req2.setRequestHeader('Content-type', 'application/json; charset=utf-8');
                req2.onload = function () {
                    resolve(req2)
                };
                req2.onerror = function () {
                    reject(req2)
                };
                req2.send();
            })
        },

        async initCapture() {
            this.clearProcess()
            try {
                this.loadingCapture = true
                const {status, response} = await new Promise((resolve, reject) => {
                    var req = new XMLHttpRequest();
                    req.open("POST", this.fpServerOp, true);
                    req.setRequestHeader('Content-type', 'application/json; charset=utf-8');
                    req.onload = function () {
                        resolve(req)
                    };
                    req.onerror = function () {
                        reject(req)
                    };
                    req.send(JSON.stringify({
                        "operation": "capture",
                        "lfd": "no",
                        "invert": "no"
                    }))
                })

                if(status === 200) {
                    const data = JSON.parse(response);
                    this.captureId = data.id;
                    setTimeout(this.watchCapture, 500, this.captureId);
                } else {
                    this.$toast('error', 'Error al iniciar la captura')
                }
            } catch (error) {
                console.log(error.message)
                this.$toast('error', 'Error al mostrar la imagen')
                this.loadingCapture = false
            } finally {
            }
        },
        
    }
}
</script>

<style>

</style>
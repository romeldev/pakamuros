<template>
    <v-dialog
        v-model="dialog"
        :scrollable="true"
        :persistent="true"
        :fullscreen="$vuetify.breakpoint.name=='xs'"
        width="480"
        eager
    >
        <v-card dark tile>
            <v-card-title>
                <v-select dense outlined
                    v-model="camera"
                    :items="devices"
                    item-value="deviceId"
                    item-text="label"
                    hide-details
                ></v-select>
            </v-card-title>
            <v-divider></v-divider>

            <v-card-text class="px-0">
                <web-cam
                    ref="webcam"
                    :device-id="deviceId"
                    width="100%"
                    height="360"
                    @started="onStarted"
                    @stopped="onStopped"
                    @error="onError"
                    @cameras="onCameras"
                    @camera-change="onCameraChange"
                />
                
            </v-card-text>
            <v-divider></v-divider>

            <v-card-actions class="justify-space-between">
                <v-btn color="primary" icon @click="onClose()" title="Cerrar">
                    <v-icon>mdi-close</v-icon>
                </v-btn>
                
                <v-btn color="primary" fab @click="onCapture()" title="Capture">
                    <v-icon>mdi-camera</v-icon>
                </v-btn>
                <v-btn color="primary" icon @click="onStart()" title="Play" v-if="start==false">
                    <v-icon>mdi-play</v-icon>
                </v-btn>
                <v-btn color="primary" icon @click="onStop()" title="Stop" v-else>
                    <v-icon>mdi-stop</v-icon>
                </v-btn>
            </v-card-actions>
        </v-card>
    </v-dialog>
</template>

<script>
import { WebCam } from "vue-web-cam";
import { find, head } from "lodash";

export default {
    layout: 'blank',
    auth: false,

    components: {
        WebCam,
    },

    data() {
        return {
            dialog: false,
            img: null,
            camera: null,
            deviceId: null,
            devices: [],

            start: false,
        };
    },

    created() {
        this.deviceId = localStorage.getItem('cameraId') || null
    },

    mounted() {
        console.log('deviceId', this.deviceId)
        console.log('device', this.device)
    },

    computed: {
        device() {
            return find(this.devices, (n) => n.deviceId == this.deviceId);
        },
    },

    watch: {
        camera: function (id) {
            this.deviceId = id;
            localStorage.setItem('cameraId', id) 
        },
        devices: function () {
            // Once we have a list select the first one
            if(this.deviceId){
                const storeDevice = this.devices.find(n => n.deviceId == this.deviceId)
                if(storeDevice){
                    this.camera = storeDevice.deviceId;
                    this.deviceId = storeDevice.deviceId;
                    // this.onStart()
                }
            }else {
                let first = head(this.devices);
                if (first) {
                    this.camera = first.deviceId;
                    this.deviceId = first.deviceId;
                    // this.onStart()
                }
            }
        },
    },
    methods: {
        openCamera() {
            this.dialog = true
            this.onStart()
        },

        onClose() {
            this.onStop()
            this.dialog = false
            this.start = false
        },

        onCapture() {
            this.img = this.$refs.webcam.capture();
            this.$emit('capture', {img: this.img})
        },
        onStarted(stream) {
            this.start = true
            console.log("On Started Event", stream);
        },
        onStopped(stream) {
            this.start = false
            console.log("On Stopped Event", stream);
        },
        onStop() {
            this.$refs.webcam.stop();
        },
        onStart() {
            this.$refs.webcam.start();
        },
        onError(error) {
            console.log("On Error Event", error);
        },
        onCameras(cameras) {
            this.devices = cameras;
            console.log("On Cameras Event", cameras);
        },
        onCameraChange(deviceId) {
            this.deviceId = deviceId;
            this.camera = deviceId;
            console.log("On Camera Change Event", deviceId);
        },
    },
};
</script>

<!-- Add "scoped" attribute to limit CSS to this component only -->
<style scoped>

</style>

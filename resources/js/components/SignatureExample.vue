<template>
    <div>
        <v-btn class="primary" @click="sendParam()">Firmar</v-btn>
    </div>
</template>

<script>
export default {


    // https://apps.firmaperu.gob.pe/web/clienteweb/firmaperu.min.js

    mounted() {
        this.loadScript()
    },

    methods: {

        sendParam() {

        },

        loadScript() {
            const script = document.createElement('script');
            script.src = "https://apps.firmaperu.gob.pe/web/clienteweb/firmaperu.min.js";
            script.onload = () => {
                console.log("Script cargado");
                // Aquí puedes inicializar o utilizar el plugin
                if (window.firmaperu) {
                    // Ejemplo de uso del plugin después de cargarlo
                    console.log("Plugin Firma Perú disponible:", window.firmaperu);
                }
            };
            document.head.appendChild(script);
        },
 
    }
}
</script>

<style>

</style>
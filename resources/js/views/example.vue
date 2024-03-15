<template>
    <!-- <div class="ma-5">
        <v-btn @click="onFirmar()" class="primary" :loading="generating">FIRMA</v-btn>
    </div> -->

    <div>
        <v-btn @click="$refs.Firma.open()">FIRMAR</v-btn>
        <Firma ref="Firma" />
    </div>
</template>

<script>

import Firma from './Firma.vue'

export default {
    components: {
        Firma,
    },

    data() {
        return {
            opening: false,
            url: 'https://sar.regioncajamarca.gob.pe/firmagrc/FirmaGRC.application',
            form: new Form({
            }),

            generating: false,

            url: null,
        }
    },

    methods: {
        
    },

    methods: {
        async onFirmar() {
            try {
                this.generating = true
                const {data} = await this.form.get('/firma/archivos/1')
                // console.log(data.data)
                const url = `https://sar.regioncajamarca.gob.pe/firmagrc/FirmaGRC.application?data=${data.data}`

                // window.open(url, "_blank");
                

                this.openFirma(url)
            } catch (error) {
                console.error(error.message)
                this.$toast('error', 'Ocurrio un error al general el link de firma')
            } finally {
                this.generating = false;
            }
        },


        openFirma(url) {

            // generar un id unico para la capa de carga
            const id  = this.generaId()

            let iframe

            console.log(id)

            // let capaCarga16c5b823e9844ecb8f5f45370d4a5661 = document.createElement("iframe");
            // capaCarga16c5b823e9844ecb8f5f45370d4a5661.id = "capaCarga16c5b823e9844ecb8f5f45370d4a5661";
            // capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.height = "0%";
            // capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.width = "0%";
            // capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.border = "none";
            // capaCarga16c5b823e9844ecb8f5f45370d4a5661.style.display = "none";
        },


        generaId() {
            return Math.random().toString(36).substr(2, 9);
        },

        generaId( len=32) {
            let stringUnico = '';
            while (stringUnico.length < len) {
                stringUnico += Math.random().toString(36).substring(2); // Agrega caracteres aleatorios
            }
            stringUnico.substring(0, 32); // Devuelve los primeros 32 caracteres

            return stringUnico.toUpperCase();
        }
    }
}
</script>

<style>

</style>